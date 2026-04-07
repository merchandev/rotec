<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$post  = get_post();
$title = $post instanceof WP_Post ? get_the_title($post) : 'Producto';
$intro = rotec_get_page_intro($post instanceof WP_Post ? $post : null);

rotec_render_page_hero($title, $intro, 'page-hero--commerce');
?>

<section class="section section--commerce">
    <div class="container commerce-shell commerce-shell--single">
        <div class="woocommerce">
            <?php while (have_posts()) : ?>
                <?php the_post(); ?>
                <?php wc_get_template_part('content', 'single-product'); ?>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
