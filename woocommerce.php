<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$title = function_exists('woocommerce_page_title') ? (string) woocommerce_page_title(false) : get_the_title();
$intro = 'Explora las soluciones Rotec para proteccion, color y acabado del concreto decorativo.';

if (is_product() && get_post() instanceof WP_Post) {
    $intro = rotec_get_page_intro(get_post());
}

if (is_product_taxonomy()) {
    $intro = wp_strip_all_tags((string) term_description());
}

rotec_render_page_hero($title, $intro, 'page-hero--commerce');
?>

<section class="section section--commerce">
    <div class="container commerce-shell">
        <?php woocommerce_content(); ?>
    </div>
</section>

<?php get_footer(); ?>
