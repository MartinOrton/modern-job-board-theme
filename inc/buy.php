<?php
/**
 * Pricing buttons straight to checkout.
 *
 * /checkout/?plan=pro (or business) empties the cart, adds that plan's
 * product (found by SKU, so links work on every copy of the site) and
 * opens checkout. Without WooCommerce or the product, it falls back to
 * the pricing section.
 *
 * @package ModernJobBoardTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Plan slug => WooCommerce product SKU.
 *
 * @return array<string,string>
 */
function mjb_theme_plans()
{
    return array(
        'pro' => 'mjb-pro',
        'business' => 'mjb-business',
    );
}

/**
 * Checkout link for a plan.
 *
 * @param string $plan pro|business
 * @return string
 */
function mjb_theme_plan_url($plan)
{
    $base = function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/checkout/');

    return add_query_arg('plan', rawurlencode($plan), $base);
}

add_action('template_redirect', 'mjb_theme_buy_plan', 5);

/**
 * @return void
 */
function mjb_theme_buy_plan()
{
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a link, like WooCommerce's ?add-to-cart.
    if (!isset($_GET['plan'])) {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    $plan = sanitize_key(wp_unslash($_GET['plan']));
    $plans = mjb_theme_plans();
    $fallback = home_url('/#pricing');

    if (!isset($plans[$plan]) || !function_exists('WC') || !function_exists('wc_get_product_id_by_sku')) {
        wp_safe_redirect($fallback);
        exit;
    }

    $product_id = wc_get_product_id_by_sku($plans[$plan]);
    $product = $product_id ? wc_get_product($product_id) : null;
    if (!$product || !$product->is_purchasable()) {
        wp_safe_redirect($fallback);
        exit;
    }

    if (WC()->cart) {
        // One plan per order: switching plans replaces the one in the cart.
        WC()->cart->empty_cart();
        WC()->cart->add_to_cart($product_id);
    }

    wp_safe_redirect(wc_get_checkout_url());
    exit;
}
