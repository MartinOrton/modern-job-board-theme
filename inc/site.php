<?php
/**
 * Site pages: footer, contact page, legal pages and knowledge base.
 *
 * - Loads the footer, contact form and knowledge base code.
 * - css/site.css styles all of them (front end and editor).
 * - One-off set-up, each step run once and remembered in an option:
 *   creates the Contact, legal and Account pages (from inc/pages/*.html), sets the
 *   Privacy Policy page in Settings → Privacy, and arranges the Footer menu
 *   in columns. After that everything is edited in the block editor and
 *   Appearance → Menus; nothing is overwritten again.
 *
 * @package ModernJobBoardTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/footer.php';
require_once __DIR__ . '/contact.php';
require_once __DIR__ . '/get-started.php';
require_once __DIR__ . '/sendy.php';
require_once __DIR__ . '/kb.php';

/**
 * Editor script for the site blocks, with the data its controls need.
 */
function mjb_theme_site_register_editor() {
	mjb_theme_site_register_handles();

	$defaults = wp_list_pluck( mjb_theme_contact_attributes(), 'default' );
	$data     = array(
		'contact' => array(
			'topics'         => $defaults['topics'],
			'submitLabel'    => $defaults['submitLabel'],
			'successMessage' => $defaults['successMessage'],
			'adminEmail'     => current_user_can( 'manage_options' ) ? get_option( 'admin_email' ) : '',
		),
	);

	$data['signup'] = wp_list_pluck( mjb_theme_signup_attributes(), 'default' );

	if ( function_exists( 'mjb_theme_kb_editor_data' ) ) {
		$data['kb'] = mjb_theme_kb_editor_data();
	}

	wp_add_inline_script( 'mjb-site-blocks-editor', 'window.mjbSiteBlocks = ' . wp_json_encode( $data ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'mjb_theme_site_register_editor', 5 );

/**
 * Register the editor script handle early, so register_block_type() can reference it.
 */
function mjb_theme_site_register_handles() {
	if ( ! wp_script_is( 'mjb-site-blocks-editor', 'registered' ) ) {
		wp_register_script(
			'mjb-site-blocks-editor',
			get_template_directory_uri() . '/blocks/site-editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
			MJB_THEME_VERSION,
			true
		);
	}
}
add_action( 'init', 'mjb_theme_site_register_handles', 5 );

/**
 * Styles for the footer, contact form, legal pages and knowledge base.
 */
function mjb_theme_site_styles() {
	wp_enqueue_style(
		'mjb-site-style',
		get_template_directory_uri() . '/css/site.css',
		array( 'mjb-main-style' ),
		MJB_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'mjb_theme_site_styles', 20 );

/**
 * Code blocks (docs articles, feature pages): the home page's code window,
 * colour coding and a copy icon with a tooltip (js/code.js). Loaded only on
 * pages that have a Code block.
 */
function mjb_theme_code_script() {
	$post = is_singular() ? get_queried_object() : null;

	if ( ! $post instanceof WP_Post || ! has_block( 'core/code', $post ) ) {
		return;
	}

	wp_enqueue_script(
		'mjb-code',
		get_template_directory_uri() . '/js/code.js',
		array(),
		MJB_THEME_VERSION,
		true
	);
	wp_localize_script(
		'mjb-code',
		'mjbCode',
		array(
			'copy'     => __( 'Copy', 'modern-job-board-theme' ),
			'copied'   => __( 'Copied', 'modern-job-board-theme' ),
			'copyCode' => __( 'Copy code', 'modern-job-board-theme' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mjb_theme_code_script', 25 );

/**
 * Navigation progress on every public page: a bar at the top and a spinner
 * on the link or button used, until the next page shows.
 */
function mjb_theme_nav_progress_script() {
	wp_enqueue_script(
		'mjb-nav-progress',
		get_template_directory_uri() . '/js/nav-progress.js',
		array(),
		MJB_THEME_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mjb_theme_nav_progress_script', 20 );

/**
 * The same styles inside the block editor.
 */
function mjb_theme_site_editor_styles() {
	if ( ! is_admin() ) {
		return;
	}

	wp_enqueue_style(
		'mjb-site-style-editor',
		get_template_directory_uri() . '/css/site.css',
		array(),
		MJB_THEME_VERSION
	);
}
add_action( 'enqueue_block_assets', 'mjb_theme_site_editor_styles' );

/**
 * Pages created by the set-up: slug => title, excerpt and content file.
 *
 * @return array
 */
function mjb_theme_site_pages() {
	return array(
		'about-us'              => array(
			'title'   => __( 'About Us', 'modern-job-board-theme' ),
			'excerpt' => __( 'Modern Job Board is built and supported by 4Mation Digital®, a digital agency in Johannesburg that has been building websites since 1999.', 'modern-job-board-theme' ),
		),
		'contact'               => array(
			'title'   => __( 'Contact', 'modern-job-board-theme' ),
			'excerpt' => __( 'Questions about plans, a Complete Site build or a technical problem? Send us a message and we will reply by email.', 'modern-job-board-theme' ),
		),
		'get-started'           => array(
			'title'   => __( 'Get Started Free', 'modern-job-board-theme' ),
			'excerpt' => __( 'Get the free Modern Job Board plugin for WordPress by email, and have your job board live today.', 'modern-job-board-theme' ),
		),
		'pricing'               => array(
			'title'   => __( 'Modern Job Board Pricing', 'modern-job-board-theme' ),
			'excerpt' => __( 'Start free, and upgrade only when you want to earn from your board or connect it to other systems.', 'modern-job-board-theme' ),
		),
		'compare'               => array(
			'title'   => __( 'Compare Modern Job Board', 'modern-job-board-theme' ),
			'excerpt' => __( 'A plugin on your own site, a hosted service or a custom build: what each one costs, and who it suits.', 'modern-job-board-theme' ),
		),
		'privacy-policy'        => array(
			'title'   => __( 'Privacy Policy', 'modern-job-board-theme' ),
			'excerpt' => __( 'What personal information this website collects, why, how long we keep it, and your rights under POPIA and the GDPR.', 'modern-job-board-theme' ),
		),
		'terms-of-use'          => array(
			'title'   => __( 'Terms of Use', 'modern-job-board-theme' ),
			'excerpt' => __( 'The rules for using this website and the live demo job board.', 'modern-job-board-theme' ),
		),
		'cookie-policy'         => array(
			'title'   => __( 'Cookie Policy', 'modern-job-board-theme' ),
			'excerpt' => __( 'The cookies and browser storage this website uses, what they are for, and how to control them.', 'modern-job-board-theme' ),
		),
		'license-refund-policy' => array(
			'title'   => __( 'License & Refund Policy', 'modern-job-board-theme' ),
			'excerpt' => __( 'How Modern Job Board is licensed, what each plan includes, renewals, and when you can get a refund.', 'modern-job-board-theme' ),
		),
		// Where Sendy sends people (inc/sendy.php). The hero has the text, so no excerpt.
		'unsubscribed'          => array(
			'title'   => __( 'You’re unsubscribed', 'modern-job-board-theme' ),
			'excerpt' => '',
		),
		'subscribed'            => array(
			'title'   => __( 'You’re subscribed', 'modern-job-board-theme' ),
			'excerpt' => '',
		),
		'account'               => array(
			'title'   => __( 'Account', 'modern-job-board-theme' ),
			'excerpt' => __( 'Sign in to manage your Modern Job Board licences, subscriptions, invoices and downloads.', 'modern-job-board-theme' ),
		),
	);
}

/**
 * Block content for a page created by the set-up, with the site's URLs filled in.
 *
 * @param string $slug Page slug.
 * @return string
 */
function mjb_theme_site_page_content( $slug ) {
	$file = __DIR__ . '/pages/' . $slug . '.html';

	if ( ! is_readable( $file ) ) {
		return '';
	}

	$content = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file.

	return strtr(
		$content,
		array(
			'{{home}}'    => untrailingslashit( home_url() ),
			'{{updated}}' => '19 November 2026',
			// The shared call-to-action band (a synced pattern), as on the feature pages.
			'{{cta}}'     => false !== strpos( $content, '{{cta}}' ) && function_exists( 'mjb_theme_cta_block' ) ? mjb_theme_cta_block() : '',
		)
	);
}

/**
 * Create one page (or publish the WordPress draft with the same slug).
 *
 * @param string $slug Page slug.
 * @return int Page id, or 0.
 */
function mjb_theme_site_create_page( $slug ) {
	$pages = mjb_theme_site_pages();

	if ( empty( $pages[ $slug ] ) ) {
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'page',
			'name'           => $slug,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
			'posts_per_page' => 1,
		)
	);
	$page     = $existing ? $existing[0] : null;

	// A published page with this slug is the owner's: leave it as it is.
	if ( $page && 'publish' === $page->post_status ) {
		return (int) $page->ID;
	}

	$content = mjb_theme_site_page_content( $slug );

	if ( '' === $content ) {
		return 0;
	}

	$data = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $pages[ $slug ]['title'],
		'post_excerpt' => $pages[ $slug ]['excerpt'],
		'post_content' => $content,
		'post_author'  => mjb_theme_site_author(),
	);

	if ( $page ) {
		$data['ID'] = $page->ID;
	}

	// Save exactly what was built: no HTML filtering for this trusted theme content
	// (the set-up can run on a visitor's request, where filtering would apply).
	kses_remove_filters();
	$id = wp_insert_post( wp_slash( $data ), true );
	kses_init();

	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Author for pages created by the set-up: the first administrator.
 *
 * @return int
 */
function mjb_theme_site_author() {
	$admins = get_users(
		array(
			'role'    => 'administrator',
			'number'  => 1,
			'orderby' => 'ID',
			'fields'  => 'ID',
		)
	);

	return $admins ? (int) $admins[0] : 0;
}

/**
 * Run a set-up step once. The option is added before the step runs, so two
 * requests at the same moment cannot both run it.
 *
 * @param string   $option Option that remembers the step.
 * @param callable $step   Step; its return value is stored in the option.
 */
function mjb_theme_site_once( $option, $step ) {
	$state = get_option( $option, false );

	// A step that stopped half-way (a fatal error) is tried again after 10 minutes.
	if ( is_string( $state ) && 0 === strpos( $state, 'running:' ) && (int) substr( $state, 8 ) < time() - 10 * MINUTE_IN_SECONDS ) {
		delete_option( $option );
		$state = false;
	}

	if ( false !== $state || ! add_option( $option, 'running:' . time(), '', false ) ) {
		return;
	}

	$result = call_user_func( $step );
	update_option( $option, $result ? $result : 'done', false );
}

/**
 * One-off set-up of the site pages and footer menu.
 */
function mjb_theme_site_setup() {
	if ( wp_installing() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}

	mjb_theme_site_once(
		'mjb_theme_page_contact',
		static function () {
			return mjb_theme_site_create_page( 'contact' );
		}
	);

	mjb_theme_site_once(
		'mjb_theme_pages_legal',
		static function () {
			$ids = array();

			foreach ( array( 'privacy-policy', 'terms-of-use', 'cookie-policy', 'license-refund-policy' ) as $slug ) {
				$ids[ $slug ] = mjb_theme_site_create_page( $slug );
			}

			if ( ! empty( $ids['privacy-policy'] ) ) {
				update_option( 'wp_page_for_privacy_policy', $ids['privacy-policy'] );
			}

			return $ids;
		}
	);

	mjb_theme_site_once(
		'mjb_theme_page_about',
		static function () {
			return mjb_theme_site_create_page( 'about-us' );
		}
	);

	mjb_theme_site_once(
		'mjb_theme_page_account',
		static function () {
			return mjb_theme_site_create_page( 'account' );
		}
	);

	mjb_theme_site_once( 'mjb_theme_footer_menu_v2', 'mjb_theme_site_build_footer_menu' );
	mjb_theme_site_once( 'mjb_theme_legal_fonts_v1', 'mjb_theme_site_legal_drop_google_fonts' );
	mjb_theme_site_once( 'mjb_theme_footer_about_v1', 'mjb_theme_site_footer_about' );
	mjb_theme_site_once( 'mjb_theme_demo_footer_menu_v1', 'mjb_theme_site_build_demo_footer_menu' );
	mjb_theme_site_once( 'mjb_theme_kb_packages_tab_v1', 'mjb_theme_site_kb_packages_tab' );
	mjb_theme_site_once( 'mjb_theme_kb_candidate_demand_v1', 'mjb_theme_site_kb_candidate_demand' );
	mjb_theme_site_once( 'mjb_theme_kb_questions_cards_v1', 'mjb_theme_site_kb_questions_cards' );
	mjb_theme_site_once( 'mjb_theme_kb_questions_range_v1', 'mjb_theme_site_kb_questions_range' );
	mjb_theme_site_once( 'mjb_theme_kb_bubble_v1', 'mjb_theme_site_kb_bubble' );
	mjb_theme_site_once( 'mjb_theme_kb_bubble_tags_v1', 'mjb_theme_site_kb_bubble_tags' );
	mjb_theme_site_once( 'mjb_theme_job_buddy_pages_v1', 'mjb_theme_site_job_buddy_pages' );
	mjb_theme_site_once( 'mjb_theme_kb_php_hooks_v1', 'mjb_theme_site_kb_php_hooks' );
	mjb_theme_site_once( 'mjb_theme_application_progress_v1', 'mjb_theme_site_application_progress' );
	mjb_theme_site_once( 'mjb_theme_application_notes_v1', 'mjb_theme_site_application_notes' );
	mjb_theme_site_once( 'mjb_theme_duplicate_reminder_v1', 'mjb_theme_site_duplicate_and_reminder' );
	mjb_theme_site_once( 'mjb_theme_kb_screening_filter_v1', 'mjb_theme_site_kb_screening_filter' );
	mjb_theme_site_once( 'mjb_theme_pay_filter_v1', 'mjb_theme_site_pay_filter' );
	mjb_theme_site_once( 'mjb_theme_demo_pay_v1', 'mjb_theme_site_demo_pay' );
	mjb_theme_site_once( 'mjb_theme_interview_invites_v1', 'mjb_theme_site_interview_invites' );
	mjb_theme_site_once( 'mjb_theme_hiring_report_v1', 'mjb_theme_site_hiring_report' );
	mjb_theme_site_once( 'mjb_theme_candidate_details_v1', 'mjb_theme_site_candidate_details' );
	mjb_theme_site_once( 'mjb_theme_pay_kinds_v1', 'mjb_theme_site_pay_kinds' );
	mjb_theme_site_once( 'mjb_theme_note_mentions_v1', 'mjb_theme_site_note_mentions' );
	mjb_theme_site_once( 'mjb_theme_home_new_features_v1', 'mjb_theme_site_home_new_features' );
	mjb_theme_site_once( 'mjb_theme_new_feature_pages_v1', 'mjb_theme_site_new_feature_pages' );
	mjb_theme_site_once( 'mjb_theme_home_restore_v1', 'mjb_theme_site_home_restore' );
	mjb_theme_site_once( 'mjb_theme_card_points_v1', 'mjb_theme_site_card_points' );
	// Again for Private CVs, whose heading holds the [mjb_doc plural] label; done cards are skipped.
	mjb_theme_site_once( 'mjb_theme_card_points_v2', 'mjb_theme_site_card_points' );
	mjb_theme_site_once( 'mjb_theme_screening_followups_v1', 'mjb_theme_site_screening_followups' );
	mjb_theme_site_once( 'mjb_theme_home_v2_v1', 'mjb_theme_site_home_v2' );
	mjb_theme_site_once( 'mjb_theme_home_v2_icons_v1', 'mjb_theme_site_home_v2_icons' );
	mjb_theme_site_once( 'mjb_theme_get_started_links_v2', 'mjb_theme_site_get_started_links' );
	mjb_theme_site_once( 'mjb_theme_footer_new_features_v1', 'mjb_theme_site_footer_new_features' );
	mjb_theme_site_once(
		'mjb_theme_page_get_started',
		static function () {
			return mjb_theme_site_create_page( 'get-started' );
		}
	);
	mjb_theme_site_once( 'mjb_theme_home_film_v1', 'mjb_theme_site_home_film' );
	mjb_theme_site_once( 'mjb_theme_get_started_links_v3', 'mjb_theme_site_get_started_links' );
	mjb_theme_site_once( 'mjb_theme_get_started_docs_v1', 'mjb_theme_site_get_started_docs' );
	mjb_theme_site_once( 'mjb_theme_pages_ready_v1', 'mjb_theme_site_pages_ready' );
	mjb_theme_site_once( 'mjb_theme_install_video_v1', 'mjb_theme_site_install_video' );
	mjb_theme_site_once(
		'mjb_theme_plan_pages_v1',
		static function () {
			return mjb_theme_site_create_page( 'pricing' ) . ',' . mjb_theme_site_create_page( 'compare' );
		}
	);
	mjb_theme_site_once( 'mjb_theme_plan_page_links_v1', 'mjb_theme_site_plan_page_links' );
	mjb_theme_site_once( 'mjb_theme_renewal_policy_v1', 'mjb_theme_site_renewal_policy' );
	mjb_theme_site_once( 'mjb_theme_policy_date_v1', 'mjb_theme_site_policy_date' );
	mjb_theme_site_once( 'mjb_theme_seo_wording_v1', 'mjb_theme_site_seo_wording' );
	mjb_theme_site_once( 'mjb_theme_remote_places_docs_v1', 'mjb_theme_site_remote_places_docs' );
	mjb_theme_site_once( 'mjb_theme_demo_remote_places_v1', 'mjb_theme_site_demo_remote_places' );
	mjb_theme_site_once( 'mjb_theme_seo_page_slug_v1', 'mjb_theme_site_seo_page_slug' );
	mjb_theme_site_once( 'mjb_theme_compare_ticks_v1', 'mjb_theme_site_compare_ticks' );
	mjb_theme_site_once( 'mjb_theme_compare_hosting_v1', 'mjb_theme_site_compare_hosting' );
	mjb_theme_site_once( 'mjb_theme_plan_heroes_v1', 'mjb_theme_site_plan_heroes' );
	mjb_theme_site_once( 'mjb_theme_privacy_updates_v1', 'mjb_theme_site_privacy_updates' );
	mjb_theme_site_once(
		'mjb_theme_updates_pages_v1',
		static function () {
			return mjb_theme_site_create_page( 'unsubscribed' ) . ',' . mjb_theme_site_create_page( 'subscribed' );
		}
	);
	mjb_theme_site_once( 'mjb_theme_job_link_example_v1', 'mjb_theme_site_job_link_example' );
	mjb_theme_site_once( 'mjb_theme_legal_details_v1', 'mjb_theme_site_legal_details' );
}
add_action( 'init', 'mjb_theme_site_setup', 30 );

/**
 * Job links use full country names since plugin beta.304: update the REST API example.
 *
 * @return int Pages changed.
 */
function mjb_theme_site_job_link_example() {
	global $wpdb;
	$done = 0;
	$ids  = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_content LIKE '%/job/us/texas/austin/%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $ids as $id ) {
		$content = str_replace( '/job/us/texas/austin/', '/job/united-states/texas/austin/', get_post( $id )->post_content );
		if ( wp_update_post( wp_slash( array( 'ID' => (int) $id, 'post_content' => $content ) ) ) ) {
			++$done;
		}
	}

	return $done;
}

/**
 * Copy of a menu item's fields, for wp_update_nav_menu_item().
 *
 * @param WP_Post $item     Menu item.
 * @param int     $parent   New parent item id.
 * @param int     $position New position.
 * @return array
 */
function mjb_theme_site_menu_item_data( $item, $parent, $position ) {
	return array(
		'menu-item-db-id'       => $item->ID,
		'menu-item-object-id'   => $item->object_id,
		'menu-item-object'      => $item->object,
		'menu-item-parent-id'   => $parent,
		'menu-item-position'    => $position,
		'menu-item-type'        => $item->type,
		'menu-item-title'       => $item->title,
		'menu-item-url'         => $item->url,
		'menu-item-description' => $item->description,
		'menu-item-attr-title'  => $item->attr_title,
		'menu-item-target'      => $item->target,
		'menu-item-classes'     => implode( ' ', array_filter( (array) $item->classes ) ),
		'menu-item-xfn'         => $item->xfn,
		'menu-item-status'      => 'publish',
	);
}

/**
 * Arrange the Footer menu in four columns: Features, Resources, Company and
 * Legal. Links already in the footer menu are moved into the columns, the
 * feature links are copied from the Primary menu, and the new pages are
 * added. Skipped if the footer menu already has columns.
 *
 * @return string
 */
function mjb_theme_site_build_footer_menu() {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['footer'] ) ? (int) $locations['footer'] : 0;

	if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
		$menu_id = wp_create_nav_menu( __( 'Footer', 'modern-job-board-theme' ) );

		if ( is_wp_error( $menu_id ) ) {
			return 'error';
		}

		$locations['footer'] = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	$footer = (array) wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );

	foreach ( $footer as $item ) {
		if ( (int) $item->menu_item_parent ) {
			return 'has-columns';
		}
	}

	$primary = ! empty( $locations['primary'] ) ? (array) wp_get_nav_menu_items( $locations['primary'] ) : array();

	// Find a menu item whose URL ends with $suffix.
	$find = static function ( $items, $suffix, $top_only = false ) {
		foreach ( $items as $item ) {
			if ( $top_only && (int) $item->menu_item_parent ) {
				continue;
			}

			$url = untrailingslashit( (string) $item->url );

			if ( untrailingslashit( $suffix ) === substr( $url, -strlen( untrailingslashit( $suffix ) ) ) ) {
				return $item;
			}
		}

		return null;
	};

	$page_link = static function ( $slug, $title = '' ) {
		$page = get_page_by_path( $slug );

		if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status ) {
			return null;
		}

		return array(
			'title' => '' !== $title ? $title : $page->post_title,
			'page'  => $page,
		);
	};

	// Column 1: the feature links from the Primary menu's Features item.
	$features = array();
	$parent   = $find( $primary, '#features', true );

	if ( ! $parent ) {
		$parent = $find( $primary, '/features', true );
	}

	if ( $parent ) {
		foreach ( $primary as $item ) {
			// The live demo link goes in the Resources column instead.
			$path = untrailingslashit( (string) wp_parse_url( (string) $item->url, PHP_URL_PATH ) );

			if ( (int) $item->menu_item_parent !== (int) $parent->ID || '/jobs' === substr( $path, -5 ) ) {
				continue;
			}

			$link = array( 'title' => $item->title );

			if ( 'post_type' === $item->type && 'page' === $item->object ) {
				$link['page'] = get_post( $item->object_id );
			} else {
				$link['url'] = $item->url;
			}

			$features[] = $link;
		}
	}

	if ( ! $features ) {
		$all = $page_link( 'features', __( 'All features', 'modern-job-board-theme' ) );

		if ( $all ) {
			$features[] = $all;
		}

		foreach ( get_pages( array( 'child_of' => $all ? $all['page']->ID : -1, 'sort_column' => 'menu_order' ) ) as $page ) {
			$features[] = array(
				'title' => $page->post_title,
				'page'  => $page,
			);
		}
	}

	$custom = static function ( $title, $path ) {
		return array(
			'title' => $title,
			'url'   => home_url( $path ),
		);
	};

	$from_primary = static function ( $suffix, $title, $path ) use ( $find, $primary, $custom ) {
		$item = $find( $primary, $suffix, true );

		return $custom( $item ? $item->title : $title, $path );
	};

	$columns = array(
		__( 'Features', 'modern-job-board-theme' )  => $features,
		__( 'Resources', 'modern-job-board-theme' ) => array(
			$find( $footer, '/docs' ) ? $find( $footer, '/docs' ) : $page_link( 'docs', __( 'Documentation', 'modern-job-board-theme' ) ),
			$from_primary( '#developers', __( 'Developers', 'modern-job-board-theme' ), '/#developers' ),
			$from_primary( '#comparison', __( 'Compare', 'modern-job-board-theme' ), '/#comparison' ),
			$from_primary( '/jobs', __( 'Live Demo', 'modern-job-board-theme' ), '/jobs/' ),
		),
		__( 'Company', 'modern-job-board-theme' )   => array(
			$find( $footer, '#pricing' ) ? $find( $footer, '#pricing' ) : $custom( __( 'Pricing', 'modern-job-board-theme' ), '/#pricing' ),
			$page_link( 'contact' ),
			$page_link( 'about-us' ),
		),
		__( 'Legal', 'modern-job-board-theme' )     => array(
			$page_link( 'privacy-policy' ),
			$page_link( 'terms-of-use' ),
			$page_link( 'cookie-policy' ),
			$page_link( 'license-refund-policy' ),
		),
	);

	$position = 0;
	$used     = array();

	foreach ( $columns as $heading => $links ) {
		$links = array_filter( $links );

		if ( ! $links ) {
			continue;
		}

		$heading_id = mjb_theme_add_menu_item(
			$menu_id,
			array(
				'title' => $heading,
				'url'   => '#',
			),
			++$position,
			0
		);

		if ( is_wp_error( $heading_id ) ) {
			continue;
		}

		foreach ( $links as $link ) {
			if ( $link instanceof WP_Post ) {
				// An existing footer link: move it into the column.
				wp_update_nav_menu_item( $menu_id, $link->ID, mjb_theme_site_menu_item_data( $link, $heading_id, ++$position ) );
				$used[] = $link->ID;
			} else {
				mjb_theme_add_menu_item( $menu_id, $link, ++$position, $heading_id );
			}
		}
	}

	// Anything else that was in the footer menu stays, after the columns (shown in the bottom bar).
	foreach ( $footer as $item ) {
		if ( ! in_array( $item->ID, $used, true ) ) {
			wp_update_nav_menu_item( $menu_id, $item->ID, mjb_theme_site_menu_item_data( $item, 0, ++$position ) );
		}
	}

	return 'columns';
}

/**
 * Demo board: where candidates can work from, on every remote demo job that
 * doesn't say yet (Modern Job Board 0.9.0-beta.296), so the jobs list, the job
 * page and Google for Jobs show the feature. Chosen by the role in the title.
 *
 * @return string
 */
function mjb_theme_site_demo_remote_places() {
	if ( ! class_exists( 'MJB_Remote_Places' ) ) {
		return 'no-plugin';
	}

	$places = array(
		'product manager'     => array( 'United States', 'Canada' ),
		'frontend'            => array( 'Cape Town, Western Cape, South Africa', 'Kenya', 'Portugal' ),
		'wordpress'           => array( 'South Africa', 'United Kingdom', 'Netherlands' ),
		'technical writer'    => array( 'United Kingdom', 'Ireland' ),
		'account executive'   => array( 'Austin, Travis County, Texas, United States', 'Denver, Denver County, Colorado, United States' ),
		'ux researcher'       => array( 'Germany', 'Netherlands', 'Denmark' ),
		'support engineer'    => array( 'India', 'Philippines' ),
		'implementation'      => array( 'United States', 'Mexico' ),
		'qa engineer'         => array( 'Poland', 'Romania', 'South Africa' ),
		'mobile'              => array( 'California, United States', 'Oregon, United States', 'Washington, United States' ),
		'seo'                 => array( 'London, Greater London, England, United Kingdom', 'Ireland', 'Spain' ),
		'content'             => array( 'United States', 'Canada', 'United Kingdom' ),
	);

	$ids = get_posts(
		array(
			'post_type'      => 'job_listing',
			'post_status'    => array( 'publish', 'expired', 'draft', 'pending' ),
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	$done = array();

	foreach ( $ids as $id ) {
		if ( ! MJB_Remote_Places::is_remote( $id ) || MJB_Remote_Places::get( $id ) ) {
			continue;
		}

		$title = strtolower( get_the_title( $id ) );
		$pick  = array( 'United States', 'Canada' );

		foreach ( $places as $role => $list ) {
			if ( false !== strpos( $title, $role ) ) {
				$pick = $list;
				break;
			}
		}

		MJB_Remote_Places::save( $id, $pick );
		$done[] = $id;
	}

	return 'remote-places:' . implode( ',', $done );
}

/**
 * Demo board: realistic pay on every demo job that shows none, so the jobs
 * page's pay filter and Google for Jobs have something to work with.
 *
 * The amount comes from the role in the title (a typical US salary for it),
 * its seniority and the country in its location, in that country's currency:
 * a yearly range for full-time jobs, an hourly rate for part-time and a day
 * rate for contracts, per month for South Africa. Remote jobs are paid in US
 * dollars. Jobs that already show pay are left alone.
 *
 * @return string
 */
function mjb_theme_site_demo_pay() {
	$roles = array(
		'machine learning'  => 165000,
		'security'          => 150000,
		'devops'            => 140000,
		'data engineer'     => 140000,
		'backend'           => 135000,
		'frontend'          => 125000,
		'mobile'            => 130000,
		'wordpress'         => 105000,
		'qa engineer'       => 100000,
		'support engineer'  => 85000,
		'engineer'          => 130000,
		'developer'         => 120000,
		'product manager'   => 145000,
		'legal counsel'     => 150000,
		'finance manager'   => 120000,
		'scrum master'      => 115000,
		'ux researcher'     => 115000,
		'product designer'  => 115000,
		'brand designer'    => 85000,
		'designer'          => 95000,
		'data analyst'      => 90000,
		'growth marketing'  => 110000,
		'seo'               => 95000,
		'content'           => 80000,
		'social media'      => 65000,
		'community'         => 70000,
		'technical writer'  => 90000,
		'account executive' => 95000,
		'sales development' => 70000,
		'customer success'  => 85000,
		'implementation'    => 85000,
		'support'           => 55000,
		'hr business'       => 105000,
		'people partner'    => 115000,
		'recruiter'         => 80000,
		'office manager'    => 60000,
	);
	// Local currency per US dollar of pay, and the currency.
	$countries = array(
		'United States'  => array( 'USD', 1.0 ),
		'United Kingdom' => array( 'GBP', 0.55 ),
		'Ireland'        => array( 'EUR', 0.62 ),
		'Germany'        => array( 'EUR', 0.6 ),
		'France'         => array( 'EUR', 0.55 ),
		'Netherlands'    => array( 'EUR', 0.6 ),
		'Canada'         => array( 'CAD', 0.95 ),
		'Australia'      => array( 'AUD', 1.1 ),
		'South Africa'   => array( 'ZAR', 6.5 ),
	);

	$ids = get_posts(
		array(
			'post_type'      => 'job_listing',
			'post_status'    => array( 'publish', 'expired', 'draft', 'pending' ),
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	$done = array();

	foreach ( $ids as $job_id ) {
		if ( '' !== (string) get_post_meta( $job_id, '_mjb_salary_min', true ) || '' !== (string) get_post_meta( $job_id, '_mjb_salary_max', true ) || '' !== trim( (string) get_post_meta( $job_id, '_job_salary', true ) ) ) {
			continue;
		}
		$title = strtolower( get_the_title( $job_id ) );
		$base  = 75000;
		foreach ( $roles as $word => $amount ) {
			if ( false !== strpos( $title, $word ) ) {
				$base = $amount;
				break;
			}
		}
		if ( preg_match( '/\b(head|director)\b/', $title ) ) {
			$base *= 1.6;
		} elseif ( preg_match( '/\b(lead|principal|staff)\b/', $title ) ) {
			$base *= 1.35;
		} elseif ( false !== strpos( $title, 'senior' ) ) {
			$base *= 1.25;
		} elseif ( preg_match( '/\b(junior|intern|graduate)\b/', $title ) ) {
			$base *= 0.65;
		}

		$place = (string) get_post_meta( $job_id, '_job_location', true );
		$terms = wp_get_post_terms( $job_id, 'job_location', array( 'fields' => 'names' ) );
		if ( is_array( $terms ) ) {
			$place .= ' ' . implode( ' ', $terms );
		}
		$currency = 'USD';
		$factor   = 1.0;
		foreach ( $countries as $country => $money ) {
			if ( false !== stripos( $place, $country ) ) {
				$currency = $money[0];
				$factor   = $money[1];
				break;
			}
		}
		if ( false !== stripos( $place, 'San Francisco' ) || false !== stripos( $place, 'New York' ) ) {
			$factor *= 1.15;
		}

		// The same job always gets the same pay: up to 8% either side.
		$spread = ( ( crc32( $title . '|' . $job_id ) % 17 ) - 8 ) / 100;
		$year   = $base * $factor * ( 1 + $spread );

		$types = wp_get_post_terms( $job_id, 'job_type', array( 'fields' => 'slugs' ) );
		$type  = is_array( $types ) && $types ? (string) $types[0] : '';
		if ( false !== strpos( $type, 'part' ) ) {
			$unit = 'HOUR';
			$min  = (int) round( $year / 2080 );
			$max  = (int) round( $year * 1.15 / 2080 );
		} elseif ( false !== strpos( $type, 'contract' ) || false !== strpos( $type, 'freelance' ) ) {
			$unit = 'DAY';
			$min  = (int) ( round( $year * 1.3 / 260 / 25 ) * 25 );
			$max  = (int) ( round( $year * 1.55 / 260 / 25 ) * 25 );
		} elseif ( 'ZAR' === $currency ) {
			$unit = 'MONTH';
			$min  = (int) ( round( $year * 0.9 / 12 / 1000 ) * 1000 );
			$max  = (int) ( round( $year * 1.12 / 12 / 1000 ) * 1000 );
		} else {
			$unit = 'YEAR';
			$min  = (int) ( round( $year * 0.9 / 5000 ) * 5000 );
			$max  = (int) ( round( $year * 1.12 / 5000 ) * 5000 );
		}
		if ( $max <= $min ) {
			$max = $min + max( 1, (int) round( $min * 0.1 ) );
		}

		update_post_meta( $job_id, '_mjb_salary_currency', $currency );
		update_post_meta( $job_id, '_mjb_salary_min', (string) $min );
		update_post_meta( $job_id, '_mjb_salary_max', (string) $max );
		update_post_meta( $job_id, '_mjb_salary_unit', $unit );
		if ( class_exists( 'MJB_Pay' ) ) {
			MJB_Pay::index( (int) $job_id );
		}
		$key          = $currency . ' ' . strtolower( $unit );
		$done[ $key ] = ( $done[ $key ] ?? 0 ) + 1;
	}
	delete_transient( 'mjb_board_pay' );

	if ( ! $done ) {
		return 'none';
	}
	$out = array();
	foreach ( $done as $key => $count ) {
		$out[] = $key . ': ' . $count;
	}

	return 'pay added, ' . implode( ', ', $out );
}

/**
 * Feature page, Predictive search: the pay filter (Modern Job Board
 * 0.9.0-beta.274), as in inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_pay_filter() {
	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;

	return mjb_theme_site_replace_in(
		$features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/predictive-search-pretty-urls' ) : null,
		array(
			array(
				'The location, category, job type and company boxes each offer suggestions in the same way.',
				'The location, category, job type, company and pay boxes each offer suggestions in the same way: pay suggests amounts from the pay on the board\'s jobs, such as ZAR 25,000+ per month.',
			),
			array(
				'Any mix of keyword, location, category, job type and company.',
				'Any mix of keyword, location, category, job type, company and pay.',
			),
			array(
				'<tr><td>The second page of results</td><td><code>/jobs/in/remote/page/2/</code></td></tr>',
				'<tr><td>Pay of at least an amount</td><td><code>/jobs/pay/zar-25000-month/</code></td></tr><tr><td>The second page of results</td><td><code>/jobs/in/remote/page/2/</code></td></tr>',
			),
			array(
				'Keyword, location, category, job type and company. Each field suggests matches as the candidate types.',
				'Keyword, location, category, job type, company and pay. Each field suggests matches as the candidate types. Pay matches jobs in that currency whose range reaches the amount, comparing monthly and yearly pay correctly; jobs that show no pay are left out.',
			),
		)
	);
}

/**
 * Docs and feature page: follow-up screening questions and the 20-question
 * limit (Modern Job Board 0.9.0-beta.287), as in inc/kb/screening-questions.html,
 * inc/kb/manifest.json and inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_screening_followups() {
	$out  = array();
	$docs = get_page_by_path( 'screening-questions', OBJECT, 'mjb_kb' );
	$out[] = 'docs ' . mjb_theme_site_replace_in(
		$docs,
		array(
			array(
				'<p>A job can have up to 10 questions, and a multiple-choice question up to 10 choices. Deleting a question asks for confirmation first.</p>
<!-- /wp:paragraph -->',
				'<p>A job can have up to 20 questions, and a multiple-choice question up to 10 choices. Deleting a question asks for confirmation first.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"anchor":"follow-up-questions"} -->
<h2 id="follow-up-questions" class="wp-block-heading">Follow-up questions</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A follow-up is asked only after a given answer to an earlier Yes / No or multiple-choice question. For example, ask <em>How many years of React experience do you have?</em> only when the candidate answers Yes to <em>Do you know React?</em></p>
<!-- /wp:paragraph -->

<!-- wp:list {"ordered":true} -->
<ol class="wp-block-list"><!-- wp:list-item -->
<li>On the question, select <strong>Add Follow-up</strong>. The new question is added below it, already linked.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Or, on any later question, choose the question under <strong>Ask this question</strong>, then the answer under <strong>When the answer is</strong>. For a multiple-choice question, tick every answer that should ask it.</li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p>A follow-up can have follow-ups of its own, and it is indented under its question so the link is easy to see. If you move a follow-up above its question, or delete the question, it is asked always and a note says so.</p>
<!-- /wp:paragraph -->',
			),
			array(
				'Required questions must be answered; the others can be skipped. Their answers',
				'Required questions must be answered; the others can be skipped. A follow-up appears as soon as the answer that asks it is chosen, and goes away if that answer changes: one that wasn\'t asked is never required or sent. Their answers',
			),
			array(
				'<p>Select the label to see every question and answer, with each missed must-have marked.',
				'<p>Select the label to see every question and answer, with each missed must-have marked and each follow-up\'s answer indented under its question. A follow-up\'s must-have answer counts only when the candidate was asked it.',
			),
		)
	);

	// The docs card text (excerpt).
	if ( $docs instanceof WP_Post && 'Ask candidates up to 10 questions when they apply, flag must-have answers, and read the answers with each application.' === $docs->post_excerpt ) {
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $docs->ID,
					'post_excerpt' => 'Ask candidates up to 20 questions when they apply, with follow-ups after a given answer, flag must-have answers, and read the answers with each application.',
				)
			)
		);
		$out[] = 'excerpt updated';
	}

	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$feature  = $features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/employer-candidate-accounts' ) : null;
	$out[]    = 'feature ' . mjb_theme_site_replace_in(
		$feature,
		array(
			array(
				'Recruiters add up to 10 questions to a job in the Post a Job form, and candidates answer them when they apply.',
				'Recruiters add up to 20 questions to a job in the Post a Job form, including follow-ups asked only after a given answer, and candidates answer them when they apply.',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Docs and feature page: the screening filter (Modern Job Board
 * 0.9.0-beta.273), as in inc/kb/screening-questions.html and
 * inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_kb_screening_filter() {
	$out   = array();
	$out[] = 'docs ' . mjb_theme_site_replace_in(
		get_page_by_path( 'screening-questions', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<p>Select the label to see every question and answer, with each missed must-have marked. The same answers, with the summary, are in the <strong>New Application</strong> email the recruiter gets. Screening answers are included when you export a candidate\'s data and removed when you erase it.</p>
<!-- /wp:paragraph -->',
				'<p>Select the label to see every question and answer, with each missed must-have marked. The same answers, with the summary, are in the <strong>New Application</strong> email the recruiter gets. Screening answers are included when you export a candidate\'s data and removed when you erase it.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>To work through them, use <strong>Screening</strong> in the toolbar above the applications: <strong>All</strong>, <strong>Meets all</strong> or <strong>Missed</strong>, each with how many applications it has. For example, choose <strong>Missed</strong>, select them all and move them to a stage in one go. The applications still need a person to decide: nothing is rejected automatically.</p>
<!-- /wp:paragraph -->',
			),
		)
	);

	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$feature  = $features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/employer-candidate-accounts' ) : null;
	$out[]    = 'feature ' . mjb_theme_site_replace_in(
		$feature,
		array(
			array(
				'They can flag them, not filter them out. A must-have answer marks who meets it, and the recruiter still reads every application and decides.',
				'They can filter the list to Meets all or Missed, but nothing is rejected automatically. A must-have answer marks who meets it, and the recruiter still decides what happens to each application.',
			),
			array(
				'Each application then shows Meets all, or how many must-have answers were missed, with the answers a click away. Nobody is rejected automatically: the recruiter decides.',
				'Each application then shows Meets all, or how many must-have answers were missed, with the answers a click away, and the list can be filtered to either. Nobody is rejected automatically: the recruiter decides.',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Docs and feature page: duplicating a job and the expiry reminder (Modern
 * Job Board 0.9.0-beta.272), as in inc/kb/settings-reference.html,
 * inc/kb/email-notifications.html, inc/kb/posting-and-managing-jobs.html and
 * inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_duplicate_and_reminder() {
	$out      = array();
	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;

	$out[] = 'settings-reference ' . mjb_theme_site_replace_in(
		get_page_by_path( 'settings-reference', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<tr><td>Listing Duration (Days)</td><td>How long a job stays live. When it runs out, the job\'s status becomes Expired. A recruiter can republish it from their dashboard.</td></tr>',
				'<tr><td>Listing Duration (Days)</td><td>How long a job stays live. When it runs out, the job\'s status becomes Expired. A recruiter can republish it from their dashboard.</td></tr><tr><td>Expiry Reminder</td><td>How many days before a job expires its recruiter is emailed, so they can republish it or mark it filled: 3 by default, up to 30, or 0 for no reminder. Each end date is reminded once. The email is Job About to Expire on the Emails tab.</td></tr>',
			),
		)
	);

	$out[] = 'email-notifications ' . mjb_theme_site_replace_in(
		get_page_by_path( 'email-notifications', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<tr><td>New Application</td><td>Recruiter who posted the job</td><td>A candidate applies to their job</td></tr>',
				'<tr><td>New Application</td><td>Recruiter who posted the job</td><td>A candidate applies to their job</td></tr><tr><td>Job About to Expire</td><td>Recruiter who posted the job</td><td>A few days before their job expires, as set in Settings → Listings → Expiry Reminder</td></tr>',
			),
		)
	);

	$out[] = 'posting-and-managing-jobs ' . mjb_theme_site_replace_in(
		get_page_by_path( 'posting-and-managing-jobs', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<li><strong>Republish</strong> a draft or expired job. This clears the filled flag and gives the job a new end date.</li>',
				'<li><strong>Republish</strong> a draft or expired job. This clears the filled flag and gives the job a new end date. A few days before a job expires, the recruiter gets an email reminding them to republish it or mark it filled.</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><strong>Duplicate</strong> a job to post a similar one. The copy is a draft with the same details, screening questions and categories, and opens in the job form so you can change it and publish it.</li>',
			),
		)
	);

	$out[] = 'feature ' . mjb_theme_site_replace_in(
		$features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/frontend-job-submission' ) : null,
		array(
			array(
				'<li class="mjb-i-refresh-cw"><strong>Republish an expired job</strong> Bring a closed role back without typing it again.</li>
<!-- /wp:list-item -->',
				'<li class="mjb-i-refresh-cw"><strong>Republish an expired job</strong> Bring a closed role back without typing it again. Recruiters are emailed a few days before a job expires.</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"mjb-i-copy"} -->
<li class="mjb-i-copy"><strong>Duplicate a job</strong> Start a similar listing from an old one, with its details and screening questions, and publish it when it is ready.</li>
<!-- /wp:list-item -->',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Docs and feature page: private notes on applications (Modern Job Board
 * 0.9.0-beta.271, Pro 0.1.0-alpha.51), as in
 * inc/kb/application-stages-and-ratings.html, inc/kb/recruiter-mcp.html and
 * inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_application_notes() {
	$out      = array();
	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;

	$out[] = 'stages ' . mjb_theme_site_replace_in(
		get_page_by_path( 'application-stages-and-ratings', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<p>Board staff see and change ratings in the wp-admin Applications tab, where the Rating column can be sorted, and on each candidate\'s profile. Only the job\'s recruiter and board staff can see a rating: candidates never do. Ratings are included when you export a candidate\'s data and removed when you erase it.</p>
<!-- /wp:paragraph -->',
				'<p>Board staff see and change ratings in the wp-admin Applications tab, where the Rating column can be sorted, and on each candidate\'s profile. Only the job\'s recruiter and board staff can see a rating: candidates never do. Ratings are included when you export a candidate\'s data and removed when you erase it.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"anchor":"private-notes"} -->
<h2 id="private-notes" class="wp-block-heading">Private notes</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Recruiters keep notes on an application from the <strong>Notes</strong> column in a job\'s applications: it shows how many notes there are, and selecting it opens them under the row, newest first, with who wrote each one and when. Type in the box and select <strong>Add Note</strong>, or press Ctrl or Cmd + Enter. Each note can be up to 2,000 characters, and its writer can delete it.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Notes are for the recruiter and their team: on Business, teammates on the company account see and add them too. Candidates never see them. Notes added through the recruiter AI assistant appear in the same list. They are removed when you erase a candidate\'s data.</p>
<!-- /wp:paragraph -->',
			),
		)
	);

	$out[] = 'mcp ' . mjb_theme_site_replace_in(
		get_page_by_path( 'recruiter-mcp', OBJECT, 'mjb_kb' ),
		array(
			array(
				'Notes on an application that can only be added to. They do not change the application, its stage or your staff notes.',
				'The private notes on an application, the same ones as in the Notes column of the recruiter dashboard. The assistant can add notes but not delete them, and they do not change the application, its stage or your staff notes.',
			),
		)
	);

	$out[] = 'feature ' . mjb_theme_site_replace_in(
		$features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/employer-candidate-accounts' ) : null,
		array(
			array(
				'Each application moves through your stages, from New to Hired or Rejected, and can get a star rating.',
				'Each application moves through your stages, from New to Hired or Rejected, and can get a star rating and private notes for the team.',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Docs and feature page: Application Progress for candidates (Modern Job
 * Board 0.9.0-beta.270), as in inc/kb/candidate-accounts.html,
 * inc/kb/application-stages-and-ratings.html and inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_application_progress() {
	$out      = array();
	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;

	$out[] = 'accounts ' . mjb_theme_site_replace_in(
		get_page_by_path( 'candidate-accounts', OBJECT, 'mjb_kb' ),
		array(
			array(
				'The candidate sees the stage in their dashboard and is emailed when it changes, unless the stage has <strong>Notify candidate</strong> switched off.</p>',
				'The candidate sees the stage in their dashboard and is emailed when it changes, unless the stage has <strong>Notify candidate</strong> switched off.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Selecting the stage, or the progress button beside it, opens <strong>Application Progress</strong>: each step from Applied to Hired, with the date it was reached and the current one highlighted. A rejected application ends at the last stage it reached. Stages with <strong>Notify candidate</strong> switched off are left out of the steps.</p>',
			),
		)
	);

	$out[] = 'stages ' . mjb_theme_site_replace_in(
		get_page_by_path( 'application-stages-and-ratings', OBJECT, 'mjb_kb' ),
		array(
			array(
				'Candidates still see the stage name in their dashboard, so name stages with that in mind.',
				'Candidates still see the stage name on the application in their dashboard, so name stages with that in mind, but it is left out of the steps in Application Progress.',
			),
		)
	);

	$out[] = 'feature ' . mjb_theme_site_replace_in(
		$features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/employer-candidate-accounts' ) : null,
		array(
			array(
				'<td>Every application they have made</td>',
				'<td>Every application they have made, with its steps from Applied to the outcome and the date of each</td>',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Docs, PHP hooks: the admin console's hooks for add-on tabs and Job Buddy's
 * greeting and tooltip filters (Modern Job Board 0.9.0-beta.267 and
 * beta.268, Pro 0.1.0-alpha.45 to alpha.48), as in inc/kb/php-hooks.html.
 *
 * @return string
 */
function mjb_theme_site_kb_php_hooks() {
	return mjb_theme_site_replace_in(
		get_page_by_path( 'php-hooks', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<tr><td><code>mjb_after_job_search_form</code></td><td>Action</td><td>Runs after the public filter form (the alerts box uses it)</td></tr></tbody>',
				'<tr><td><code>mjb_after_job_search_form</code></td><td>Action</td><td>Runs after the public filter form (the alerts box uses it)</td></tr><tr><td><code>mjb_admin_tabs</code></td><td>Filter</td><td>Add a tab to the admin console: its ID, with a label, an icon and whether it pages</td></tr><tr><td><code>mjb_admin_tab_{tab}</code></td><td>Action</td><td>Prints your tab&#8217;s content when it opens, with the page number for lists. Replace {tab} with your tab&#8217;s ID</td></tr><tr><td><code>mjb_admin_tab_counts</code></td><td>Filter</td><td>The number beside each tab, by tab ID</td></tr><tr><td><code>mjb_admin_list_tabs</code></td><td>Filter</td><td>Tabs that load like the Jobs list: search, sorting, rows per page and paging without a page reload, with the same loading placeholders. Reload yours from your script with <code>window.mjbAdminTabs.reloadList( tab, options )</code></td></tr><tr><td><code>mjb_admin_range_tabs</code></td><td>Filter</td><td>Tabs that follow the 7 days, 30 days, 90 days or All time choice, as the Dashboard does</td></tr><tr><td><code>mjb_job_buddy_greeting</code></td><td>Filter</td><td>The message that pops up above Job Buddy&#8217;s button, after its tags are filled in (Modern Job Board Pro)</td></tr><tr><td><code>mjb_job_buddy_tooltip</code></td><td>Filter</td><td>What shows when someone points at Job Buddy&#8217;s button; the pop-up message by default (Modern Job Board Pro)</td></tr></tbody>',
			),
			array(
				'<!-- wp:paragraph {"className":"mjb-callout mjb-callout-note"} -->
<p class="mjb-callout mjb-callout-note">Check the number of arguments',
				'<!-- wp:paragraph -->
<p>Add your own tab to the admin console:</p>
<!-- /wp:paragraph -->

<!-- wp:code -->
<pre class="wp-block-code"><code>add_filter( \'mjb_admin_tabs\', function ( $tabs ) {
	$tabs&#91;\'my-report\'] = array(
		\'label\' =&gt; \'My report\',
		\'icon\'  =&gt; \'bar-chart-3\',
		\'paged\' =&gt; false,
	);
	return $tabs;
} );

add_action( \'mjb_admin_tab_my-report\', function ( $page ) {
	echo \'&lt;div class="mjb-panel"&gt;&lt;div class="mjb-panel__head"&gt;&lt;h2&gt;My report&lt;/h2&gt;&lt;/div&gt;&lt;/div&gt;\';
} );</code></pre>
<!-- /wp:code -->

<!-- wp:paragraph {"className":"mjb-callout mjb-callout-note"} -->
<p class="mjb-callout mjb-callout-note">Check the number of arguments',
			),
		)
	);
}

/**
 * Save a post's content from a set-up step.
 *
 * @param int    $post_id Post ID.
 * @param string $content Content.
 * @param array  $fields  Other post fields to save with it. A later
 *                        wp_update_post() without the content would save the
 *                        stored content again, filtered.
 */
function mjb_theme_site_save_content( $post_id, $content, $fields = array() ) {
	// Trusted theme content: save it as built. These steps can run on a
	// visitor's request, where HTML filtering would strip inline SVG icons.
	kses_remove_filters();
	wp_update_post(
		array_merge(
			wp_slash( $fields ),
			array(
				'ID'           => (int) $post_id,
				'post_content' => wp_slash( $content ),
			)
		)
	);
	kses_init();
}

/**
 * Replaces each old sentence with its new one in a post's content, only where
 * the content still has the old one exactly once. {{home}} in either is the
 * site's address, as in the docs files.
 *
 * @param WP_Post|null $post
 * @param array[]      $pairs Old and new text.
 * @return string What happened, for the set-up log.
 */
function mjb_theme_site_replace_in( $post, array $pairs ) {
	if ( ! $post instanceof WP_Post ) {
		return 'no-post';
	}

	$home    = array( '{{home}}' => untrailingslashit( home_url() ) );
	$content = str_replace( "\r\n", "\n", $post->post_content );
	$done    = 0;

	foreach ( $pairs as $pair ) {
		$old = strtr( $pair[0], $home );

		if ( 1 === substr_count( $content, $old ) ) {
			$content = str_replace( $old, strtr( $pair[1], $home ), $content );
			++$done;
		}
	}

	if ( ! $done ) {
		return 'unchanged';
	}

	mjb_theme_site_save_content( $post->ID, $content );

	return 'updated:' . $done;
}

/**
 * Feature page and docs, Job Buddy: the smiling button and its greeting, the
 * Questions tab's range, sorting and copy button, candidate demand, and the
 * Job Buddy Questions tab in the admin console (Modern Job Board Pro
 * 0.1.0-alpha.36 to alpha.49), as in inc/feature-content.json,
 * inc/kb/settings-reference.html and inc/kb/admin-console.html.
 *
 * @return string
 */
function mjb_theme_site_job_buddy_pages() {
	$out      = array();
	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$feature  = $features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/job-buddy-pro' ) : null;

	$out[] = 'feature ' . mjb_theme_site_replace_in(
		$feature,
		array(
			array(
				'A candidate taps the sparkles button and asks',
				'A candidate taps the smiling orange button and asks',
			),
			array(
				'They open Job Buddy from the floating sparkles button,',
				'They open Job Buddy from the floating smiley button,',
			),
			array(
				'The pulsing orange button sits where your scroll-to-top button is and moves up when that appears.',
				'The orange button is a smiley that grins every 10 seconds, with a short greeting above it when a visitor arrives. It sits where your scroll-to-top button is and moves up when that appears.',
			),
			array(
				'show the totals for the last 30 days and the words that come up most.',
				'show the totals for the last 7, 30 or 90 days, or all time, and the words that come up most.',
			),
			array(
				'so you know what to tell employers or import.',
				'so you know what to tell employers or import. Recruiters see the words most asked for on their dashboard, never the questions.',
			),
			array(
				'Browse the questions with how each was answered, filter them, download a CSV or delete them.',
				'Browse the questions with how each was answered: search, filter and sort them, copy one to look it up elsewhere, download a CSV or delete them.',
			),
			array(
				'Yes. Set its name and welcome message in Settings,',
				'Yes. Set its name, the greeting above its button and its welcome message in Settings, with the visitor’s first name in them if you like,',
			),
		)
	);

	$out[] = 'settings ' . mjb_theme_site_replace_in(
		get_page_by_path( 'settings-reference', OBJECT, 'mjb_kb' ),
		array(
			array(
				'set its name, welcome message, what it should know about your board',
				'set its name, the pop-up message above its button, its welcome message, what it should know about your board',
			),
			array(
				'with Job Buddy Advanced. See ',
				'with Job Buddy Advanced, and show recruiters what candidates look for. See ',
			),
		)
	);

	$out[] = 'console ' . mjb_theme_site_replace_in(
		get_page_by_path( 'admin-console', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<tr><td>[mjb_doc plural]</td><td>Every candidate [mjb_doc lower], with paging.</td></tr>',
				'<tr><td>[mjb_doc plural]</td><td>Every candidate [mjb_doc lower], with paging.</td></tr><tr><td>Job Buddy Questions</td><td>The questions visitors ask Job Buddy: totals for the range you choose, the words they use most, what your board has no jobs for yet, and the questions themselves. Shown while questions are kept. See <a href="{{home}}/docs/job-buddy/">Job Buddy</a>. (Business)</td></tr>',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Docs, Job Buddy: tags in the pop-up and welcome messages (Modern Job Board
 * Pro 0.1.0-alpha.47), as in inc/kb/job-buddy.html. Runs after
 * mjb_theme_site_kb_bubble(); each sentence is replaced only where the live
 * article still has the old one.
 *
 * @return string
 */
function mjb_theme_site_kb_bubble_tags() {
	$post = get_page_by_path( 'job-buddy', OBJECT, 'mjb_kb' );

	if ( ! $post instanceof WP_Post ) {
		return 'no-article';
	}

	$pairs = array(
		array(
			'<td>The message that pops up above the floating button a few seconds after a visitor arrives. It stays until they close it or open the chat, and doesn\'t come back that visit. Leave it empty for the default: "Hi! I\'m Job Buddy. Looking for a job, or need help applying or registering? Ask me." Up to 160 characters.</td>',
			'<td>The message that pops up above the floating button a few seconds after a visitor arrives. It stays until they close it or open the chat, and doesn\'t come back that visit. Leave it empty for the default: "Hi there! I\'m Job Buddy. Looking for a job, or need help applying or registering? Ask me.", which says "Hi Thandi!" to someone signed in. Up to 160 characters. Takes the same tags as the welcome message.</td>',
		),
		array(
			'<tr><td>Welcome message</td><td>The first message in the chat.</td></tr>',
			'<tr><td>Welcome message</td><td>The first message in the chat. Like the pop-up message, it can use the tags from your email notifications: {first_name}, {last_name}, {full_name} and {site_name}. Add what visitors who aren\'t signed in should see after a bar, such as "Hi {first_name|there}!", which shows "Hi Thandi!" or "Hi there!".</td></tr>',
		),
	);

	$content = str_replace( "\r\n", "\n", $post->post_content );
	$done    = 0;

	foreach ( $pairs as $pair ) {
		if ( 1 === substr_count( $content, $pair[0] ) ) {
			$content = str_replace( $pair[0], $pair[1], $content );
			++$done;
		}
	}

	if ( ! $done ) {
		return 'unchanged';
	}

	wp_update_post(
		array(
			'ID'           => $post->ID,
			'post_content' => wp_slash( $content ),
		)
	);

	return 'updated:' . $done;
}

/**
 * Docs, Job Buddy: the Pop-up message setting and the smiling button (Modern
 * Job Board Pro 0.1.0-alpha.46), as in inc/kb/job-buddy.html. Each sentence
 * is replaced only where the live article still has the old one.
 *
 * @return string
 */
function mjb_theme_site_kb_bubble() {
	$post = get_page_by_path( 'job-buddy', OBJECT, 'mjb_kb' );

	if ( ! $post instanceof WP_Post ) {
		return 'no-article';
	}

	$pairs = array(
		array(
			'<tr><td>Name</td><td>What visitors see, such as "Job Buddy" or "Ask Acme Jobs". Up to 40 characters.</td></tr><tr><td>Welcome message</td>',
			'<tr><td>Name</td><td>What visitors see, such as "Job Buddy" or "Ask Acme Jobs". Up to 40 characters.</td></tr><tr><td>Pop-up message</td><td>The message that pops up above the floating button a few seconds after a visitor arrives. It stays until they close it or open the chat, and doesn\'t come back that visit. Leave it empty for the default: "Hi! I\'m Job Buddy. Looking for a job, or need help applying or registering? Ask me." Up to 160 characters.</td></tr><tr><td>Welcome message</td>',
		),
		array(
			'The button is orange and gently pulses so visitors notice it.',
			'The button is orange with a smiling face that grins every 10 seconds, with a ring that pulses as it grins, so visitors notice it.',
		),
	);

	$content = str_replace( "\r\n", "\n", $post->post_content );
	$done    = 0;

	foreach ( $pairs as $pair ) {
		if ( 1 === substr_count( $content, $pair[0] ) ) {
			$content = str_replace( $pair[0], $pair[1], $content );
			++$done;
		}
	}

	if ( ! $done ) {
		return 'unchanged';
	}

	wp_update_post(
		array(
			'ID'           => $post->ID,
			'post_content' => wp_slash( $content ),
		)
	);

	return 'updated:' . $done;
}

/**
 * Docs, Job Buddy: the Questions tab's date range, sorting and copy button
 * (Modern Job Board Pro 0.1.0-alpha.44), as in inc/kb/job-buddy.html. Runs
 * after mjb_theme_site_kb_questions_cards(); each sentence is replaced only
 * where the live article still has the old one.
 *
 * @return string
 */
function mjb_theme_site_kb_questions_range() {
	$post = get_page_by_path( 'job-buddy', OBJECT, 'mjb_kb' );

	if ( ! $post instanceof WP_Post ) {
		return 'no-article';
	}

	$pairs = array(
		array(
			'<p>The <strong>Job Buddy Questions</strong> tab, in the top row of the admin console beside Jobs and Applications, shows how many questions came in over the last 30 days beside its name, and:</p>',
			'<p>The <strong>Job Buddy Questions</strong> tab, in the top row of the admin console beside Jobs and Applications, shows how many questions came in over the last 30 days beside its name. Choose <strong>7 days</strong>, <strong>30 days</strong>, <strong>90 days</strong> or <strong>All time</strong> at the top; the same choice applies on the Dashboard. The tab shows:</p>',
		),
		array(
			'<td>Questions in the last 30 days, then how many were answered with jobs, answered without jobs, found no matching jobs, were not about the board, or were not answered because of the daily limit or the AI service. These add up to the total.</td>',
			'<td>Questions in the range you chose, then how many were answered with jobs, answered without jobs, found no matching jobs, were not about the board, or were not answered because of the daily limit or the AI service. These add up to the total. Each card shows the change against the same length of time before, and <strong>View</strong> shows those questions in the list.</td>',
		),
		array(
			'<td>Every question with its date, result and page, newest first. Search the questions, filter by result, choose how many to show per page, download a CSV of what the search and filter show, or delete one question or all of them.</td>',
			'<td>The questions in the range with their date, result and page, newest first. Sort by any column, search the questions, filter by result, choose how many to show per page, copy a question (the copy button appears when you point at its row) to search for it elsewhere, download a CSV of what is shown, or delete one question or all of them.</td>',
		),
	);

	$content = str_replace( "\r\n", "\n", $post->post_content );
	$done    = 0;

	foreach ( $pairs as $pair ) {
		if ( 1 === substr_count( $content, $pair[0] ) ) {
			$content = str_replace( $pair[0], $pair[1], $content );
			++$done;
		}
	}

	if ( ! $done ) {
		return 'unchanged';
	}

	wp_update_post(
		array(
			'ID'           => $post->ID,
			'post_content' => wp_slash( $content ),
		)
	);

	return 'updated:' . $done;
}

/**
 * Docs, Job Buddy: the Job Buddy Questions tab's cards, list and results
 * (Modern Job Board Pro 0.1.0-alpha.42), as in inc/kb/job-buddy.html. Each
 * sentence is replaced only where the live article still has the old one.
 *
 * @return string
 */
function mjb_theme_site_kb_questions_cards() {
	$post = get_page_by_path( 'job-buddy', OBJECT, 'mjb_kb' );

	if ( ! $post instanceof WP_Post ) {
		return 'no-article';
	}

	$pairs = array(
		array(
			'<td>Questions in the last 30 days, how many showed jobs, how many found no matching jobs, and how many were not answered because of the daily limit or the AI service</td>',
			'<td>Questions in the last 30 days, then how many were answered with jobs, answered without jobs, found no matching jobs, were not about the board, or were not answered because of the daily limit or the AI service. These add up to the total.</td>',
		),
		array(
			'<td>Every question with its date, result and page. Filter by result, download a CSV, or delete one question or all of them.</td>',
			'<td>Every question with its date, result and page, newest first. Search the questions, filter by result, choose how many to show per page, download a CSV of what the search and filter show, or delete one question or all of them.</td>',
		),
		array(
			'<p>The results are <strong>Showed jobs</strong>, <strong>Answered</strong> (an answer without job cards),',
			'<p>The results are <strong>Answered with jobs</strong> (the row says how many jobs the answer showed, at most 5), <strong>Answered</strong> (an answer without job cards),',
		),
	);

	$content = str_replace( "\r\n", "\n", $post->post_content );
	$done    = 0;

	foreach ( $pairs as $pair ) {
		if ( 1 === substr_count( $content, $pair[0] ) ) {
			$content = str_replace( $pair[0], $pair[1], $content );
			++$done;
		}
	}

	if ( ! $done ) {
		return 'unchanged';
	}

	wp_update_post(
		array(
			'ID'           => $post->ID,
			'post_content' => wp_slash( $content ),
		)
	);

	return 'updated:' . $done;
}

/**
 * Docs, Job Buddy: the "Show recruiters what candidates are looking for"
 * section (Modern Job Board Pro 0.1.0-alpha.31), added to the live article
 * before Troubleshooting, as in inc/kb/job-buddy.html. Skipped when the
 * article already has it.
 *
 * @return string
 */
function mjb_theme_site_kb_candidate_demand() {
	$post = get_page_by_path( 'job-buddy', OBJECT, 'mjb_kb' );

	if ( ! $post instanceof WP_Post ) {
		return 'no-article';
	}

	$content = str_replace( "\r\n", "\n", $post->post_content );

	if ( false !== strpos( $content, 'what-candidates-are-looking-for' ) ) {
		return 'unchanged';
	}

	$section = '<!-- wp:heading {"level":3,"anchor":"what-candidates-are-looking-for"} -->
<h3 id="what-candidates-are-looking-for" class="wp-block-heading">Show recruiters what candidates are looking for</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>While questions are kept, recruiters see <strong>What candidates are looking for</strong> on the Overview of their dashboard, between Performance and Quick Actions. It lists up to 8 words and two-word phrases, such as "cape town" or "part time", from questions that found no matching jobs in the last 30 days. Each has the number of questions that used it, and a <strong>Post a Job</strong> button sits below the list.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Recruiters never see the questions themselves. A word is listed only once it has come up in at least 3 different questions, and masked contact details, bare numbers and greetings are left out. The suggested privacy policy wording says that employers may see which words were searched for. The list is updated every 6 hours, and the section stays hidden until a word reaches the threshold.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>It is on whenever questions are kept. To turn it off, untick <strong>Show recruiters what candidates looked for but couldn\'t find</strong> under <strong>Candidate demand</strong> in the same settings.</p>
<!-- /wp:paragraph -->

';
	$before  = array(
		'<!-- wp:heading {"anchor":"troubleshooting"} -->',
		'<h2 id="troubleshooting"',
	);

	foreach ( $before as $marker ) {
		if ( 1 === substr_count( $content, $marker ) ) {
			wp_update_post(
				array(
					'ID'           => $post->ID,
					'post_content' => wp_slash( str_replace( $marker, $section . $marker, $content ) ),
				)
			);

			return 'updated';
		}
	}

	return 'no-anchor';
}

/**
 * Docs, Selling with WooCommerce: recruiters buy from the Packages tab of
 * their dashboard (Modern Job Board 0.9.0-beta.264, Pro 0.1.0-alpha.30).
 * Updates the live article to match inc/kb/woocommerce-monetization.html;
 * each sentence is replaced only where the article still has the old one.
 *
 * @return string
 */
function mjb_theme_site_kb_packages_tab() {
	$post = get_page_by_path( 'woocommerce-monetization', OBJECT, 'mjb_kb' );

	if ( ! $post instanceof WP_Post ) {
		return 'no-article';
	}

	$pairs = array(
		array(
			'<li>Add <code>[mjb_packages]</code> to a page so recruiters can browse your packages.</li>',
			'<li>Recruiters buy from the <strong>Packages</strong> tab of their dashboard, which lists your packages. Optionally, add <code>[mjb_packages]</code> to a page to show the same packages to visitors.</li>',
		),
		array(
			'<p>The <strong>Packages</strong> tab of the recruiter dashboard shows credits left, published jobs, filled jobs and whether [mjb_doc lower] access is active, with <strong>Buy Credits</strong> and <strong>Browse Packages</strong> buttons that lead to your checkout.</p>',
			'<p>The <strong>Packages</strong> tab of the recruiter dashboard shows credits left, published jobs, filled jobs and whether [mjb_doc lower] access is active. Below that it lists your job credit packages and [mjb_doc lower] access passes, each with its price, what it gives and a <strong>Buy</strong> button that goes straight to your checkout. <strong>Feature this job</strong> products are bought from the Feature button next to each published job instead.</p>',
		),
	);

	$content = str_replace( "\r\n", "\n", $post->post_content );
	$done    = 0;

	foreach ( $pairs as $pair ) {
		if ( 1 === substr_count( $content, $pair[0] ) ) {
			$content = str_replace( $pair[0], $pair[1], $content );
			++$done;
		}
	}

	if ( ! $done ) {
		return 'unchanged';
	}

	wp_update_post(
		array(
			'ID'           => $post->ID,
			'post_content' => wp_slash( $content ),
		)
	);

	return 'updated:' . $done;
}

/**
 * The Live Demo Footer Menu: links for the demo board, in four columns (Job
 * seekers, Recruiters, This demo, Legal), assigned to the Live Demo Footer
 * Menu location. Board pages are linked as pages, so the links follow their
 * slugs. Skipped if that location already has a menu or a menu with the name
 * exists; after that it is edited in Appearance → Menus.
 *
 * @return string
 */
function mjb_theme_site_build_demo_footer_menu() {
	$locations = get_nav_menu_locations();
	$name      = __( 'Live Demo Footer', 'modern-job-board-theme' );

	if ( ! empty( $locations['demo_footer'] ) && wp_get_nav_menu_object( $locations['demo_footer'] ) ) {
		return 'has-menu';
	}

	if ( wp_get_nav_menu_object( $name ) ) {
		return 'name-taken';
	}

	$menu_id = wp_create_nav_menu( $name );

	if ( is_wp_error( $menu_id ) ) {
		return 'error';
	}

	$position = 0;

	// A board page by its shortcode (or the URL the demo header uses).
	$board = static function ( $title, $shortcode, $option, $fallback ) {
		$id = class_exists( 'MJB_Page_Resolver' ) ? (int) MJB_Page_Resolver::resolve_page_id( $shortcode, $option ) : 0;

		return array(
			'title' => $title,
			'page'  => $id && 'publish' === get_post_status( $id ) ? $id : 0,
			'url'   => mjb_theme_get_plugin_page_url( $shortcode, $option, $fallback ),
		);
	};

	$companies = get_post_type_archive_link( 'company' );
	$blog_id   = (int) get_option( 'mjb_blog_page_id' );
	$legal     = array();

	foreach ( array( 'privacy-policy', 'terms-of-use', 'cookie-policy' ) as $slug ) {
		$page = get_page_by_path( $slug );

		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			$legal[] = array(
				'title' => get_the_title( $page ),
				'page'  => $page->ID,
				'url'   => get_permalink( $page ),
			);
		}
	}

	$columns = array(
		__( 'Job seekers', 'modern-job-board-theme' ) => array(
			$board( __( 'Search for jobs', 'modern-job-board-theme' ), 'mjb_jobs', 'mjb_jobs_page_id', '/jobs/' ),
			array(
				'title' => __( 'Companies', 'modern-job-board-theme' ),
				'page'  => 0,
				'url'   => $companies ? $companies : home_url( '/jobs/companies/' ),
			),
			$board( __( 'Create a free account', 'modern-job-board-theme' ), 'mjb_candidate_registration', 'mjb_candidate_registration_page_id', '/jobs/candidate-registration/' ),
			$board( __( 'Sign in', 'modern-job-board-theme' ), 'mjb_candidate_login', 'mjb_candidate_login_page_id', '/jobs/candidate-login/' ),
			$board( __( 'Your dashboard', 'modern-job-board-theme' ), 'mjb_candidate_dashboard', 'mjb_candidate_dashboard_page_id', '/jobs/candidate-dashboard/' ),
		),
		__( 'Recruiters', 'modern-job-board-theme' ) => array(
			$board( __( 'Post a job', 'modern-job-board-theme' ), 'mjb_job_form', 'mjb_job_form_page_id', '/jobs/post-a-job/' ),
			$board( __( 'Create a recruiter account', 'modern-job-board-theme' ), 'mjb_employer_registration', 'mjb_employer_registration_page_id', '/jobs/recruiter-registration/' ),
			$board( __( 'Sign in', 'modern-job-board-theme' ), 'mjb_employer_login', 'mjb_employer_login_page_id', '/jobs/recruiter-login/' ),
			$board( __( 'Recruiter dashboard', 'modern-job-board-theme' ), 'mjb_dashboard', 'mjb_employer_dashboard_page_id', '/jobs/recruiter-dashboard/' ),
		),
		__( 'This demo', 'modern-job-board-theme' ) => array(
			array(
				'title' => __( 'Blog', 'modern-job-board-theme' ),
				'page'  => $blog_id && 'publish' === get_post_status( $blog_id ) ? $blog_id : 0,
				'url'   => home_url( '/jobs/blog/' ),
			),
			array(
				'title' => __( 'About Modern Job Board', 'modern-job-board-theme' ),
				'page'  => 0,
				'url'   => home_url( '/' ),
			),
			array(
				'title' => __( 'Get Modern Job Board', 'modern-job-board-theme' ),
				'page'  => 0,
				'url'   => home_url( '/#pricing' ),
			),
		),
		__( 'Legal', 'modern-job-board-theme' ) => $legal,
	);

	foreach ( $columns as $heading => $links ) {
		if ( ! $links ) {
			continue;
		}

		$parent = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'    => $heading,
				'menu-item-url'      => '#',
				'menu-item-type'     => 'custom',
				'menu-item-status'   => 'publish',
				'menu-item-position' => ++$position,
			)
		);

		if ( is_wp_error( $parent ) ) {
			continue;
		}

		foreach ( $links as $link ) {
			$data = array(
				'menu-item-title'     => $link['title'],
				'menu-item-parent-id' => $parent,
				'menu-item-status'    => 'publish',
				'menu-item-position'  => ++$position,
			);

			if ( $link['page'] ) {
				$data['menu-item-type']      = 'post_type';
				$data['menu-item-object']    = 'page';
				$data['menu-item-object-id'] = $link['page'];
			} else {
				$data['menu-item-type'] = 'custom';
				$data['menu-item-url']  = $link['url'];
			}

			wp_update_nav_menu_item( $menu_id, 0, $data );
		}
	}

	$locations['demo_footer'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );

	return 'built:' . $menu_id;
}

/**
 * Footer, Company column: the About Us page takes the place of the old
 * "Author" link (martinorton.com). If there is no such link, About Us is added
 * after Contact. Nothing happens if the footer already links to the page.
 *
 * @return string
 */
function mjb_theme_site_footer_about() {
	$page      = get_page_by_path( 'about-us' );
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['footer'] ) ? (int) $locations['footer'] : 0;

	if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status ) {
		return 'no-page';
	}

	if ( ! $menu_id || ! wp_get_nav_menu_object( $menu_id ) ) {
		return 'no-menu';
	}

	$items   = (array) wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	$author  = null;
	$contact = null;

	foreach ( $items as $item ) {
		if ( 'post_type' === $item->type && (int) $item->object_id === (int) $page->ID ) {
			return 'already-linked';
		}

		if ( ! $author && false !== strpos( (string) $item->url, 'martinorton.com' ) ) {
			$author = $item;
		}

		if ( ! $contact && 'post_type' === $item->type && 'contact' === get_post_field( 'post_name', (int) $item->object_id ) ) {
			$contact = $item;
		}
	}

	$data = array(
		'menu-item-object-id' => $page->ID,
		'menu-item-object'    => 'page',
		'menu-item-type'      => 'post_type',
		'menu-item-title'     => __( 'About Us', 'modern-job-board-theme' ),
		'menu-item-status'    => 'publish',
	);

	if ( $author ) {
		// Same place in the menu; the external link becomes the page.
		$data['menu-item-parent-id'] = (int) $author->menu_item_parent;
		$data['menu-item-position']  = (int) $author->menu_order;
		$saved                       = wp_update_nav_menu_item( $menu_id, $author->ID, $data );

		return is_wp_error( $saved ) ? 'failed' : 'replaced-author';
	}

	if ( ! $contact ) {
		return 'no-company-column';
	}

	$data['menu-item-parent-id'] = (int) $contact->menu_item_parent;
	$data['menu-item-position']  = (int) $contact->menu_order + 1;
	$saved                       = wp_update_nav_menu_item( $menu_id, 0, $data );

	return is_wp_error( $saved ) ? 'failed' : 'added';
}

/**
 * Body classes for the contact and legal pages (narrower reading column).
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function mjb_theme_site_body_class( $classes ) {
	if ( is_page( array( 'privacy-policy', 'terms-of-use', 'cookie-policy', 'license-refund-policy' ) ) ) {
		$classes[] = 'mjb-page-legal';
	} elseif ( is_page( array( 'contact', 'get-started' ) ) ) {
		$classes[] = 'mjb-page-contact';
	} elseif ( is_page( array( 'unsubscribed', 'subscribed' ) ) ) {
		$classes[] = 'mjb-page-message';
	}

	return $classes;
}
add_filter( 'body_class', 'mjb_theme_site_body_class' );

/**
 * Tables with the class "mjb-stack-table": label each cell with its column
 * heading, so the rows can stack as cards on phones.
 *
 * @param string $html  Rendered block.
 * @param array  $block Parsed block.
 * @return string
 */
function mjb_theme_site_table_labels( $html, $block ) {
	if ( false === strpos( $html, 'mjb-stack-table' ) || ! preg_match( '/<thead\b.*?<\/thead>/is', $html, $head ) || ! preg_match_all( '/<th\b[^>]*>(.*?)<\/th>/is', $head[0], $cells ) ) {
		return $html;
	}

	$labels = array_map(
		static function ( $cell ) {
			return trim( html_entity_decode( wp_strip_all_tags( $cell ), ENT_QUOTES, 'UTF-8' ) );
		},
		$cells[1]
	);

	return preg_replace_callback(
		'/<tr\b[^>]*>.*?<\/tr>/is',
		static function ( $row ) use ( $labels ) {
			$i = 0;

			return preg_replace_callback(
				'/<td\b(?![^>]*\bdata-label=)/i',
				static function ( $cell ) use ( $labels, &$i ) {
					$label = isset( $labels[ $i ] ) ? $labels[ $i ] : '';
					++$i;

					return '' !== $label ? '<td data-label="' . esc_attr( $label ) . '"' : $cell[0];
				},
				$row[0]
			);
		},
		$html
	);
}
add_filter( 'render_block_core/table', 'mjb_theme_site_table_labels', 11, 2 );

/**
 * DM Sans is now served from the theme, so the Privacy Policy and Cookie
 * Policy no longer list Google Fonts. Removes just that list item from each
 * published page (if it is still there) and moves the "Last updated" date on.
 *
 * @return array
 */
function mjb_theme_site_legal_drop_google_fonts() {
	$done = array();

	foreach ( array( 'privacy-policy', 'cookie-policy' ) as $slug ) {
		$page = get_page_by_path( $slug );

		if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status ) {
			$done[ $slug ] = 'missing';
			continue;
		}

		$content = preg_replace(
			'#<!-- wp:list-item -->\s*<li><strong>Google Fonts\.?</strong>(?:(?!</li>).)*</li>\s*<!-- /wp:list-item -->\s*#s',
			'',
			$page->post_content,
			1,
			$count
		);

		if ( ! $count ) {
			$done[ $slug ] = 'not-found';
			continue;
		}

		$content = str_replace( 'Last updated: 19 November 2026', 'Last updated: 20 November 2026', $content );

		kses_remove_filters();
		$saved = wp_update_post(
			wp_slash(
				array(
					'ID'           => $page->ID,
					'post_content' => $content,
				)
			),
			true
		);
		kses_init();

		$done[ $slug ] = is_wp_error( $saved ) ? 'failed' : 'updated';
	}

	return $done;
}

/**
 * On job board pages the Modern Job Board plugin brings its own copy of
 * DM Sans (style handle mjb-dm-sans). Empty the theme's font stylesheet
 * there so the same font faces are not declared twice. The handle stays
 * registered, so styles that depend on it still load.
 */
function mjb_theme_share_plugin_font() {
	$styles = wp_styles();

	if ( wp_style_is( 'mjb-dm-sans', 'enqueued' ) && isset( $styles->registered['mjb-theme-fonts'] ) ) {
		$styles->registered['mjb-theme-fonts']->src = false;
	}
}
add_action( 'wp_enqueue_scripts', 'mjb_theme_share_plugin_font', 100 );

/**
 * Docs and feature page: Invite to Interview with a booking link (Modern Job
 * Board 0.9.0-beta.277), as in inc/kb/recruiter-accounts.html,
 * inc/kb/email-notifications.html and inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_interview_invites() {
	$out   = array();
	$out[] = 'accounts ' . mjb_theme_site_replace_in(
		get_page_by_path( 'recruiter-accounts', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<p>From an application, recruiters can open the candidate\'s [mjb_doc lower] and send one of the ready-made emails: <strong>Interview Invitation</strong>, <strong>Application Declined</strong> or <strong>Application Status</strong>, with a personal note. Your site\'s wording for these emails is edited under <strong>Modern Job Board → Emails</strong>. When <strong>Recruiter versions</strong> is on (<strong>Settings → Integrations → Email</strong>), recruiters can write their own versions.</p>',
				'<p>From an application, recruiters can open the candidate\'s [mjb_doc lower]. To invite them to an interview, select <strong>Invite to Interview</strong> under the application\'s stage. Add a message and, if you use one, a booking link from Calendly, Cal.com, Google Calendar or Microsoft Bookings. The candidate gets the <strong>Interview Invitation</strong> email with your message and a <strong>Choose an interview time</strong> button, and the application then shows when they were invited. Your booking link is remembered for next time. Moving an application to another stage sends <strong>Application Status</strong> for stages that notify candidates, and with Pro the AI assistant can also send <strong>Application Declined</strong>. Your site\'s wording for these emails is edited under <strong>Modern Job Board → Emails</strong>. When <strong>Recruiter versions</strong> is on (<strong>Settings → Integrations → Email</strong>), recruiters can write their own versions.</p>',
			),
		)
	);
	$out[] = 'emails ' . mjb_theme_site_replace_in(
		get_page_by_path( 'email-notifications', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<tr><td><code>{note}</code></td><td>The note the recruiter added</td></tr>',
				'<tr><td><code>{note}</code></td><td>The note the recruiter added</td></tr><tr><td><code>{booking_url}</code>, <code>{booking_button}</code></td><td>The recruiter\'s interview booking link, and a <strong>Choose an interview time</strong> button for it. In the Interview Invitation email by default; left out when the recruiter adds no link</td></tr>',
			),
			array(
				'<tr><td>Interview Invitation</td><td>Candidate</td><td>A recruiter invites them to an interview</td></tr>',
				'<tr><td>Interview Invitation</td><td>Candidate</td><td>A recruiter selects Invite to Interview on their application</td></tr>',
			),
		)
	);

	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$feature  = $features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/employer-candidate-accounts' ) : null;
	$out[]    = 'feature ' . mjb_theme_site_replace_in(
		$feature,
		array(
			array(
				'and can get a star rating and private notes for the team.</li>',
				'and can get a star rating and private notes for the team. Invite a candidate to an interview with a link to book a time.</li>',
			),
			array(
				'<li class="mjb-i-chart-no-axes-column"><strong>Analytics per job</strong> Recruiters see views, applications and conversion for each listing.</li>
<!-- /wp:list-item -->',
				'<li class="mjb-i-chart-no-axes-column"><strong>Analytics per job</strong> Recruiters see views, applications and conversion for each listing.</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"mjb-i-calendar"} -->
<li class="mjb-i-calendar"><strong>Interview invitations</strong> Invite a candidate from their application, with a message and your booking link, so they choose a time themselves.</li>
<!-- /wp:list-item -->',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Docs and feature page: the hiring funnel and time in stage on the
 * recruiter Overview (Modern Job Board 0.9.0-beta.278), as in
 * inc/kb/recruiter-accounts.html and inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_hiring_report() {
	$out   = array();
	$out[] = 'accounts ' . mjb_theme_site_replace_in(
		get_page_by_path( 'recruiter-accounts', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<td>See their jobs, new applications and listing views at a glance</td>',
				'<td>See their jobs, new applications and listing views at a glance, with the hiring funnel and how long applications spend in each stage</td>',
			),
		)
	);

	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$feature  = $features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/employer-candidate-accounts' ) : null;
	$out[]    = 'feature ' . mjb_theme_site_replace_in(
		$feature,
		array(
			array(
				'<td>Company profile, active jobs, applications, job views, conversion and credits</td>',
				'<td>Company profile, active jobs, applications, job views, conversion, credits, the hiring funnel and time in each stage</td>',
			),
			array(
				'Recruiters see views, applications and conversion for each listing.</li>',
				'Recruiters see views, applications and conversion for each listing, how many applications reach each stage, how long they wait in each and the time to hire.</li>',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Docs and feature page: candidate availability, work types, relocation and
 * expected pay (Modern Job Board 0.9.0-beta.279), as in
 * inc/kb/candidate-accounts.html and inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_candidate_details() {
	$out   = array();
	$out[] = 'docs ' . mjb_theme_site_replace_in(
		get_page_by_path( 'candidate-accounts', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<tr><td>Profile</td><td>Edit their details and headline, and choose whether recruiters can find them in the talent pool</td></tr>',
				'<tr><td>Profile</td><td>Edit their details and headline, when they can start, the work types they want and their expected pay, and choose whether recruiters can find them in the talent pool</td></tr>',
			),
			array(
				'<!-- /wp:table -->

<!-- wp:heading {"anchor":"applying-for-a-job"} -->',
				'<!-- /wp:table -->

<!-- wp:paragraph -->
<p>Under <strong>Availability and pay</strong> on the Profile tab, candidates can add when they can start (available now, a notice period or a date), the work types they want (On-site, Hybrid, Remote), whether they are open to relocating, and their expected pay. Recruiters see these under the candidate\'s name on their applications and on their talent pool profile. Expected pay stays private unless the candidate turns on <strong>Show my expected pay to recruiters</strong>. All of it is included when you export a candidate\'s data and removed when you erase it.</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"anchor":"applying-for-a-job"} -->',
			),
		)
	);

	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$feature  = $features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/employer-candidate-accounts' ) : null;
	$out[]    = 'feature ' . mjb_theme_site_replace_in(
		$feature,
		array(
			array(
				'<td>Personal details and an optional photo</td>',
				'<td>Personal details, an optional photo, availability, work types and expected pay (private unless shared)</td>',
			),
			array(
				'so they choose a time themselves.</li>
<!-- /wp:list-item -->',
				'so they choose a time themselves.</li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"mjb-i-calendar-clock"} -->
<li class="mjb-i-calendar-clock"><strong>Availability and pay</strong> Candidates add when they can start, the work types they want and whether they would relocate. Expected pay stays private unless they choose to show it.</li>
<!-- /wp:list-item -->',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Feature page: pay searches compare salaries with salaries and rates with
 * rates (Modern Job Board 0.9.0-beta.280), as in inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_pay_kinds() {
	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$feature  = $features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/predictive-search-pretty-urls' ) : null;

	return 'feature ' . mjb_theme_site_replace_in(
		$feature,
		array(
			array(
				'comparing monthly and yearly pay correctly; jobs that show no pay are left out.',
				'comparing monthly and yearly salaries correctly. Hourly, day and weekly rates are only matched with rates, not salaries, and jobs that show no pay are left out.',
			),
		)
	);
}

/**
 * Docs and feature page: @mentions in private notes (Modern Job Board
 * 0.9.0-beta.281, Pro 0.1.0-alpha.52), as in inc/kb/*.html and
 * inc/feature-content.json.
 *
 * @return string
 */
function mjb_theme_site_note_mentions() {
	$out   = array();
	$out[] = 'notes ' . mjb_theme_site_replace_in(
		get_page_by_path( 'application-stages-and-ratings', OBJECT, 'mjb_kb' ),
		array(
			array(
				'on Business, teammates on the company account see and add them too.',
				'on Business, teammates on the company account see and add them too, and can @mention each other: type @ in the note box and choose a teammate, and they get a <strong>Mentioned in a note</strong> email.',
			),
		)
	);
	$out[] = 'teams ' . mjb_theme_site_replace_in(
		get_page_by_path( 'recruiter-teams', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<td>Every application to the company\'s jobs: stages, ratings, messages and [mjb_doc plural lower]</td>',
				'<td>Every application to the company\'s jobs: stages, ratings, private notes with @mentions, messages and [mjb_doc plural lower]</td>',
			),
			array(
				'with the <code>{inviter_name}</code> and <code>{team_name}</code> placeholders.</p>',
				'with the <code>{inviter_name}</code> and <code>{team_name}</code> placeholders, and so can the <strong>Mentioned in a note</strong> email. Teams fill the <code>mjb_note_mentionable_users</code> filter, and the <code>mjb_application_note_mentions</code> action runs when a note mentions someone.</p>',
			),
		)
	);
	$out[] = 'emails ' . mjb_theme_site_replace_in(
		get_page_by_path( 'email-notifications', OBJECT, 'mjb_kb' ),
		array(
			array(
				'<tr><td>Outreach Draft</td><td>-</td><td>A draft for recruiters to copy into their own email. It is never sent by the board.</td></tr></tbody>',
				'<tr><td>Outreach Draft</td><td>-</td><td>A draft for recruiters to copy into their own email. It is never sent by the board.</td></tr><tr><td>Mentioned in a note</td><td>A recruiter on a team (Business)</td><td>A teammate @mentions them in an application\'s private notes</td></tr></tbody>',
			),
		)
	);

	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$feature  = $features instanceof WP_Post ? get_page_by_path( get_page_uri( $features ) . '/employer-candidate-accounts' ) : null;
	$out[]    = 'feature ' . mjb_theme_site_replace_in(
		$feature,
		array(
			array(
				'and the Jobs tab shows who posted each job.',
				'and the Jobs tab shows who posted each job. In an application\'s private notes they can @mention each other, and the person mentioned gets an email.',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * The home page wording for this month's features (see below).
 *
 * @return array[]
 */
function mjb_theme_site_home_feature_pairs() {
	return array(
		// Hero.
		array(
			'predictive search, recruiter and candidate dashboards, job alerts, maps, and private',
			'predictive search with a pay filter, recruiter and candidate dashboards, interview invitations, job alerts, maps, and private',
		),
		// Feature cards.
		array(
			'schedule go-live, republish, and optional Pro custom fields.',
			'schedule go-live, republish, duplicate a job, an expiry reminder email, and optional Pro custom fields.',
		),
		array(
			'Typeahead AJAX search for title, company, and location, plus filter chips.',
			'Typeahead AJAX search for title, company, location, and pay, plus filter chips.',
		),
		array(
			'then manage profile, saved jobs, applications, and email preferences. Recruiters move applications through stages you can rename and add to, rate them with stars, keep a company profile, and can add screening questions to any job.',
			'then manage profile, availability and expected pay, saved jobs, applications with a progress timeline, and email preferences. Recruiters move applications through stages you can rename and add to, rate them with stars, keep private notes, invite candidates to interview with a booking link, see a hiring funnel and time in each stage, keep a company profile, and can add screening questions to any job.',
		),
		array(
			'shows the matching jobs and links the right pages.',
			'shows the matching jobs and links the right pages. A smiling pop-up greets visitors, by name when they are signed in.',
		),
		// Plans.
		array(
			'> Predictive search</li>',
			'> Predictive search with pay filter</li>',
		),
		array(
			'> Dashboards</li>',
			'> Dashboards, notes and interview invitations</li>',
		),
		array(
			'> Data analytics</li>',
			'> Data analytics and hiring funnel</li>',
		),
		array(
			'> Recruiter teams</li>',
			'> Recruiter teams with @mentions</li>',
		),
	);
}

/**
 * Home page: this month's features (Modern Job Board 0.9.0-beta.270 to
 * beta.281, Pro 0.1.0-alpha.46 to alpha.52) in the hero, the feature cards
 * and the plan lists. Only adds words; text that has since been edited in the
 * page is left alone.
 *
 * @return string
 */
function mjb_theme_site_home_new_features() {
	$front_id = (int) get_option( 'page_on_front' );

	return 'home ' . mjb_theme_site_replace_in( $front_id ? get_post( $front_id ) : null, mjb_theme_site_home_feature_pairs() );
}

/**
 * A home page feature card (the "Feature card" pattern, inc/blocks.php) with
 * its own icon.
 *
 * @param string $slug        Feature page slug.
 * @param string $title       Card title.
 * @param string $description Card text.
 * @param string $icon        Inner SVG markup (24×24, Lucide style).
 * @return string
 */
function mjb_theme_site_feature_card( $slug, $title, $description, $icon ) {
	return "<!-- wp:group {\"className\":\"feature-card reveal\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group feature-card reveal\"><!-- wp:html -->\n<div class=\"feature-icon\"><svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\">" . $icon . "</svg></div>\n<!-- /wp:html -->\n\n<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">" . esc_html( $title ) . "</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>" . esc_html( $description ) . "</p>\n<!-- /wp:paragraph -->\n\n" . mjb_theme_learn_more_block( $slug ) . "</div>\n<!-- /wp:group -->";
}

/**
 * Home page and Features page: the Hiring Pipeline and Pay Transparency
 * features (Modern Job Board 0.9.0-beta.270 to beta.281). Adds their cards to
 * the home page grid, after Employer & Candidate Accounts and Predictive
 * Search; their pages are then made from inc/feature-content.json, as for any
 * new card. Also names the new features in the Features page plan table.
 *
 * @return string
 */
function mjb_theme_site_new_feature_pages() {
	$out      = array();
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;

	if ( $front instanceof WP_Post ) {
		$content = str_replace( "\r\n", "\n", $front->post_content );
		$cards   = array(
			array(
				'after' => 'employer-candidate-accounts',
				'slug'  => 'hiring-pipeline',
				'title' => __( 'Hiring Pipeline', 'modern-job-board-theme' ),
				'text'  => __( 'Move applications through your own stages, rate them, filter by screening answers and keep private notes, with @mentions for teams. Invite candidates to interview with your booking link, show them their progress, and see a hiring funnel with the time in each stage.', 'modern-job-board-theme' ),
				'icon'  => '<path d="M6 5v11"/><path d="M12 5v6"/><path d="M18 5v14"/>',
			),
			array(
				'after' => 'predictive-search-pretty-urls',
				'slug'  => 'pay-transparency',
				'title' => __( 'Pay Transparency', 'modern-job-board-theme' ),
				'text'  => __( 'Pay on every job card, and an Any Pay filter that compares salaries with salaries and day rates with rates. Candidates add when they can start and the pay they expect, kept private unless they choose to share it.', 'modern-job-board-theme' ),
				'icon'  => '<rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/>',
			),
		);
		$added   = 0;

		foreach ( $cards as $card ) {
			if ( false !== strpos( $content, '/features/' . $card['slug'] . '/' ) ) {
				continue;
			}

			$link  = strpos( $content, '/features/' . $card['after'] . '/' );
			$close = false !== $link ? strpos( $content, '<!-- /wp:group -->', $link ) : false;

			if ( false === $close ) {
				continue;
			}

			$at      = $close + strlen( '<!-- /wp:group -->' );
			$content = substr( $content, 0, $at ) . "\n\n" . mjb_theme_site_feature_card( $card['slug'], $card['title'], $card['text'], $card['icon'] ) . substr( $content, $at );
			++$added;
		}

		if ( $added ) {
			mjb_theme_site_save_content( $front->ID, $content );
		}

		$out[] = 'home cards:' . $added;
	}

	$features = function_exists( 'mjb_theme_get_features_page' ) ? mjb_theme_get_features_page() : null;
	$out[]    = 'features ' . mjb_theme_site_replace_in(
		$features instanceof WP_Post ? $features : null,
		array(
			array(
				'custom application stages and star ratings, screening questions,',
				'custom application stages and star ratings, screening questions, private notes, interview invitations, a hiring funnel, a pay filter,',
			),
			array(
				'Everything in Pro, plus recruiter teams,',
				'Everything in Pro, plus recruiter teams (with @mentions in notes),',
			),
		)
	);

	return implode( ', ', $out );
}

/**
 * Home page repair (0.9.0-beta.154). The two steps above saved the home page
 * on a visitor's request with HTML filtering on, which stripped its inline SVG
 * icons, and the new cards went after the features grid instead of in it.
 * This takes the newest revision that still has the icons, adds this month's
 * wording, puts the Hiring Pipeline and Pay Transparency cards in the grid,
 * and saves it as built. Nothing changes when no such revision is found.
 *
 * @return string
 */
function mjb_theme_site_home_restore() {
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;
	$marker   = 'class="feature-icon"><svg';

	if ( ! $front instanceof WP_Post ) {
		return 'no-home';
	}

	if ( false !== strpos( $front->post_content, $marker ) ) {
		return 'intact';
	}

	$base = null;

	foreach ( wp_get_post_revisions( $front_id, array( 'orderby' => 'date ID', 'order' => 'DESC' ) ) as $revision ) {
		if ( false !== strpos( $revision->post_content, $marker ) ) {
			$base = $revision;
			break;
		}
	}

	if ( ! $base ) {
		return 'no-intact-revision';
	}

	$content = str_replace( "\r\n", "\n", $base->post_content );
	$done    = 0;

	foreach ( mjb_theme_site_home_feature_pairs() as $pair ) {
		if ( 1 === substr_count( $content, $pair[0] ) ) {
			$content = str_replace( $pair[0], $pair[1], $content );
			++$done;
		}
	}

	$cards = array(
		array(
			'after' => '#<h3[^>]*>\\s*Predictive Search (?:&amp;|&\\#038;|&) Pretty URLs\\s*</h3>#',
			'slug'  => 'pay-transparency',
			'title' => __( 'Pay Transparency', 'modern-job-board-theme' ),
			'text'  => __( 'Pay on every job card, and an Any Pay filter that compares salaries with salaries and day rates with rates. Candidates add when they can start and the pay they expect, kept private unless they choose to share it.', 'modern-job-board-theme' ),
			'icon'  => '<rect width="20" height="12" x="2" y="6" rx="2" /><circle cx="12" cy="12" r="2" /><path d="M6 12h.01M18 12h.01" />',
		),
		array(
			'after' => '#<h3[^>]*>\\s*Employer (?:&amp;|&\\#038;|&) Candidate Accounts\\s*</h3>#',
			'slug'  => 'hiring-pipeline',
			'title' => __( 'Hiring Pipeline', 'modern-job-board-theme' ),
			'text'  => __( 'Move applications through your own stages, rate them, filter by screening answers and keep private notes, with @mentions for teams. Invite candidates to interview with your booking link, show them their progress, and see a hiring funnel with the time in each stage.', 'modern-job-board-theme' ),
			'icon'  => '<path d="M6 5v11" /><path d="M12 5v6" /><path d="M18 5v14" />',
		),
	);
	$added = 0;

	foreach ( $cards as $card ) {
		if ( false !== strpos( $content, '/features/' . $card['slug'] . '/' ) ) {
			continue;
		}

		$heading = preg_match( $card['after'], $content, $found, PREG_OFFSET_CAPTURE ) ? $found[0][1] : false;
		$next    = false !== $heading ? strpos( $content, '<div class="feature-card', $heading ) : false;

		if ( false === $next ) {
			continue;
		}

		$html    = '<div class="feature-card reveal"><div class="feature-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . $card['icon'] . '</svg></div>'
			. "\n                        <h3>" . esc_html( $card['title'] ) . '</h3>'
			. "\n                        <p>" . esc_html( $card['text'] ) . '</p>'
			/* translators: %s: feature name */
			. '<a aria-label="' . esc_attr( sprintf( __( 'Learn more about %s', 'modern-job-board-theme' ), $card['title'] ) ) . '" class="btn btn-outline btn-sm feature-link" href="' . esc_url( home_url( '/features/' . $card['slug'] . '/' ) ) . '">' . esc_html__( 'Learn More', 'modern-job-board-theme' ) . "</a></div>\n";
		$content = substr( $content, 0, $next ) . $html . substr( $content, $next );
		++$added;
	}

	mjb_theme_site_save_content( $front_id, $content );

	return 'restored from revision ' . $base->ID . ' (' . $base->post_modified_gmt . ' UTC), wording:' . $done . ', cards:' . $added;
}

/**
 * The home page feature cards as a one-line summary and three short points
 * (0.9.0-beta.156), keyed by card title.
 *
 * @return array[] title => [summary, points].
 */
function mjb_theme_site_card_copy() {
	return array(
		'Frontend Job Submission'                => array( __( 'Employers post and manage their own jobs from the frontend.', 'modern-job-board-theme' ), array( __( 'Featured listings and go-live dates', 'modern-job-board-theme' ), __( 'Auto-expiry, reminders and republish', 'modern-job-board-theme' ), __( 'Duplicate a job in one click', 'modern-job-board-theme' ) ) ),
		'Predictive Search & Pretty URLs'        => array( __( 'Typeahead search that gets candidates to the right job fast.', 'modern-job-board-theme' ), array( __( 'Title, company, location and pay', 'modern-job-board-theme' ), __( 'Filter chips and shareable /jobs/ links', 'modern-job-board-theme' ), __( 'Turn any search into an alert', 'modern-job-board-theme' ) ) ),
		'Pay Transparency'                       => array( __( 'Pay on every job, and a pay filter candidates actually use.', 'modern-job-board-theme' ), array( __( 'Any Pay filter with job counts', 'modern-job-board-theme' ), __( 'Salaries matched to salaries, rates to rates', 'modern-job-board-theme' ), __( 'Expected pay, private unless shared', 'modern-job-board-theme' ) ) ),
		'Employer & Candidate Accounts'          => array( __( 'Sign-up and dashboards for both sides of the board.', 'modern-job-board-theme' ), array( __( 'Candidates: CV, availability and expected pay', 'modern-job-board-theme' ), __( 'Recruiters: company profile and applications', 'modern-job-board-theme' ), __( 'Saved jobs, progress and email preferences', 'modern-job-board-theme' ) ) ),
		'Hiring Pipeline'                        => array( __( 'Take every applicant from New to Hired in one place.', 'modern-job-board-theme' ), array( __( 'Stages, star ratings and private notes', 'modern-job-board-theme' ), __( 'Interview invites with a booking link', 'modern-job-board-theme' ), __( 'Hiring funnel and time in each stage', 'modern-job-board-theme' ) ) ),
		'Private CVs'                            => array( __( '[mjb_doc plural] stay private on your server, never in the Media Library.', 'modern-job-board-theme' ), array( __( 'Downloads for signed-in users only', 'modern-job-board-theme' ), __( 'Search inside every [mjb_doc]', 'modern-job-board-theme' ), __( 'Privacy export, erasure and surname hiding', 'modern-job-board-theme' ) ) ),
		'WooCommerce Monetization (Pro)'         => array( __( 'Charge for listings and keep all of the revenue.', 'modern-job-board-theme' ), array( __( 'Pay-per-post and credit packages', 'modern-job-board-theme' ), __( 'Paid CV unlocks and featured jobs', 'modern-job-board-theme' ), __( 'Any WooCommerce payment gateway', 'modern-job-board-theme' ) ) ),
		'Gutenberg Blocks'                       => array( __( 'Build every board page in the block editor.', 'modern-job-board-theme' ), array( __( 'Blocks for jobs, forms and dashboards', 'modern-job-board-theme' ), __( 'Login and registration blocks', 'modern-job-board-theme' ), __( 'Shortcodes for maps, alerts and more', 'modern-job-board-theme' ) ) ),
		'SEO Ready'                              => array( __( 'Get your jobs seen in Google for Jobs.', 'modern-job-board-theme' ), array( __( 'Automatic JobPosting markup', 'modern-job-board-theme' ), __( 'Google for Jobs field mapper', 'modern-job-board-theme' ), __( 'Related jobs on every listing', 'modern-job-board-theme' ) ) ),
		'Custom Fields & Imports (Pro)'          => array( __( 'Shape your listings and move job data in and out.', 'modern-job-board-theme' ), array( __( 'Custom job and application fields', 'modern-job-board-theme' ), __( 'CSV and XML import and export', 'modern-job-board-theme' ), __( 'Scheduled feed imports and full backups', 'modern-job-board-theme' ) ) ),
		'REST API, Feeds & Webhooks (Business)'  => array( __( 'Connect your board to the systems around it.', 'modern-job-board-theme' ), array( __( 'Public and authenticated REST API', 'modern-job-board-theme' ), __( 'XML job feeds for syndication', 'modern-job-board-theme' ), __( 'Signed webhooks with a retry queue', 'modern-job-board-theme' ) ) ),
		'Job Alerts, Saved Jobs & Talent'        => array( __( 'Bring candidates back, and help recruiters find them.', 'modern-job-board-theme' ), array( __( 'Daily or weekly job alerts', 'modern-job-board-theme' ), __( 'Saved jobs for candidates', 'modern-job-board-theme' ), __( 'A talent pool of public profiles', 'modern-job-board-theme' ) ) ),
		'Jobs Map & Promotions'                  => array( __( 'Put jobs on the map and sponsors in the spotlight.', 'modern-job-board-theme' ), array( __( 'A map with every open job', 'modern-job-board-theme' ), __( 'Featured companies and ad banners', 'modern-job-board-theme' ), __( 'WhatsApp apply and social sharing', 'modern-job-board-theme' ) ) ),
		'Admin Dashboard & Jobs Console'         => array( __( 'Run the whole board from a modern wp-admin.', 'modern-job-board-theme' ), array( __( 'Board health and open items', 'modern-job-board-theme' ), __( 'Search, filter and bulk-edit jobs', 'modern-job-board-theme' ), __( 'CSV export and all-time views', 'modern-job-board-theme' ) ) ),
		'Company Pages & Careers Mode'           => array( __( 'A page for every employer, or a careers site for one.', 'modern-job-board-theme' ), array( __( 'Company directory and profiles', 'modern-job-board-theme' ), __( 'Company previews on job cards', 'modern-job-board-theme' ), __( 'Single-company careers mode', 'modern-job-board-theme' ) ) ),
		'AI Assistant for Recruiters (Business)' => array( __( 'Recruiters manage hiring by chatting with their AI.', 'modern-job-board-theme' ), array( __( 'Works with ChatGPT, Claude or Gemini', 'modern-job-board-theme' ), __( 'Only their own jobs and applications', 'modern-job-board-theme' ), __( 'Connects through MCP, the open standard', 'modern-job-board-theme' ) ) ),
		'AI Tools (Pro)'                         => array( __( 'Know which CVs to read first.', 'modern-job-board-theme' ), array( __( 'AI summary and match score per CV', 'modern-job-board-theme' ), __( 'Best match first sorting', 'modern-job-board-theme' ), __( 'A job description writer', 'modern-job-board-theme' ) ) ),
		'Job Buddy (Pro)'                        => array( __( 'An AI assistant that answers your visitors\' questions.', 'modern-job-board-theme' ), array( __( 'Shows matching jobs and the right pages', 'modern-job-board-theme' ), __( 'A friendly greeting, by name', 'modern-job-board-theme' ), __( 'Your own AI key, free models too', 'modern-job-board-theme' ) ) ),
	);
}

/**
 * Home page: each feature card's description becomes a summary sentence and
 * three points (mjb_theme_site_card_copy()). Cards are found by their
 * heading; a card that already has points, or one not listed, is left alone.
 *
 * @return string
 */
function mjb_theme_site_card_points() {
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;

	if ( ! $front instanceof WP_Post ) {
		return 'no-home';
	}

	$content = str_replace( "\r\n", "\n", $front->post_content );
	$done    = 0;

	foreach ( mjb_theme_site_card_copy() as $title => $copy ) {
		// "&" may be stored as an entity, and "CVs" as the [mjb_doc plural] label.
		$quoted  = str_replace( array( '&', 'CVs' ), array( '(?:&amp;|&\#038;|&)', '(?:CVs|\[mjb_doc[^\]]*\])' ), preg_quote( $title, '#' ) );
		$pattern = '#<h3\b[^>]*>\s*' . $quoted . '\s*</h3>#';

		if ( ! preg_match( $pattern, $content, $heading, PREG_OFFSET_CAPTURE ) ) {
			continue;
		}

		$from = $heading[0][1] + strlen( $heading[0][0] );
		$next = strpos( $content, '<div class="feature-card', $from );
		$card = false === $next ? substr( $content, $from ) : substr( $content, $from, $next - $from );

		if ( false !== strpos( $card, 'feature-points' ) || ! preg_match( '#<p\b[^>]*>.*?</p>#s', $card, $paragraph, PREG_OFFSET_CAPTURE ) ) {
			continue;
		}

		$html = '<p class="feature-summary">' . esc_html( $copy[0] ) . '</p><ul class="feature-points">';

		foreach ( $copy[1] as $point ) {
			$html .= '<li>' . esc_html( $point ) . '</li>';
		}

		$html   .= '</ul>';
		$at      = $from + $paragraph[0][1];
		$content = substr( $content, 0, $at ) . $html . substr( $content, $at + strlen( $paragraph[0][0] ) );
		++$done;
	}

	if ( $done ) {
		mjb_theme_site_save_content( $front_id, $content );
	}

	return 'home cards:' . $done;
}

/**
 * Home page: the new section order, hero, product tour, steps and closing
 * call to action (inc/home.php), and its description for search engines. The
 * version before stays in the page's revisions.
 *
 * @return string
 */
function mjb_theme_site_home_v2() {
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;

	if ( ! $front instanceof WP_Post ) {
		return 'no-home';
	}

	if ( false !== strpos( $front->post_content, 'data-mjb-tour' ) ) {
		return 'home:has-tour';
	}

	$content = mjb_theme_home_v2_content( str_replace( "\r\n", "\n", trim( $front->post_content ) ) );

	if ( is_wp_error( $content ) ) {
		return 'home:unchanged (' . $content->get_error_message() . ')';
	}

	$fields = array();

	if ( '' === trim( (string) $front->post_excerpt ) ) {
		$fields['post_excerpt'] = __( 'Run a professional job board on your own WordPress site. The free plugin has unlimited jobs, predictive search, dashboards, job alerts and private CVs.', 'modern-job-board-theme' );
	}

	mjb_theme_site_save_content( $front_id, $content, $fields );

	return 'home:updated';
}

/**
 * Home page: put the icons back where 0.9.0-beta.169 saved the page a second
 * time and WordPress's HTML filter removed them. The revision saved just
 * before has the full page.
 *
 * @return string
 */
function mjb_theme_site_home_v2_icons() {
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;

	if ( ! $front instanceof WP_Post || false === strpos( $front->post_content, 'data-mjb-tour' ) || false !== strpos( $front->post_content, '<svg' ) ) {
		return 'intact';
	}

	foreach ( wp_get_post_revisions( $front_id, array( 'orderby' => 'date ID', 'order' => 'DESC' ) ) as $revision ) {
		if ( false !== strpos( $revision->post_content, 'data-mjb-tour' ) && false !== strpos( $revision->post_content, '<svg' ) ) {
			mjb_theme_site_save_content( $front_id, $revision->post_content );

			return 'restored';
		}
	}

	return 'no-revision';
}

/**
 * "Get Started Free" buttons saved in pages and synced patterns, and in the main menu, go to
 * mjb_theme_get_started_url() instead of the pricing section.
 *
 * @return string
 */
function mjb_theme_site_get_started_links() {
	$url   = mjb_theme_get_started_url();
	$pages = 0;
	$items = 0;

	foreach ( get_posts(
		array(
			'post_type'   => array( 'page', 'wp_block' ),
			'post_status' => array( 'publish', 'draft', 'private' ),
			'numberposts' => -1,
			's'           => 'Get Started Free',
		)
	) as $page ) {
		$content = preg_replace( '~(<a\b[^>]*\bhref=")[^"]*(?:#pricing|/docs/installation/)("[^>]*>\s*(?:<svg\b(?:(?!</svg>).)*</svg>)?\s*Get Started Free\b)~s', '${1}' . esc_url( $url ) . '${2}', $page->post_content, -1, $count );

		// A stray copy of the Private CVs page is left as it is.
		if ( $count && is_string( $content ) && 'private-cvs' !== $page->post_name ) {
			mjb_theme_site_save_content( $page->ID, $content );
			++$pages;
		}
	}

	$locations = get_nav_menu_locations();

	foreach ( ! empty( $locations['primary'] ) ? (array) wp_get_nav_menu_items( $locations['primary'] ) : array() as $item ) {
		if ( 'custom' === $item->type && 'Get Started Free' === $item->title && preg_match( '~(?:#pricing|/docs/installation/)$~', (string) $item->url ) ) {
			update_post_meta( $item->ID, '_menu_item_url', esc_url_raw( $url ) );
			++$items;
		}
	}

	return 'pages:' . $pages . ' menu:' . $items;
}

/**
 * Footer, Features column: Pay Transparency and Hiring Pipeline, after
 * Private CVs.
 *
 * @return string
 */
function mjb_theme_site_footer_new_features() {
	$locations = get_nav_menu_locations();
	$menu_id   = isset( $locations['footer'] ) ? (int) $locations['footer'] : 0;
	$items     = $menu_id ? (array) wp_get_nav_menu_items( $menu_id ) : array();
	$after     = null;
	$urls      = array();

	foreach ( $items as $item ) {
		$urls[] = untrailingslashit( (string) $item->url );

		if ( false !== strpos( (string) $item->url, '/features/private-resumes-cvs' ) ) {
			$after = $item;
		}
	}

	if ( ! $after ) {
		return 'no-column';
	}

	$new = array();

	foreach ( array( 'pay-transparency', 'hiring-pipeline' ) as $slug ) {
		$page = get_page_by_path( 'features/' . $slug );

		if ( $page instanceof WP_Post && 'publish' === $page->post_status && ! in_array( untrailingslashit( (string) get_permalink( $page ) ), $urls, true ) ) {
			$new[] = $page;
		}
	}

	if ( ! $new ) {
		return 'none';
	}

	$position = (int) $after->menu_order;

	// Make room: the items after it move down.
	foreach ( $items as $item ) {
		if ( (int) $item->menu_order > $position ) {
			wp_update_post(
				array(
					'ID'         => $item->ID,
					'menu_order' => (int) $item->menu_order + count( $new ),
				)
			);
		}
	}

	foreach ( $new as $page ) {
		mjb_theme_add_menu_item(
			$menu_id,
			array(
				'title' => $page->post_title,
				'url'   => get_permalink( $page ),
			),
			++$position,
			(int) $after->menu_item_parent
		);
	}

	return 'added:' . count( $new );
}

/**
 * Home page: the product film in the hero, fresh tour screenshots, and links
 * to the Get Started and Contact pages.
 *
 * @return string
 */
function mjb_theme_site_home_film() {
	$front_id = (int) get_option( 'page_on_front' );
	$front    = $front_id ? get_post( $front_id ) : null;

	if ( ! $front instanceof WP_Post ) {
		return 'no-home';
	}

	$content = str_replace( "\r\n", "\n", $front->post_content );
	$shots   = wp_parse_url( get_template_directory_uri(), PHP_URL_PATH ) . '/images/';
	$out     = array();
	$pairs   = array(
		'film'    => array( '~<div class="hero-visual mjb-hero-shot">.*?(?=\n</div>\n<!-- /wp:html -->)~s', mjb_theme_home_film() ),
		'enquire' => array( '~href="mailto:[^"]*"(?=[^>]*>\s*Enquire)~', 'href="/contact/?about=complete-site-build"' ),
		'start'   => array( '~href="[^"]*/docs/installation/"(?=[^>]*>\s*(?:<svg\b(?:(?!</svg>).)*</svg>)?\s*Get Started Free)~s', 'href="/get-started/"' ),
	);

	foreach ( array(
		'desktop/alerts'          => 'hero/tour-seekers',
		'desktop/applications'    => 'hero/tour-recruiters',
		'desktop/admin-dashboard' => 'hero/tour-owners',
	) as $old => $new ) {
		$pairs[ $new ] = array( '~' . preg_quote( $shots . 'features/' . $old . '.webp', '~' ) . '~', $shots . $new . '.webp' );
	}

	foreach ( $pairs as $name => $pair ) {
		$updated = preg_replace_callback(
			$pair[0],
			static function () use ( $pair ) {
				return $pair[1];
			},
			$content,
			-1,
			$count
		);

		if ( is_string( $updated ) ) {
			$content = $updated;
		}

		$out[] = $name . ':' . $count;
	}

	mjb_theme_site_save_content( $front_id, $content );

	return implode( ' ', $out );
}

/**
 * Installation article and Privacy Policy: the free plugin by email.
 *
 * @return string
 */
function mjb_theme_site_get_started_docs() {
	$step = '<li>In wp-admin, go to <strong>Plugins → Add New → Upload Plugin</strong>';
	$row  = '<td>12 months, then deleted automatically</td></tr>';

	return 'docs ' . mjb_theme_site_replace_in(
		get_page_by_path( 'installation', OBJECT, 'mjb_kb' ),
		array(
			array( $step, "<li>Get the free plugin from the <a href=\"{{home}}/get-started/\">Get Started</a> page: we email you a link to the zip file.</li>\n<!-- /wp:list-item --><!-- wp:list-item -->\n" . $step ),
		)
	) . ', privacy ' . mjb_theme_site_replace_in(
		get_page_by_path( 'privacy-policy' ),
		array(
			array( $row, $row . '<tr><td>Free plugin by email: email address, when it was requested and downloaded, and whether you asked for product updates</td><td>To send you the download link, and product updates if you ticked the box</td><td>Your consent, and our legitimate interest in delivering what you asked for</td><td>12 months, then deleted automatically. If you asked for product updates, until you unsubscribe</td></tr>' ),
		)
	);
}

/**
 * Installing: activation creates the board's pages, so no page tells people to
 * create them.
 *
 * @return string
 */
function mjb_theme_site_pages_ready() {
	return 'home ' . mjb_theme_site_replace_in(
		get_post( (int) get_option( 'page_on_front' ) ),
		array(
			array( 'Upload it under Plugins → Add New, then activate it.', 'Upload the zip under Plugins → Add Plugin, then activate it.' ),
			array( '2. Create Your Pages', '2. Get Your Pages' ),
			array( 'One click adds the jobs page, job form, dashboards and sign-up.', 'They are ready when you activate: jobs page, job form, dashboards and sign-up.' ),
		)
	) . ', start ' . mjb_theme_site_replace_in(
		get_page_by_path( 'get-started' ),
		array(
			array( '<li>In WordPress, go to <strong>Plugins → Add New → Upload Plugin</strong>, choose the file and activate it.</li>', '<li>In WordPress, go to <strong>Plugins → Add Plugin → Upload Plugin</strong>, choose the file and activate it. Your job board pages are created for you.</li>' ),
			array( '<li>Open <strong>Modern Job Board → Shortcodes Setup</strong> and select <strong>Create Missing Pages</strong>.</li>', '<li>Open <strong>Modern Job Board → Shortcodes Setup</strong> to see them, and post your first job.</li>' ),
		)
	) . ', install ' . mjb_theme_site_replace_in(
		get_page_by_path( 'installation', OBJECT, 'mjb_kb' ),
		array(
			array( 'go to <strong>Plugins → Add New → Upload Plugin</strong> and upload', 'go to <strong>Plugins → Add Plugin → Upload Plugin</strong> and upload' ),
			array( '<li>Open <strong>Modern Job Board → Shortcodes Setup</strong> and select <strong>Create Missing Pages</strong>. This adds the jobs page, the job form, both dashboards, and the login and registration pages, each with the right block already on it.</li>', '<li>Your pages are ready: activation also creates the jobs page, the job form, both dashboards, and the login and registration pages, each with the right block already on it. See them under <strong>Modern Job Board → Shortcodes Setup</strong>. If one is ever missing, <strong>Create Missing Pages</strong> on that screen adds it again.</li>' ),
		)
	) . ', pages ' . mjb_theme_site_replace_in(
		get_page_by_path( 'board-pages', OBJECT, 'mjb_kb' ),
		array(
			array( '<p>The Shortcodes Setup screen creates these pages for you.', '<p>The plugin creates these pages when you activate it.' ),
		)
	);
}

/**
 * The installation tutorial video, in its docs article and on the Get Started
 * page (below the form).
 *
 * @return string
 */
function mjb_theme_site_install_video() {
	$heading = '<h2 id="install-the-plugin" class="wp-block-heading">Install the plugin</h2>
<!-- /wp:heading -->
';
	$end     = '<!-- /wp:columns -->';
	$start   = get_page_by_path( 'get-started' );

	if ( $start instanceof WP_Post && false !== strpos( $start->post_content, 'install-the-plugin.mp4' ) ) {
		$start = null; // A new site's page has it already.
	}

	return 'install ' . mjb_theme_site_replace_in(
		get_page_by_path( 'installation', OBJECT, 'mjb_kb' ),
		array(
			array( $heading, $heading . "\n" . '<!-- wp:video {"className":"mjb-video"} -->
<figure class="wp-block-video mjb-video"><video controls poster="{{home}}/wp-content/themes/modern-job-board-theme/videos/install-the-plugin.webp" preload="none" src="{{home}}/wp-content/themes/modern-job-board-theme/videos/install-the-plugin.mp4" playsinline></video><figcaption class="wp-element-caption">Watch: install the plugin and see your job board (1 minute, with sound and captions).</figcaption></figure>
<!-- /wp:video -->
' ),
		)
	) . ', start ' . mjb_theme_site_replace_in(
		$start,
		array(
			array( $end, $end . "\n" . '<!-- wp:heading {"anchor":"see-how-it-works"} -->
<h2 id="see-how-it-works" class="wp-block-heading">See how it works</h2>
<!-- /wp:heading -->
<!-- wp:video {"className":"mjb-video"} -->
<figure class="wp-block-video mjb-video"><video controls poster="{{home}}/wp-content/themes/modern-job-board-theme/videos/install-the-plugin.webp" preload="none" src="{{home}}/wp-content/themes/modern-job-board-theme/videos/install-the-plugin.mp4" playsinline></video><figcaption class="wp-element-caption">From sign-up to a working job board in about a minute (with sound and captions).</figcaption></figure>
<!-- /wp:video -->
' ),
		)
	);
}

/**
 * The company's details on the legal pages, where they still had blanks to
 * fill in, without a telephone number. The privacy policy already has them.
 *
 * @return string
 */
function mjb_theme_site_legal_details() {
	$home    = untrailingslashit( home_url() );
	$results = array();

	foreach ( array( 'terms-of-use', 'license-refund-policy' ) as $slug ) {
		$page = get_page_by_path( $slug );
		$ours = file_get_contents( __DIR__ . '/pages/' . $slug . '.html' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file of this theme.
		$find = '~<p><strong>4Mation Digital \(Pty\) Ltd</strong>, registration number .*?</p>~s';

		if ( ! $page instanceof WP_Post || ! $ours || ! preg_match( $find, $ours, $details ) ) {
			$results[] = $slug . ' no-page';
			continue;
		}

		$details = str_replace( '{{home}}', $home, $details[0] );
		$content = preg_replace_callback(
			$find,
			static function () use ( $details ) {
				return $details;
			},
			$page->post_content,
			1
		);

		if ( ! $content || $content === $page->post_content ) {
			$results[] = $slug . ' unchanged';
			continue;
		}

		mjb_theme_site_save_content( $page->ID, preg_replace( '/Last updated: \d{1,2} [A-Z][a-z]+ \d{4}/', 'Last updated: 26 December 2026', $content, 1 ) );
		$results[] = $slug . ' updated';
	}

	return implode( ', ', $results );
}
