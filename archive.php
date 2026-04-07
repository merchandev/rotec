<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();

rotec_render_page_hero(get_the_archive_title(), wp_strip_all_tags((string) get_the_archive_description()));
?>

<section class="section">
    <div class="container post-grid">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article class="post-card" data-reveal>
                    <a href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <?php the_post_thumbnail('rotec-card'); ?>
                        <?php else : ?>
                            <div class="media-placeholder"></div>
                        <?php endif; ?>
                        <div class="post-card__body">
                            <h2><?php the_title(); ?></h2>
                            <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 20)); ?></p>
                        </div>
                    </a>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
