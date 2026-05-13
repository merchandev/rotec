<?php
declare(strict_types=1);
/**
 * Override del template de archivo de productos WooCommerce.
 * Elimina la barra de búsqueda y los filtros de la tienda.
 */

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$shop_page_title = woocommerce_page_title(false);
$shop_page_intro  = is_shop()
    ? get_the_excerpt(get_option('woocommerce_shop_page_id'))
    : (is_product_category() ? term_description() : '');

rotec_render_page_hero(
    is_string($shop_page_title) ? $shop_page_title : 'Tienda',
    is_string($shop_page_intro) ? wp_strip_all_tags($shop_page_intro) : '',
    'page-hero--commerce'
);
?>

<section class="section section--commerce">
    <div class="container commerce-shell">
        <?php if (woocommerce_product_loop()) : ?>

            <?php
            /**
             * Hook: woocommerce_before_shop_loop.
             * — woocommerce_output_all_notices          10
             * — woocommerce_result_count               20
             * — woocommerce_catalog_ordering           30
             */
            // Quitar la búsqueda y filtros nativos antes del loop
            remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
            remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
            ?>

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

            <?php
            /**
             * Hook: woocommerce_after_shop_loop.
             * — woocommerce_pagination   10
             */
            do_action('woocommerce_after_shop_loop');
            ?>

        <?php else : ?>
            <?php do_action('woocommerce_no_products_found'); ?>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
