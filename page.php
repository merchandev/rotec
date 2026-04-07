<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $intro     = rotec_get_page_intro(get_post());
    $image_url = has_post_thumbnail() ? wp_get_attachment_image_url((int) get_post_thumbnail_id(), 'full') : '';
    rotec_render_page_hero(get_the_title(), $intro, '', (string) $image_url);
    ?>

    <section class="section">
        <div class="container prose-card" data-reveal>
            <?php the_content(); ?>
        </div>
    </section>
<?php endwhile; ?>

<?php get_footer(); ?>
