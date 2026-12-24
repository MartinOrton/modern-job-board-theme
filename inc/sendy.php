<?php
/**
 * Product updates list in Sendy: people who tick "Also email me about new
 * versions and features" on Get Started (inc/get-started.php) join it.
 *
 * - Settings: Modern Job Board → Settings → Email → APIs → Sendy, with the
 *   plugin's own settings parts. Nothing is sent until all three are filled in.
 * - A sign-up never waits for Sendy: mjb_theme_sendy_sync() runs a moment later
 *   by WP-Cron, and every hour, so whatever failed is tried again.
 * - Unsubscribing here tells Sendy. A rule in Sendy (On unsubscribe → Trigger
 *   webhook) calls mjb_theme_sendy_webhook(), and everyone on the list is looked
 *   up once a day too; who left, bounced or complained there is taken off here.
 *
 * - Sendy sends people to the Unsubscribed and Subscribed pages of this site
 *   instead of its own. "Subscribe Again" there works for both kinds of link.
 *   Sendy's rules don't run for its own re-subscribe link, so a visit to the
 *   Subscribed page (and once a day) looks up who left and may be back.
 *
 * State of a sign-up (meta _mjb_signup_sendy): none = to add, "on" = on the
 * list, "stop" = to take off, "check" = perhaps back on the list, "refused" =
 * Sendy won't have the address.
 *
 * @package ModernJobBoardTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MJB_THEME_SENDY_URL  = 'mjb_theme_sendy_url';
const MJB_THEME_SENDY_LIST = 'mjb_theme_sendy_list';
const MJB_THEME_SENDY_KEY  = 'mjb_theme_sendy_key';

/* ---------- Settings ---------- */

/**
 * List Sendy with the other email services.
 *
 * @param array $providers Services.
 * @return array
 */
function mjb_theme_sendy_provider( $providers ) {
	$providers['sendy'] = array(
		'label'       => 'Sendy',
		'icon'        => 'sendy',
		'description' => __( 'Newsletter list for people who ask for product updates on Get Started.', 'modern-job-board-theme' ),
		'status'      => 'mjb_theme_sendy_status',
	);

	return $providers;
}
add_filter( 'mjb_email_api_providers', 'mjb_theme_sendy_provider' );

/**
 * Sendy's logo in one colour, as Mailchimp's: the disc in MJB teal, with the
 * envelope cut out so the light teal box shows through.
 *
 * @param array $logos Logos.
 * @return array
 */
function mjb_theme_sendy_logo( $logos ) {
	$logos['sendy'] = '<path fill-rule="evenodd" transform="translate(-1.777 -1.777) scale(.30617)" d="M45 5.806a39.194 39.194 0 1 0 0 78.388 39.194 39.194 0 0 0 0-78.388zM39.194 43.548h11.612l18.871 20.323H20.323zM17.42 24.677l17.419 18.146-17.42 18.145zM72.58 24.677L55.162 42.823l17.42 18.145z"/>';

	return $logos;
}
add_filter( 'mjb_icon_logos', 'mjb_theme_sendy_logo' );

/**
 * The three fields, on the plugin's settings form.
 */
function mjb_theme_sendy_settings() {
	if ( ! class_exists( 'MJB_Email_Settings' ) ) {
		return;
	}

	$fields = array(
		MJB_THEME_SENDY_URL  => array( __( 'Sendy address', 'modern-job-board-theme' ), 'mjb_theme_sendy_clean_url', 'mjb_theme_sendy_field_url' ),
		MJB_THEME_SENDY_KEY  => array( __( 'API key', 'modern-job-board-theme' ), 'mjb_theme_sendy_clean_key', 'mjb_theme_sendy_field_key' ),
		MJB_THEME_SENDY_LIST => array( __( 'List ID', 'modern-job-board-theme' ), 'mjb_theme_sendy_clean_list', 'mjb_theme_sendy_field_list' ),
	);

	foreach ( $fields as $option => $field ) {
		register_setting(
			'mjb_settings_group',
			$option,
			array(
				'type'              => 'string',
				'default'           => '',
				'show_in_rest'      => false,
				'sanitize_callback' => $field[1],
			)
		);
		add_settings_field(
			$option,
			$field[0],
			$field[2],
			'mjb-settings',
			MJB_Email_Settings::SECTION,
			array(
				'mjb_sub'   => 'apis',
				'mjb_group' => 'sendy',
				'label_for' => $option,
			)
		);
	}
}
add_action( 'admin_init', 'mjb_theme_sendy_settings', 20 );

