<?php
/**
 * Pricing buttons straight to checkout.
 *
 * /checkout/?plan=pro (or business) opens Freemius's checkout for that plan
 * of the Modern Job Board Pro add-on. Freemius sells the licences: it takes
 * the payment and emails the licence key and the add-on's download link. An
 * unknown plan falls back to the pricing section.
 *
 * @package ModernJobBoardTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

/** Freemius product: Modern Job Board Pro. */
const MJB_THEME_FREEMIUS_PRODUCT = '47775';

/** Freemius's hosted checkout. */
const MJB_THEME_FREEMIUS_CHECKOUT = 'checkout.freemius.com';

/**
 * Plan slug => Freemius plan ID.
 *
 * @return array<string,string>
 */
function mjb_theme_plans()
{
    return (array) apply_filters('mjb_theme_plans', array(
        'pro' => '84172',
        'business' => '84173',
    ));
}

/**
 * The site's own checkout link for a plan (it redirects to Freemius).
 *
 * @param string $plan pro|business
 * @return string
 */
function mjb_theme_plan_url($plan)
{
    return add_query_arg('plan', rawurlencode($plan), home_url('/checkout/'));
}

/**
 * Freemius's checkout for a plan, billed yearly for one site.
 *
 * @param string $plan pro|business
 * @return string Empty for an unknown plan.
 */
function mjb_theme_freemius_checkout_url($plan)
{
    $plans = mjb_theme_plans();
    if (!isset($plans[$plan])) {
        return '';
    }

    return add_query_arg(
        array(
            'billing_cycle' => 'annual',
            'licenses' => '1',
        ),
        'https://' . MJB_THEME_FREEMIUS_CHECKOUT . '/plugin/' . rawurlencode(MJB_THEME_FREEMIUS_PRODUCT) . '/plan/' . rawurlencode($plans[$plan]) . '/'
    );
}

add_filter('allowed_redirect_hosts', 'mjb_theme_allow_freemius_redirect');

/**
 * Lets wp_safe_redirect() send buyers to Freemius's checkout.
 *
 * @param string[] $hosts
 * @return string[]
 */
function mjb_theme_allow_freemius_redirect($hosts)
{
    $hosts[] = MJB_THEME_FREEMIUS_CHECKOUT;

    return $hosts;
}

add_action('template_redirect', 'mjb_theme_buy_plan', 5);

/**
 * @return void
 */
function mjb_theme_buy_plan()
{
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a link to a checkout, nothing is changed here.
    if (!isset($_GET['plan'])) {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $plan = sanitize_key(wp_unslash($_GET['plan']));
    $url = mjb_theme_freemius_checkout_url($plan);

    wp_safe_redirect($url !== '' ? $url : home_url('/#pricing'));
    exit;
}
