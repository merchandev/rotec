<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$footer_locations = rotec_get_featured_locations(3);
$rotec_logo       = rotec_get_footer_logo_url();
?>
</main>

<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand-link brand-link--logo" href="<?php echo esc_url(home_url('/')); ?>">
                <img class="brand-logo brand-logo--footer" src="<?php echo esc_url($rotec_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
            </a>
            <p>Fabricacion, asesoria tecnica y cobertura comercial para proyectos de concreto decorativo.</p>
        </div>

        <div class="footer-nav">
            <h3>Enlaces rapidos</h3>
            <?php
            wp_nav_menu(
                [
                    'theme_location' => 'footer',
                    'menu_class'     => 'menu menu--footer',
                    'container'      => false,
                    'fallback_cb'    => 'wp_page_menu',
                ]
            );
            ?>
        </div>

        <div class="footer-contact">
            <h3>Locaciones destacadas</h3>
            <ul class="footer-location-list">
                <?php foreach ($footer_locations as $location) : ?>
                    <?php $data = rotec_get_location_data($location); ?>
                    <li>
                        <strong><?php echo esc_html($data['title']); ?></strong>
                        <span><?php echo esc_html($data['address']); ?></span>
                        <a href="tel:<?php echo esc_attr($data['phone_href']); ?>"><?php echo esc_html($data['phone']); ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>&copy; <?php echo esc_html((string) gmdate('Y')); ?> <?php bloginfo('name'); ?>. Todos los derechos reservados.</p>
        <a href="mailto:<?php echo esc_attr(rotec_get_primary_email()); ?>"><?php echo esc_html(rotec_get_primary_email()); ?></a>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