/**
 * @param mixed $value Posted value; null when the form didn't have the field.
 * @return string
 */
function mjb_theme_sendy_clean_url( $value ) {
	if ( null === $value ) {
		return (string) get_option( MJB_THEME_SENDY_URL, '' );
	}

	$url = untrailingslashit( esc_url_raw( trim( (string) $value ), array( 'https' ) ) );

	return 0 === strpos( $url, 'https://' ) ? $url : '';
}

/**
 * A blank key keeps the saved one, so it is never shown in the page.
 *
 * @param mixed $value Posted value.
 * @return string
 */
function mjb_theme_sendy_clean_key( $value ) {
	$value = is_string( $value ) ? sanitize_text_field( $value ) : '';

	return '' === $value ? (string) get_option( MJB_THEME_SENDY_KEY, '' ) : $value;
}

/**
 * @param mixed $value Posted value; null when the form didn't have the field.
 * @return string
 */
function mjb_theme_sendy_clean_list( $value ) {
	return null === $value ? (string) get_option( MJB_THEME_SENDY_LIST, '' ) : sanitize_text_field( (string) $value );
}

/** Address field. */
function mjb_theme_sendy_field_url() {
	echo '<input type="url" class="regular-text" id="' . esc_attr( MJB_THEME_SENDY_URL ) . '" name="' . esc_attr( MJB_THEME_SENDY_URL ) . '" value="' . esc_attr( get_option( MJB_THEME_SENDY_URL, '' ) ) . '" placeholder="https://">';
}

/** Key field. */
function mjb_theme_sendy_field_key() {
	$saved = '' !== (string) get_option( MJB_THEME_SENDY_KEY, '' );
	echo '<input type="password" class="regular-text" id="' . esc_attr( MJB_THEME_SENDY_KEY ) . '" name="' . esc_attr( MJB_THEME_SENDY_KEY ) . '" value="" autocomplete="new-password" placeholder="' . esc_attr( $saved ? __( 'Saved. Leave empty to keep it.', 'modern-job-board-theme' ) : '' ) . '">';
	echo '<p class="description">' . esc_html__( 'In Sendy, under Settings → Your API key.', 'modern-job-board-theme' ) . '</p>';
}

/** List field, with how the connection is doing. */
function mjb_theme_sendy_field_list() {
	echo '<input type="text" class="regular-text" id="' . esc_attr( MJB_THEME_SENDY_LIST ) . '" name="' . esc_attr( MJB_THEME_SENDY_LIST ) . '" value="' . esc_attr( get_option( MJB_THEME_SENDY_LIST, '' ) ) . '">';
	echo '<p class="description">' . esc_html__( 'In Sendy, under View all lists, in the ID column.', 'modern-job-board-theme' ) . '</p>';

	if ( mjb_theme_sendy_ready() ) {
		$check = mjb_theme_sendy_check();
		echo '<p class="description"><strong>' . esc_html(
			$check['ok']
				/* translators: %s: number of people */
				? sprintf( _n( 'Connected: %s person on the list.', 'Connected: %s people on the list.', (int) $check['reply'], 'modern-job-board-theme' ), number_format_i18n( (int) $check['reply'] ) )
				/* translators: %s: Sendy's answer */
				: sprintf( __( 'Not connected. Sendy says: %s', 'modern-job-board-theme' ), $check['reply'] )
		) . '</strong></p>';
	}
}

/* ---------- Talking to Sendy ---------- */

/**
 * @return bool All three settings are filled in.
 */
function mjb_theme_sendy_ready() {
	return '' !== (string) get_option( MJB_THEME_SENDY_URL, '' ) && '' !== (string) get_option( MJB_THEME_SENDY_KEY, '' ) && '' !== (string) get_option( MJB_THEME_SENDY_LIST, '' );
}

/**
 * Status for the services list.
 *
 * @return string connected|setup|off
 */
function mjb_theme_sendy_status() {
	if ( ! mjb_theme_sendy_ready() ) {
		return '' === get_option( MJB_THEME_SENDY_URL, '' ) . get_option( MJB_THEME_SENDY_KEY, '' ) . get_option( MJB_THEME_SENDY_LIST, '' ) ? 'off' : 'setup';
	}

	$check = mjb_theme_sendy_check();

	return $check['ok'] ? 'connected' : 'setup';
}

