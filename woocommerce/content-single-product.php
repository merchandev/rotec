<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

global $product;

/**
 * WooCommerce single product template override.
 *
 * This keeps the native hooks, but moves them into a layout fully controlled
 * by the theme so the product page is not dependent on WooCommerce floats.
 */

do_action('woocommerce_before_single_product');

if (post_password_required()) {
    echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class('rotec-product-layout', $product); ?>>
    <div class="rotec-product-layout__media">
        <?php do_action('woocommerce_before_single_product_summary'); ?>
    </div>

    <div class="rotec-product-layout__summary">
        <div class="summary entry-summary">
            <?php do_action('woocommerce_single_product_summary'); ?>
        </div>
    </div>

    <div class="rotec-product-layout__after">
        <?php do_action('woocommerce_after_single_product_summary'); ?>
    </div>
</div>

<?php do_action('woocommerce_after_single_product'); ?>
