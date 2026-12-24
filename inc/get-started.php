<?php
/**
 * Get Started Free: an email sign-up that sends the free plugin (block
 * mjb/get-started-form, on /get-started/).
 *
 * - The form reuses the contact form's markup, styles, script and spam checks
 *   (inc/contact.php): a hidden field, a signed timestamp and a limit per hour.
 * - The visitor gets an email with a signed link that works for 7 days. The
 *   link downloads a zip of the plugin as it is installed on this site.
 * - Sign-ups are listed under "Plugin sign-ups" in wp-admin, with a CSV export
 *   of the people who asked for product updates, who also join the Sendy list
 *   (inc/sendy.php). A second request from the same
 *   address updates its entry and sends a new link.
 * - Sign-ups without the updates box are deleted after 12 months. The others
 *   stay until they unsubscribe with the link in the email.
 *
 * @package ModernJobBoardTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const MJB_THEME_SIGNUP_CPT       = 'mjb_signup';
const MJB_THEME_SIGNUP_LINK_DAYS = 7;

/**
 * Block attributes with their defaults.
 *
 * @return array
 */
function mjb_theme_signup_attributes() {
	return array(
		'submitLabel'    => array(
			'type'    => 'string',
			'default' => __( 'Email Me the Plugin', 'modern-job-board-theme' ),
		),
		'successMessage' => array(
			'type'    => 'string',
			'default' => __( 'Check your inbox: your download link is on its way. If it is not there in a few minutes, look in your spam folder.', 'modern-job-board-theme' ),
		),
	);
}

/**
 * Register the block and the sign-up post type.
 */