/**
 * One call. The key goes in the request body, never in an address or a log.
 *
 * @param string $path Path in Sendy.
 * @param array  $args Fields.
 * @return string|null Sendy's answer, or null when it couldn't be reached.
 */
function mjb_theme_sendy_call( $path, $args ) {
	$response = wp_remote_post(
		get_option( MJB_THEME_SENDY_URL, '' ) . $path,
		array(
			'timeout'     => 10,
			'redirection' => 0,
			'body'        => array( 'api_key' => get_option( MJB_THEME_SENDY_KEY, '' ) ) + $args,
		)
	);

	if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
		return null;
	}

	return trim( wp_strip_all_tags( wp_remote_retrieve_body( $response ) ) );
}

/**
 * Ask Sendy how many people are on the list: that needs a right address, key
 * and list. Remembered for five minutes, for these settings only.
 *
 * @return array{ok: bool, reply: string}
 */
function mjb_theme_sendy_check() {
	$settings = md5( get_option( MJB_THEME_SENDY_URL, '' ) . '|' . get_option( MJB_THEME_SENDY_KEY, '' ) . '|' . get_option( MJB_THEME_SENDY_LIST, '' ) );
	$saved    = get_transient( 'mjb_theme_sendy_check' );

	if ( is_array( $saved ) && $settings === $saved['for'] ) {
		return $saved;
	}

	$reply = mjb_theme_sendy_call( '/api/subscribers/active-subscriber-count.php', array( 'list_id' => get_option( MJB_THEME_SENDY_LIST, '' ) ) );

	// Sendy 6 answers nothing at all, instead of 0, for a list without people. A wrong key or list has a message.
	if ( '' === $reply ) {
		$reply = '0';
	}

	$check = array(
		'for'   => $settings,
		'ok'    => null !== $reply && ctype_digit( $reply ),
		'reply' => null === $reply ? __( 'no answer. Check the address.', 'modern-job-board-theme' ) : substr( $reply, 0, 120 ),
	);
	set_transient( 'mjb_theme_sendy_check', $check, 5 * MINUTE_IN_SECONDS );

	return $check;
}

/* ---------- Keeping the list right ---------- */

/**
 * Sign-ups in one state.
 *
 * @param array $meta_query Meta query.
 * @param int   $limit      How many.
 * @return int[]
 */
function mjb_theme_sendy_signups( $meta_query, $limit ) {
	return get_posts(
		array(
			'post_type'   => MJB_THEME_SIGNUP_CPT,
			'post_status' => 'private',
			'numberposts' => $limit,
			'orderby'     => 'ID',
			'order'       => 'DESC',
			'fields'      => 'ids',
			'meta_query'  => $meta_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Background job.
		)
	);
}

/**
 * Bring Sendy and the sign-ups in line.
 */
function mjb_theme_sendy_sync() {
	if ( ! mjb_theme_sendy_ready() || get_transient( 'mjb_theme_sendy_lock' ) ) {
		return;
	}

	set_transient( 'mjb_theme_sendy_lock', 1, 10 * MINUTE_IN_SECONDS );
	mjb_theme_sendy_sync_now();
	delete_transient( 'mjb_theme_sendy_lock' );
}
add_action( 'mjb_theme_sendy_sync', 'mjb_theme_sendy_sync' );
add_action( 'mjb_theme_sendy_soon', 'mjb_theme_sendy_sync' );

/**
 * Take off, add, then look up. It stops at the first call that fails, and the
 * next hour carries on from there.
 */
