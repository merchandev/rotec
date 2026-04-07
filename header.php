<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

$rotec_phone = rotec_get_primary_phone();
$rotec_email = rotec_get_primary_email();
$rotec_logo  = rotec_get_logo_url();
$shop_url    = class_exists('WooCommerce') ? rotec_get_catalog_shop_url() : '';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" data-site-header>
    <div class="site-topbar">
        <div class="container topbar-inner">
            <a href="mailto:<?php echo esc_attr($rotec_email); ?>"><?php echo esc_html($rotec_email); ?></a>
            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9\+]/', '', $rotec_phone)); ?>"><?php echo esc_html($rotec_phone); ?></a>
        </div>
    </div>

    <div class="site-header-main">
        <div class="container header-inner">
            <div class="site-branding">
                <a class="brand-link brand-link--logo" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <img class="brand-logo" src="<?php echo esc_url($rotec_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
                </a>
            </div>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" data-menu-toggle>
                <span></span>
                <span></span>
            </button>

            <nav id="site-navigation" class="site-navigation" data-menu-panel>
                <?php
                wp_nav_menu(
                    [
                        'theme_location' => 'primary',
                        'menu_class'     => 'menu menu--primary',
                        'container'      => false,
                        'fallback_cb'    => 'wp_page_menu',
                    ]
                );
                ?>

                <div class="nav-actions">
                    <a class="button button--ghost" href="<?php echo esc_url(rotec_get_page_url('nosotros')); ?>">Nosotros</a>
                    <a class="button button--primary" href="<?php echo esc_url(rotec_get_page_url('contacto')); ?>">Contacto</a>
                    <?php if ($shop_url !== '') : ?>
                        <a class="cart-link cart-link--catalog" href="<?php echo esc_url($shop_url); ?>">
                            <span>Catalogo</span>
                        </a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </div>
</header>

<main id="primary" class="site-main">