function mjb_theme_signup_register() {
	register_block_type(
		'mjb/get-started-form',
		array(
			'api_version'           => 3,
			'title'                 => __( 'Get Started Form', 'modern-job-board-theme' ),
			'description'           => __( 'Email sign-up that sends a download link for the free plugin.', 'modern-job-board-theme' ),
			'category'              => 'mjb',
			'icon'                  => 'download',
			'attributes'            => mjb_theme_signup_attributes(),
			'supports'              => array(
				'html'     => false,
				'align'    => false,
				'multiple' => false,
			),
			'editor_script_handles' => array( 'mjb-site-blocks-editor' ),
			'render_callback'       => 'mjb_theme_render_signup_form',
		)
	);

	register_post_type(
		MJB_THEME_SIGNUP_CPT,
		array(
			'labels'              => array(
				'name'               => __( 'Plugin sign-ups', 'modern-job-board-theme' ),
				'singular_name'      => __( 'Plugin sign-up', 'modern-job-board-theme' ),
				'menu_name'          => __( 'Plugin sign-ups', 'modern-job-board-theme' ),
				'search_items'       => __( 'Search sign-ups', 'modern-job-board-theme' ),
				'not_found'          => __( 'No sign-ups yet.', 'modern-job-board-theme' ),
				'not_found_in_trash' => __( 'No sign-ups in the trash.', 'modern-job-board-theme' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-download',
			'menu_position'       => 26,
			'supports'            => array( 'title' ),
			'capability_type'     => 'page',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'mjb_theme_signup_register' );

/**
 * The form.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function mjb_theme_render_signup_form( $attributes ) {
	$attributes = wp_parse_args( $attributes, wp_list_pluck( mjb_theme_signup_attributes(), 'default' ) );

	if ( ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		wp_enqueue_script( 'mjb-contact' );
	}

	$results = array(
		'sent'    => array( true, $attributes['successMessage'] ),
		'expired' => array( false, __( 'That download link has expired. Enter your email address for a new one.', 'modern-job-board-theme' ) ),
		'stopped' => array( true, __( 'You will not get any more product updates from us.', 'modern-job-board-theme' ) ),
	) + mjb_theme_signup_errors();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display of a redirect result.
	$result = isset( $_GET['mjb_get'] ) ? sanitize_key( wp_unslash( $_GET['mjb_get'] ) ) : '';
	$notice = isset( $results[ $result ] ) ? $results[ $result ] : null;

	ob_start();
	?>
	<form class="mjb-contact-form mjb-signup-form" id="get-started-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-success="<?php echo esc_attr( $attributes['successMessage'] ); ?>" data-error="<?php esc_attr_e( 'We could not send the email. Please try again.', 'modern-job-board-theme' ); ?>">
		<input type="hidden" name="action" value="mjb_get_started" />
		<input type="hidden" name="mjb_page" value="<?php echo esc_attr( (string) get_the_ID() ); ?>" />
		<input type="hidden" name="mjb_contact_ts" value="<?php echo esc_attr( mjb_theme_contact_stamp( time() ) ); ?>" />
		<div class="mjb-contact-form__hp" aria-hidden="true">
			<label for="mjb-signup-website"><?php esc_html_e( 'Leave this field empty', 'modern-job-board-theme' ); ?></label>
			<input type="text" id="mjb-signup-website" name="website" value="" tabindex="-1" autocomplete="off" />
		</div>
		<div class="mjb-contact-form__status" role="status" aria-live="polite" tabindex="-1">
			<?php if ( $notice ) : ?>
				<p class="mjb-contact-form__notice <?php echo $notice[0] ? 'is-success' : 'is-error'; ?>"><?php echo esc_html( $notice[1] ); ?></p>
			<?php endif; ?>
		</div>
		<div class="mjb-contact-form__grid">
			<div class="mjb-field mjb-field--email">
				<label for="mjb-signup-email"><?php esc_html_e( 'Email address', 'modern-job-board-theme' ); ?><span class="mjb-field__req" aria-hidden="true">*</span></label>
				<input type="email" id="mjb-signup-email" name="email" autocomplete="email" maxlength="190" required aria-required="true" aria-describedby="mjb-signup-email-error" />
				<p class="mjb-field__error" id="mjb-signup-email-error" hidden></p>
			</div>
			<div class="mjb-field mjb-field--consent">
				<label class="mjb-check" for="mjb-signup-updates">
					<input type="checkbox" id="mjb-signup-updates" name="updates" value="1" />
					<span><?php esc_html_e( 'Also email me about new versions and features. You can unsubscribe at any time.', 'modern-job-board-theme' ); ?></span>
				</label>
			</div>
			<div class="mjb-contact-form__actions">
				<button type="submit" class="btn btn-primary mjb-contact-form__submit"><?php echo esc_html( $attributes['submitLabel'] ); ?></button>
			</div>
			<p class="mjb-signup-form__note">
				<?php
				printf(
					/* translators: %s: link to the privacy policy */
					esc_html__( 'We use your address to send the plugin, as described in our %s.', 'modern-job-board-theme' ),
					mjb_theme_contact_privacy_link() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
				);
				?>
			</p>
		</div>
	</form>
	<?php
	return (string) ob_get_clean();
}

/**
 * What can go wrong, by result code: whether it worked, and the message.
 *
 * @return array
 */
function mjb_theme_signup_errors() {
	return array(
		'email' => array( false, __( 'Please enter a valid email address.', 'modern-job-board-theme' ) ),
		'old'   => array( false, __( 'This form has expired. Please reload the page and try again.', 'modern-job-board-theme' ) ),
		'quick' => array( false, __( 'That was very quick. Please wait a moment and try again.', 'modern-job-board-theme' ) ),
		'many'  => array( false, __( 'You have asked several times in the last hour. Please try again later.', 'modern-job-board-theme' ) ),
		'mail'  => array( false, __( 'We could not send the email. Please try again, or contact us and we will help.', 'modern-job-board-theme' ) ),
	);
}

/**
 * Handle a sign-up (admin-post.php, signed in or not).
 */
function mjb_theme_signup_handle() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Public form; protected by the signed timestamp, hidden field and hourly limit.
	$page_id = isset( $_POST['mjb_page'] ) ? absint( $_POST['mjb_page'] ) : 0;
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$updates = ! empty( $_POST['updates'] );
	$trap    = isset( $_POST['website'] ) ? trim( (string) wp_unslash( $_POST['website'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Only checked for emptiness.
	$age     = mjb_theme_contact_stamp_age( isset( $_POST['mjb_contact_ts'] ) ? sanitize_text_field( wp_unslash( $_POST['mjb_contact_ts'] ) ) : '' );
	// phpcs:enable
	$page = $page_id ? get_post( $page_id ) : null;
	$back = $page instanceof WP_Post && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/get-started/' );
	$rate = str_replace( 'mjb_contact_rl_', 'mjb_signup_rl_', mjb_theme_contact_visitor_key() );
	$sent = (int) get_transient( $rate );

	if ( '' !== $trap ) {
		$result = 'sent'; // Bots that fill in the hidden field are told it worked.
	} elseif ( null === $age || $age > DAY_IN_SECONDS ) {
		$result = 'old';
	} elseif ( '' === $email || ! is_email( $email ) ) {
		$result = 'email';
	} elseif ( $age < MJB_THEME_CONTACT_MIN_AGE ) {
		$result = 'quick';
	} elseif ( $sent >= MJB_THEME_CONTACT_RATE ) {
		$result = 'many';
	} else {
		set_transient( $rate, $sent + 1, HOUR_IN_SECONDS );
		$result = mjb_theme_signup_save_and_send( strtolower( $email ), $updates ) ? 'sent' : 'mail';
	}

	if ( isset( $_SERVER['HTTP_X_MJB_AJAX'] ) ) {
		$errors = mjb_theme_signup_errors();
		$ok     = 'sent' === $result;

		wp_send_json(
			array(
				'ok'      => $ok,
				'message' => $ok ? '' : $errors[ $result ][1],
				'errors'  => (object) ( 'email' === $result ? array( 'email' => $errors['email'][1] ) : array() ),
			),
			$ok ? 200 : 400
		);
	}

	wp_safe_redirect( add_query_arg( 'mjb_get', $result, $back ) . '#get-started-form', 303 );
	exit;
}
add_action( 'admin_post_nopriv_mjb_get_started', 'mjb_theme_signup_handle' );
add_action( 'admin_post_mjb_get_started', 'mjb_theme_signup_handle' );

/**
 * The sign-up for an address, if there is one.
 *
 * @param string $email Lower-case address.
 * @return int
 */
function mjb_theme_signup_find( $email ) {
	$ids = get_posts(
		array(
			'post_type'   => MJB_THEME_SIGNUP_CPT,
			'post_status' => 'private',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => '_mjb_signup_email', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- One row, by address.
			'meta_value'  => $email, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);

	return $ids ? (int) $ids[0] : 0;
}

/**
 * Save a sign-up and email its download link.
 *
 * @param string $email   Lower-case address.
 * @param bool   $updates Whether the updates box was ticked.
 * @return bool Whether the email was handed over for sending.
 */
function mjb_theme_signup_save_and_send( $email, $updates ) {
	$id = mjb_theme_signup_find( $email );

	if ( ! $id ) {
		$id = wp_insert_post(
			array(
				'post_type'   => MJB_THEME_SIGNUP_CPT,
				'post_status' => 'private',
				'post_title'  => $email,
				'meta_input'  => array( '_mjb_signup_email' => $email ),
			)
		);
	}

	if ( ! $id || is_wp_error( $id ) ) {
		return false;
	}

	// Leaving the box empty on a second visit doesn't unsubscribe: anyone could type the address.
	if ( $updates && ! get_post_meta( $id, '_mjb_signup_updates', true ) ) {
		update_post_meta( $id, '_mjb_signup_updates', gmdate( 'c' ) );
		do_action( 'mjb_theme_signup_updates_on', $id );
	}

	$mailed = mjb_theme_signup_mail( $id, $email );
	update_post_meta( $id, '_mjb_signup_mailed', $mailed ? 'yes' : 'no' );

	return $mailed;
}

/**
 * A signed link for a sign-up.
 *
 * @param string $what    'plugin' or 'stop'.
 * @param int    $id      Sign-up id.
 * @param int    $expires Unix time, or 0 for never.
 * @return string
 */
function mjb_theme_signup_link( $what, $id, $expires = 0 ) {
	return add_query_arg(
		array(
			'mjb_signup' => $what,
			'id'         => (int) $id,
			'until'      => (int) $expires,
			'key'        => mjb_theme_signup_key( $what, $id, $expires ),
		),
		home_url( '/' )
	);
}

/**
 * Signature for a link. It includes the address, so a deleted sign-up's links stop working.
 *
 * @param string $what    'plugin' or 'stop'.
 * @param int    $id      Sign-up id.
 * @param int    $expires Unix time.
 * @return string
 */
function mjb_theme_signup_key( $what, $id, $expires ) {
	return substr( wp_hash( 'mjb_signup|' . $what . '|' . (int) $id . '|' . (int) $expires . '|' . get_post_meta( $id, '_mjb_signup_email', true ), 'auth' ), 0, 32 );
}

/**
 * Send the download email, in the board's email design when the plugin is active.
 *
 * @param int    $id    Sign-up id.
 * @param string $email Address.
 * @return bool
 */
function mjb_theme_signup_mail( $id, $email ) {
	$link    = mjb_theme_signup_link( 'plugin', $id, time() + MJB_THEME_SIGNUP_LINK_DAYS * DAY_IN_SECONDS );
	$guide   = home_url( '/docs/installation/' );
	$subject = __( 'Your Modern Job Board download', 'modern-job-board-theme' );
	$intro   = __( 'Thanks for trying Modern Job Board. Here is the free plugin, with no limit on jobs.', 'modern-job-board-theme' );
	/* translators: %d: number of days */
	$expiry = sprintf( __( 'The link works for %d days. After that, ask for a new one on the same page.', 'modern-job-board-theme' ), MJB_THEME_SIGNUP_LINK_DAYS );
	$steps  = array(
		__( 'In your WordPress admin, go to Plugins → Add Plugin → Upload Plugin and choose the zip file.', 'modern-job-board-theme' ),
		__( 'Select Activate Plugin. The jobs page, job form, dashboards and sign-up pages are created for you.', 'modern-job-board-theme' ),
		__( 'Open Modern Job Board → Shortcodes Setup to see your pages.', 'modern-job-board-theme' ),
	);
	$stop   = get_post_meta( $id, '_mjb_signup_updates', true ) ? mjb_theme_signup_link( 'stop', $id ) : '';
	$text   = $intro . "\n\n" . __( 'Download the plugin:', 'modern-job-board-theme' ) . ' ' . $link . "\n" . $expiry . "\n\n1. " . $steps[0] . "\n2. " . $steps[1] . "\n3. " . $steps[2] . "\n\n" . __( 'Installation guide:', 'modern-job-board-theme' ) . ' ' . $guide . ( $stop ? "\n\n" . __( 'Unsubscribe from product updates:', 'modern-job-board-theme' ) . ' ' . $stop : '' );

	if ( ! class_exists( 'MJB_Email_Layout' ) || ! MJB_Email_Layout::branded() ) {
		return wp_mail( $email, $subject, $text );
	}

	$html = '<p>' . esc_html( $intro ) . '</p>'
		. '<p><a class="mjb-email-btn" href="' . esc_url( $link ) . '">' . esc_html__( 'Download the Plugin', 'modern-job-board-theme' ) . '</a></p>'
		. '<p>' . esc_html( $expiry ) . '</p>'
		. '<p><strong>' . esc_html__( 'To install it', 'modern-job-board-theme' ) . '</strong></p>'
		. '<ol><li>' . implode( '</li><li>', array_map( 'esc_html', $steps ) ) . '</li></ol>'
		. '<p><a href="' . esc_url( $guide ) . '">' . esc_html__( 'Read the installation guide', 'modern-job-board-theme' ) . '</a></p>'
		. ( $stop ? '<p><a href="' . esc_url( $stop ) . '">' . esc_html__( 'Unsubscribe from product updates', 'modern-job-board-theme' ) . '</a></p>' : '' );
	$alt  = static function ( $phpmailer ) use ( $text ) {
		$phpmailer->AltBody = $text; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer's property.
	};

	add_action( 'phpmailer_init', $alt );
	$design = MJB_Email_Layout::settings();
	$message = MJB_Email_Layout::wrap(
		MJB_Email_Layout::style_body( $html, $design['accent'] ),
		array(
			'heading'   => __( 'Your job board starts here', 'modern-job-board-theme' ),
			'preheader' => $intro,
			'type'      => 'plugin_download',
		)
	);
	$sent    = wp_mail( $email, $subject, $message, array( 'Content-Type: text/html; charset=UTF-8' ) );
	remove_action( 'phpmailer_init', $alt );

	return $sent;
}

/**
 * Follow a signed link: download the plugin, or stop the updates.
 */
function mjb_theme_signup_follow_link() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Signed links from an email.
	if ( empty( $_GET['mjb_signup'] ) ) {
		return;
	}

	$what  = sanitize_key( wp_unslash( $_GET['mjb_signup'] ) );
	$id    = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	$until = isset( $_GET['until'] ) ? absint( $_GET['until'] ) : 0;
	$key   = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : '';
	// phpcs:enable
	$form  = home_url( '/get-started/' );
	$valid = in_array( $what, array( 'plugin', 'stop', 'again' ), true ) && MJB_THEME_SIGNUP_CPT === get_post_type( $id ) && hash_equals( mjb_theme_signup_key( $what, $id, $until ), $key );

	nocache_headers();

	if ( ! $valid || ( 'plugin' === $what && $until < time() ) ) {
		wp_safe_redirect( add_query_arg( 'mjb_get', 'expired', $form ) . '#get-started-form' );
		exit;
	}

	if ( 'stop' === $what ) {
		delete_post_meta( $id, '_mjb_signup_updates' );
		do_action( 'mjb_theme_signup_updates_off', $id );
		$page = mjb_theme_updates_page( 'unsubscribed' );
		wp_safe_redirect( $page ? add_query_arg( 'resubscribe_url', rawurlencode( mjb_theme_signup_link( 'again', $id ) ), $page ) : add_query_arg( 'mjb_get', 'stopped', $form ) . '#get-started-form' );
		exit;
	}

	// "Subscribe Again" on the Unsubscribed page.
	if ( 'again' === $what ) {
		if ( ! get_post_meta( $id, '_mjb_signup_updates', true ) ) {
			update_post_meta( $id, '_mjb_signup_updates', gmdate( 'c' ) );
			do_action( 'mjb_theme_signup_updates_on', $id );
		}

		$page = mjb_theme_updates_page( 'subscribed' );
		wp_safe_redirect( $page ? $page : $form );
		exit;
	}

	$file = mjb_theme_plugin_zip();

	if ( '' === $file ) {
		wp_safe_redirect( add_query_arg( 'mjb_get', 'mail', $form ) . '#get-started-form' );
		exit;
	}

	update_post_meta( $id, '_mjb_signup_downloaded', gmdate( 'c' ) );

	while ( ob_get_level() ) {
		ob_end_clean();
	}

	header( 'Content-Type: application/zip' );
	header( 'Content-Disposition: attachment; filename="modern-job-board.zip"' );
	header( 'Content-Length: ' . filesize( $file ) );
	header( 'X-Robots-Tag: noindex' );
	readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- Streams a download.
	exit;
}
add_action( 'template_redirect', 'mjb_theme_signup_follow_link', 1 );

/**
 * A zip of the free plugin as installed here, made once per version.
 *
 * Only the plugin's own code goes in, by name: never .git, tests, or the
 * folders that can hold uploads.
 *
 * @return string Path, or '' when it can't be made.
 */
function mjb_theme_plugin_zip() {
	$source = WP_PLUGIN_DIR . '/modern-job-board';

	if ( ! defined( 'MJB_VERSION' ) || ! class_exists( 'ZipArchive' ) || ! is_file( $source . '/modern-job-board.php' ) ) {
		return '';
	}

	$uploads = wp_upload_dir( null, false );
	$dir     = $uploads['basedir'] . '/mjb-download';
	// The time of the main file too: a new copy of the same version makes a new zip.
	$file    = $dir . '/modern-job-board-' . sanitize_file_name( MJB_VERSION ) . '-' . substr( wp_hash( MJB_VERSION . '|' . filemtime( $source . '/modern-job-board.php' ) ), 0, 12 ) . '.zip';

	if ( is_file( $file ) ) {
		return $file;
	}

	if ( ! wp_mkdir_p( $dir ) ) {
		return '';
	}

	if ( ! is_file( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	$temp = $file . '.' . wp_generate_password( 8, false ) . '.tmp';
	$zip  = new ZipArchive();

	if ( true !== $zip->open( $temp, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		return '';
	}

	foreach ( array( 'modern-job-board.php', 'index.php', 'uninstall.php', 'readme.txt', 'LICENSE.txt' ) as $name ) {
		if ( is_file( $source . '/' . $name ) ) {
			$zip->addFile( $source . '/' . $name, 'modern-job-board/' . $name );
		}
	}

	foreach ( array( 'assets', 'includes', 'languages', 'lib', 'templates' ) as $folder ) {
		if ( ! is_dir( $source . '/' . $folder ) ) {
			continue;
		}

		$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $source . '/' . $folder, FilesystemIterator::SKIP_DOTS ) );

		foreach ( $files as $item ) {
			$path = str_replace( '\\', '/', substr( $item->getPathname(), strlen( $source ) + 1 ) );

			// Same exclusions as the plugin's .distignore.
			if ( $item->isFile() && ! $item->isLink() && 0 !== strpos( $path, 'assets/data/cities-by-prefix/' ) && ! preg_match( '#(^|/)\.|\.md$#i', $path ) ) {
				$zip->addFile( $item->getPathname(), 'modern-job-board/' . $path );
			}
		}
	}

	if ( ! $zip->close() || ! rename( $temp, $file ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
		return '';
	}

	// Older versions' zips go.
	foreach ( (array) glob( $dir . '/modern-job-board-*.zip' ) as $old ) {
		if ( $old !== $file ) {
			wp_delete_file( $old );
		}
	}

	return $file;
}

/* ---------- wp-admin ---------- */

/**
 * Sign-ups list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function mjb_theme_signup_columns( $columns ) {
	return array(
		'cb'             => $columns['cb'],
		'title'          => __( 'Email address', 'modern-job-board-theme' ),
		'mjb_updates'    => __( 'Product updates', 'modern-job-board-theme' ),
		'mjb_mailed'     => __( 'Email sent', 'modern-job-board-theme' ),
		'mjb_downloaded' => __( 'Downloaded', 'modern-job-board-theme' ),
		'date'           => $columns['date'],
	);
}
add_filter( 'manage_' . MJB_THEME_SIGNUP_CPT . '_posts_columns', 'mjb_theme_signup_columns' );

/**
 * Print a column cell.
 *
 * @param string $column  Column.
 * @param int    $post_id Sign-up id.
 */
function mjb_theme_signup_column( $column, $post_id ) {
	if ( 'mjb_updates' === $column ) {
		echo get_post_meta( $post_id, '_mjb_signup_updates', true ) ? esc_html( mjb_theme_sendy_label( $post_id ) ) : '—';
	} elseif ( 'mjb_mailed' === $column ) {
		echo 'yes' === get_post_meta( $post_id, '_mjb_signup_mailed', true ) ? esc_html__( 'Yes', 'modern-job-board-theme' ) : '<strong>' . esc_html__( 'Failed', 'modern-job-board-theme' ) . '</strong>';
	} elseif ( 'mjb_downloaded' === $column ) {
		$when = (string) get_post_meta( $post_id, '_mjb_signup_downloaded', true );
		echo $when ? esc_html( wp_date( get_option( 'date_format' ), strtotime( $when ) ) ) : '—';
	}
}
add_action( 'manage_' . MJB_THEME_SIGNUP_CPT . '_posts_custom_column', 'mjb_theme_signup_column', 10, 2 );

/**
 * Export button above the list: people who asked for product updates.
 *
 * @param string $which top or bottom.
 */
function mjb_theme_signup_export_button( $which ) {
	$screen = get_current_screen();

	if ( 'top' === $which && $screen && 'edit-' . MJB_THEME_SIGNUP_CPT === $screen->id && current_user_can( 'manage_options' ) ) {
		echo '<div class="alignleft actions"><a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mjb_signup_export' ), 'mjb_signup_export' ) ) . '">' . esc_html__( 'Export Product Updates List (CSV)', 'modern-job-board-theme' ) . '</a></div>';
	}
}
add_action( 'manage_posts_extra_tablenav', 'mjb_theme_signup_export_button' );

/**
 * CSV of the people who asked for product updates, each with an unsubscribe link.
 */
function mjb_theme_signup_export() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'modern-job-board-theme' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'mjb_signup_export' );
	nocache_headers();
	header( 'Content-Type: text/csv; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename="plugin-updates-list.csv"' );
	$out = fopen( 'php://output', 'w' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	fputcsv( $out, array( 'email', 'asked_for_updates', 'unsubscribe' ), ',', '"', '\\' );

	foreach ( get_posts(
		array(
			'post_type'   => MJB_THEME_SIGNUP_CPT,
			'post_status' => 'private',
			'numberposts' => -1,
			'meta_key'    => '_mjb_signup_updates', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		)
	) as $post ) {
		$email = (string) get_post_meta( $post->ID, '_mjb_signup_email', true );
		// A leading =, +, - or @ would run as a formula in a spreadsheet.
		fputcsv( $out, array( preg_match( '/^[=+\-@]/', $email ) ? "'" . $email : $email, get_post_meta( $post->ID, '_mjb_signup_updates', true ), mjb_theme_signup_link( 'stop', $post->ID ) ), ',', '"', '\\' );
	}

	exit;
}
add_action( 'admin_post_mjb_signup_export', 'mjb_theme_signup_export' );

/**
 * Daily, with the contact messages' clean-up: sign-ups older than 12 months
 * that didn't ask for updates.
 */
function mjb_theme_signup_cleanup() {
	foreach ( get_posts(
		array(
			'post_type'   => MJB_THEME_SIGNUP_CPT,
			'post_status' => 'any',
			'numberposts' => 200,
			'fields'      => 'ids',
			'date_query'  => array( array( 'before' => MJB_THEME_CONTACT_RETENTION . ' days ago' ) ),
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Daily job.
				array(
					'key'     => '_mjb_signup_updates',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	) as $id ) {
		wp_delete_post( $id, true );
	}
}
add_action( 'mjb_theme_contact_cleanup', 'mjb_theme_signup_cleanup' );
