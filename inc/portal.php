<?php
/**
 * Customer Portal block (mjb/customer-portal): Freemius's Customer Portal,
 * where buyers manage their licences, subscriptions, invoices and downloads,
 * embedded in a page on this site (the Account page).
 *
 * Embedded, the portal is always opened with the store's public key, so it
 * always loads the MJB stylesheet set in Freemius (css/freemius-portal.css).
 * Freemius also sends buyers to this page in its emails once the page's URL
 * is set as the Customer Portal URL in Store › Settings › Customer Portal.
 *
 * Works like Freemius's own embed plugin (github.com/Freemius/freemius-users-dashboard):
 * its script puts the portal in an iframe after the #fs_dashboard_anchor
 * element. The portal only loads on domains allowed in Freemius
 * (the Customer Portal URL's domain and the Additional Whitelisted Domains).
 *
 * @package ModernJobBoardTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Freemius store ID and the store's public key (public: it is in every
 * portal and checkout URL; the secret key is never used here).
 */
define( 'MJB_THEME_FREEMIUS_STORE', '23464' );
define( 'MJB_THEME_FREEMIUS_STORE_KEY', 'pk_364a999d8ee2e5f2fb31b98d2322e' );

/**
 * Register the block and Freemius's portal script.
 */
function mjb_theme_portal_register() {
	if ( function_exists( 'mjb_theme_site_register_handles' ) ) {
		mjb_theme_site_register_handles();
	}

	register_block_type(
		'mjb/customer-portal',
		array(
			'api_version'           => 3,
			'title'                 => __( 'Customer Portal', 'modern-job-board-theme' ),
			'description'           => __( 'Where buyers sign in to manage their licences, subscriptions, invoices and downloads (Freemius). It shows on the live page only.', 'modern-job-board-theme' ),
			'category'              => 'mjb',
			'icon'                  => 'id-alt',
			'keywords'              => array( 'account', 'licence', 'license', 'portal', 'freemius', 'invoices' ),
			'supports'              => array(
				'html'     => false,
				'align'    => false,
				'multiple' => false,
			),
			'editor_script_handles' => array( 'mjb-site-blocks-editor' ),
			'render_callback'       => 'mjb_theme_render_customer_portal',
		)
	);

	// Freemius's embed script needs jQuery. The hourly cache key is the one
	// Freemius's own plugin uses, so their updates reach the page within an hour.
	wp_register_script(
		'mjb-freemius-portal',
		'https://customers.freemius.com/js/v1/?ck=' . gmdate( 'Y-m-d-H' ),
		array( 'jquery' ),
		null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Cache key is in the URL.
		true
	);
}
add_action( 'init', 'mjb_theme_portal_register' );

/**
 * Settings passed to FS.Members.configure().
 *
 * @return array
 */
function mjb_theme_portal_settings() {
	return (array) apply_filters(
		'mjb_theme_portal_settings',
		array(
			'store_id'   => MJB_THEME_FREEMIUS_STORE,
			'public_key' => MJB_THEME_FREEMIUS_STORE_KEY,
			// The portal sits in the page; its height comes from css/site.css.
			'css'        => array(
				'position' => 'relative',
				'top'      => 'auto',
				'bottom'   => 'auto',
				'left'     => 'auto',
				'right'    => 'auto',
				'zIndex'   => '1',
			),
		)
	);
}

/**
 * Render the block.
 *
 * In the editor the portal can't run (Freemius refuses to load inside an
 * iframe, and the editor canvas is one), so it shows a placeholder.
 *
 * @return string
 */
function mjb_theme_render_customer_portal() {
	$is_editor = ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || is_admin();

	if ( $is_editor ) {
		return '<div class="mjb-portal mjb-portal--placeholder">'
			. '<p class="mjb-portal__title">' . esc_html__( 'Customer Portal', 'modern-job-board-theme' ) . '</p>'
			. '<p>' . esc_html__( 'Buyers sign in here to manage their licences, subscriptions, invoices and downloads. The portal shows on the live page only.', 'modern-job-board-theme' ) . '</p>'
			. '</div>';
	}

	wp_enqueue_script( 'mjb-freemius-portal' );
	wp_add_inline_script(
		'mjb-freemius-portal',
		'(function(){if(window.FS&&FS.Members&&document.getElementById("fs_dashboard_anchor")){FS.Members.configure(' . wp_json_encode( mjb_theme_portal_settings() ) . ').open();}})();'
	);

	return '<div class="mjb-portal">'
		. '<div id="fs_dashboard_anchor"></div>'
		. '<noscript><p>' . esc_html__( 'The Customer Portal needs JavaScript. You can also sign in at', 'modern-job-board-theme' )
		. ' <a href="' . esc_url( 'https://customers.freemius.com/store/' . MJB_THEME_FREEMIUS_STORE . '?public_key=' . MJB_THEME_FREEMIUS_STORE_KEY ) . '">customers.freemius.com</a>.</p></noscript>'
		. '</div>';
}

/**
 * Keep the Account page out of search results: it is a sign-in screen.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function mjb_theme_portal_robots( $robots ) {
	if ( is_singular() && has_block( 'mjb/customer-portal' ) ) {
		$robots['noindex'] = true;
	}

	return $robots;
}
add_filter( 'wp_robots', 'mjb_theme_portal_robots' );
