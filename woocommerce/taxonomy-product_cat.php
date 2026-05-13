<?php
declare(strict_types=1);
/**
 * Override de vista de categoría de producto.
 * Si la categoría tiene exactamente 1 producto, redirige a él (via PHP fallback).
 * Si tiene varios, muestra el archive limpio sin la barra de búsqueda.
 */

if (! defined('ABSPATH')) {
    exit;
}

// El redirect principal se hace en setup.php via template_redirect hook.
// Este template es el fallback visual en caso de que llegue igual.

get_header();

$current_term = get_queried_object();
$cat_title    = $current_term instanceof WP_Term ? $current_term->name : 'Productos';
$cat_desc     = $current_term instanceof WP_Term ? $current_term->description : '';
$cat_desc     = is_string($cat_desc) ? wp_strip_all_tags($cat_desc) : '';

rotec_render_page_hero($cat_title, $cat_desc, 'page-hero--commerce');
?>

<section class="section section--commerce">
    <div class="container commerce-shell">
        <?php if (woocommerce_product_loop()) : ?>

            <div class="woocommerce-controls">
                <?php woocommerce_result_count(); ?>
                <?php woocommerce_catalog_ordering(); ?>
            </div>

            <?php woocommerce_product_loop_start(); ?>

            <?php while (have_posts()) : ?>
                <?php the_post(); ?>
                <?php wc_get_template_part('content', 'product'); ?>
            <?php endwhile; ?>

            <?php woocommerce_product_loop_end(); ?>

            <?php do_action('woocommerce_after_shop_loop'); ?>

        <?php else : ?>
            <?php do_action('woocommerce_no_products_found'); ?>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