function mjb_theme_sendy_sync_now() {
	$list = get_option( MJB_THEME_SENDY_LIST, '' );

	foreach ( mjb_theme_sendy_signups( array( array( 'key' => '_mjb_signup_sendy', 'value' => 'stop' ) ), 50 ) as $id ) {
		$reply = mjb_theme_sendy_call( '/unsubscribe', array( 'email' => get_post_meta( $id, '_mjb_signup_email', true ), 'list' => $list, 'boolean' => 'true' ) );

		if ( ! in_array( $reply, array( '1', 'true', 'Email does not exist.', 'Invalid email address.' ), true ) ) {
			return;
		}

		delete_post_meta( $id, '_mjb_signup_sendy' );
		update_post_meta( $id, '_mjb_signup_sendy_off', time() );
	}

	$waiting = array(
		array( 'key' => '_mjb_signup_updates', 'compare' => 'EXISTS' ),
		array( 'key' => '_mjb_signup_sendy', 'compare' => 'NOT EXISTS' ),
	);

	foreach ( mjb_theme_sendy_signups( $waiting, 50 ) as $id ) {
		$email = (string) get_post_meta( $id, '_mjb_signup_email', true );

		// Addresses set aside for examples can only bounce, which counts against the sender.
		if ( preg_match( '/(@|\.)(example\.(com|net|org)|test|example|invalid|localhost)$/i', $email ) ) {
			update_post_meta( $id, '_mjb_signup_sendy', 'refused' );
			continue;
		}

		$reply = mjb_theme_sendy_call(
			'/subscribe',
			array(
				'email'    => $email,
				'list'     => $list,
				'referrer' => home_url( '/get-started/' ),
				'gdpr'     => 'true',
				'boolean'  => 'true',
			)
		);

		if ( in_array( $reply, array( '1', 'true', 'Already subscribed.' ), true ) ) {
			update_post_meta( $id, '_mjb_signup_sendy', 'on' );
			update_post_meta( $id, '_mjb_signup_sendy_checked', time() );
		} elseif ( in_array( $reply, array( 'Bounced email address.', 'Email is suppressed.', 'Invalid email address.' ), true ) ) {
			update_post_meta( $id, '_mjb_signup_sendy', 'refused' );
		} else {
			return;
		}
	}

	// Who left before: someone may have come back through Sendy.
	if ( get_transient( 'mjb_theme_sendy_look' ) || ! get_transient( 'mjb_theme_sendy_looked' ) ) {
		delete_transient( 'mjb_theme_sendy_look' );
		set_transient( 'mjb_theme_sendy_looked', 1, DAY_IN_SECONDS );

		$left = array(
			array( 'key' => '_mjb_signup_sendy_off', 'compare' => 'EXISTS' ),
			array( 'key' => '_mjb_signup_updates', 'compare' => 'NOT EXISTS' ),
			array( 'key' => '_mjb_signup_sendy', 'compare' => 'NOT EXISTS' ),
		);

		foreach ( mjb_theme_sendy_signups( $left, 200 ) as $id ) {
			update_post_meta( $id, '_mjb_signup_sendy', 'check' );
		}
	}

	// Subscribed again in Sendy: only its own answer puts them back.
	foreach ( mjb_theme_sendy_signups( array( array( 'key' => '_mjb_signup_sendy', 'value' => 'check' ) ), 50 ) as $id ) {
		$reply = mjb_theme_sendy_call( '/api/subscribers/subscription-status.php', array( 'email' => get_post_meta( $id, '_mjb_signup_email', true ), 'list_id' => $list ) );

		if ( 'Subscribed' === $reply ) {
			update_post_meta( $id, '_mjb_signup_updates', gmdate( 'c' ) );
			update_post_meta( $id, '_mjb_signup_sendy', 'on' );
			update_post_meta( $id, '_mjb_signup_sendy_checked', time() );
			delete_post_meta( $id, '_mjb_signup_sendy_off' );
		} elseif ( in_array( $reply, array( 'Unsubscribed', 'Unconfirmed', 'Bounced', 'Soft bounced', 'Complained', 'Email does not exist in list' ), true ) ) {
			delete_post_meta( $id, '_mjb_signup_sendy' );
		} else {
			return;
		}
	}

	$due = array(
		array( 'key' => '_mjb_signup_sendy', 'value' => 'on' ),
		array( 'key' => '_mjb_signup_sendy_checked', 'value' => time() - DAY_IN_SECONDS, 'compare' => '<', 'type' => 'NUMERIC' ),
	);

	foreach ( mjb_theme_sendy_signups( $due, 100 ) as $id ) {
		$reply = mjb_theme_sendy_call( '/api/subscribers/subscription-status.php', array( 'email' => get_post_meta( $id, '_mjb_signup_email', true ), 'list_id' => $list ) );

		if ( in_array( $reply, array( 'Unsubscribed', 'Bounced', 'Complained', 'Email does not exist in list' ), true ) ) {
			delete_post_meta( $id, '_mjb_signup_updates' );
			delete_post_meta( $id, '_mjb_signup_sendy' );
			delete_post_meta( $id, '_mjb_signup_sendy_checked' );
			update_post_meta( $id, '_mjb_signup_sendy_off', time() );
		} elseif ( in_array( $reply, array( 'Subscribed', 'Unconfirmed', 'Soft bounced' ), true ) ) {
			update_post_meta( $id, '_mjb_signup_sendy_checked', time() );
		} else {
			return;
		}
	}
}

