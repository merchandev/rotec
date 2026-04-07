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
        <article class="container prose-card" data-reveal>
            <?php if (has_post_thumbnail()) : ?>
                <div class="post-cover"><?php the_post_thumbnail('rotec-wide'); ?></div>
            <?php endif; ?>
            <?php the_content(); ?>
        </article>
    </section>
<?php endwhile; ?>

<?php get_footer(); ?>