/**
 * Someone asked for updates: add them in a moment.
 *
 * @param int $id Sign-up id.
 */
function mjb_theme_sendy_add( $id ) {
	delete_post_meta( $id, '_mjb_signup_sendy' );
	mjb_theme_sendy_soon();
}
add_action( 'mjb_theme_signup_updates_on', 'mjb_theme_sendy_add' );

/**
 * Someone stopped the updates here: tell Sendy, if it knows them.
 *
 * @param int $id Sign-up id.
 */
function mjb_theme_sendy_remove( $id ) {
	if ( 'on' === get_post_meta( $id, '_mjb_signup_sendy', true ) ) {
		update_post_meta( $id, '_mjb_signup_sendy', 'stop' );
		mjb_theme_sendy_soon();
	}
}
add_action( 'mjb_theme_signup_updates_off', 'mjb_theme_sendy_remove' );

/**
 * Sendy's "On unsubscribe" and "On subscribe" rules call this address.
 */
function mjb_theme_sendy_route() {
	register_rest_route(
		'mjb-theme/v1',
		'/sendy',
		array(
			'methods'             => 'POST',
			'callback'            => 'mjb_theme_sendy_webhook',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'mjb_theme_sendy_route' );

/**
 * Look one address up in Sendy again, soon. Sendy doesn't sign its calls, so
 * nothing in them is believed: only Sendy's own answer changes anything. The
 * reply is the same whether or not the address is known here.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function mjb_theme_sendy_webhook( $request ) {
	$email = $request->get_param( 'email' );
	$email = is_string( $email ) ? strtolower( sanitize_email( $email ) ) : '';
	$id    = $email && mjb_theme_sendy_ready() ? mjb_theme_signup_find( $email ) : 0;

	if ( $id && 'on' === get_post_meta( $id, '_mjb_signup_sendy', true ) ) {
		update_post_meta( $id, '_mjb_signup_sendy_checked', 0 );
		mjb_theme_sendy_soon();
	} elseif ( $id && ! get_post_meta( $id, '_mjb_signup_updates', true ) && ! get_post_meta( $id, '_mjb_signup_sendy', true ) ) {
		update_post_meta( $id, '_mjb_signup_sendy', 'check' );
		mjb_theme_sendy_soon();
	}

	return new WP_REST_Response( array( 'ok' => true ) );
}

/** Run the sync with the next WP-Cron pass (its own hook, so the hourly one stays single). */
function mjb_theme_sendy_soon() {
	if ( mjb_theme_sendy_ready() ) {
		wp_schedule_single_event( time(), 'mjb_theme_sendy_soon' );
	}
}

/** Hourly, once Sendy is set up. */
function mjb_theme_sendy_schedule() {
	$next = wp_get_schedule( 'mjb_theme_sendy_sync' );

	if ( mjb_theme_sendy_ready() && ! $next ) {
		wp_schedule_event( time() + MINUTE_IN_SECONDS, 'hourly', 'mjb_theme_sendy_sync' );
	} elseif ( ! mjb_theme_sendy_ready() && $next ) {
		wp_clear_scheduled_hook( 'mjb_theme_sendy_sync' );
	}
}
add_action( 'admin_init', 'mjb_theme_sendy_schedule', 30 );

/* ---------- The Unsubscribed and Subscribed pages ---------- */

/**
 * Address of one of the two pages.
 *
 * @param string $slug unsubscribed|subscribed.
 * @return string Empty when the page isn't published.
 */
function mjb_theme_updates_page( $slug ) {
	$page = get_page_by_path( $slug );

	return $page instanceof WP_Post && 'publish' === $page->post_status ? (string) get_permalink( $page ) : '';
}

/**
 * The "subscribe again" link the visitor came with: Sendy's, or this site's own
 * signed one. Anything else is ignored, so the button can't be pointed elsewhere.
 *
 * @return string
 */
function mjb_theme_resubscribe_url() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read only, and checked below.
	$url  = isset( $_GET['resubscribe_url'] ) ? esc_url_raw( trim( wp_unslash( $_GET['resubscribe_url'] ) ), array( 'https', 'http' ) ) : '';
	$host = static function ( $address ) {
		return preg_replace( '/^www\./', '', strtolower( (string) wp_parse_url( $address, PHP_URL_HOST ) ) );
	};

	if ( '' === $url || '' === $host( $url ) ) {
		return '';
	}

	if ( $host( $url ) === $host( get_option( MJB_THEME_SENDY_URL, '' ) ) && 'https' === wp_parse_url( $url, PHP_URL_SCHEME ) ) {
		return $url;
	}

	return 0 === strpos( $url, home_url( '/?mjb_signup=again&' ) ) ? $url : '';
}

/**
 * "Subscribe Again": a button that links to #subscribe-again gets the visitor's
 * own link. Without one it leads to the Get Started form.
 *
 * @param string $html Rendered button block.
 * @return string
 */
function mjb_theme_resubscribe_button( $html ) {
	if ( false === strpos( $html, '#subscribe-again"' ) ) {
		return $html;
	}

	$url  = mjb_theme_resubscribe_url();
	$html = preg_replace( '/href="[^"]*#subscribe-again"/', 'href="' . str_replace( '$', '\\$', esc_url( $url ? $url : home_url( '/get-started/#get-started-form' ) ) ) . '"', $html );

	return $url ? str_replace( '<a ', '<a rel="nofollow" ', $html ) : $html;
}
add_filter( 'render_block_core/button', 'mjb_theme_resubscribe_button' );

/**
 * Someone reached the Subscribed page: look up who is back. Visits within a
 * minute of each other share one look-up.
 */
function mjb_theme_subscribed_visit() {
	if ( ! is_page( 'subscribed' ) || ! mjb_theme_sendy_ready() ) {
		return;
	}

	set_transient( 'mjb_theme_sendy_look', 1, DAY_IN_SECONDS );
	wp_schedule_single_event( get_transient( 'mjb_theme_sendy_visit' ) ? time() + MINUTE_IN_SECONDS : time(), 'mjb_theme_sendy_soon' );
	set_transient( 'mjb_theme_sendy_visit', 1, MINUTE_IN_SECONDS );
}
add_action( 'template_redirect', 'mjb_theme_subscribed_visit' );

/**
 * Keep the two pages out of search results: they only make sense after a click
 * in an email.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function mjb_theme_updates_robots( $robots ) {
	if ( is_page( array( 'unsubscribed', 'subscribed' ) ) ) {
		$robots['noindex'] = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'mjb_theme_updates_robots' );

/**
 * And out of the sitemap.
 *
 * @param array  $args      Query.
 * @param string $post_type Post type.
 * @return array
 */
function mjb_theme_updates_sitemap( $args, $post_type ) {
	if ( 'page' === $post_type ) {
		$ids = get_posts(
			array(
				'post_type'     => 'page',
				'post_name__in' => array( 'unsubscribed', 'subscribed' ),
				'fields'        => 'ids',
			)
		);
		$args['post__not_in'] = array_merge( isset( $args['post__not_in'] ) ? (array) $args['post__not_in'] : array(), $ids );
	}

	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'mjb_theme_updates_sitemap', 10, 2 );

/**
 * The "Product updates" cell of the sign-ups list.
 *
 * @param int $id Sign-up id.
 * @return string
 */
function mjb_theme_sendy_label( $id ) {
	$state = (string) get_post_meta( $id, '_mjb_signup_sendy', true );

	if ( ! mjb_theme_sendy_ready() ) {
		return __( 'Yes', 'modern-job-board-theme' );
	}

	if ( 'on' === $state ) {
		return __( 'Yes, on the Sendy list', 'modern-job-board-theme' );
	}

	return 'refused' === $state ? __( 'Yes, but Sendy can’t use this address', 'modern-job-board-theme' ) : __( 'Yes, joining the Sendy list', 'modern-job-board-theme' );
}

/**
 * One-time step: the Privacy Policy names what product updates are sent with.
 *
 * @return string
 */
function mjb_theme_site_privacy_updates() {
	$page = get_page_by_path( 'privacy-policy' );
	$old  = 'mail server or an email delivery service.</li>';
	$add  = ' Product updates go out from a mailing list we run ourselves, through Amazon Web Services (Amazon SES) in the United States.</li>';

	if ( ! $page instanceof WP_Post || 1 !== substr_count( $page->post_content, $old ) ) {
		return 'no-match';
	}

	$new = str_replace( $old, substr( $old, 0, -5 ) . $add, $page->post_content );
	$new = preg_replace( '/Last updated: \d{1,2} [A-Z][a-z]+ \d{4}/', 'Last updated: 24 December 2026', $new, 1 );
	mjb_theme_site_save_content( $page->ID, $new );

	return 'done';
}
