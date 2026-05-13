<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

if (! defined('ROTEC_THEME_VERSION')) {
    $theme = wp_get_theme();
    define('ROTEC_THEME_VERSION', $theme->get('Version') ?: '1.0.0');
}

if (! defined('ROTEC_PHONE')) {
    define('ROTEC_PHONE', '+52 477 780 8067');
}

if (! defined('ROTEC_WHATSAPP')) {
    define('ROTEC_WHATSAPP', '524791018471');
}

if (! defined('ROTEC_EMAIL')) {
    define('ROTEC_EMAIL', 'info@rotecsite.com');
}

$rotec_includes = [
    '/inc/helpers.php',
    '/inc/setup.php',
    '/inc/post-types.php',
    '/inc/meta-boxes.php',
    '/inc/form-handler.php',
    '/inc/starter-content.php',
    '/inc/woocommerce-catalog.php',
];

/**
 * Fix migrated image URLs stored in theme mods.
 */
add_filter('option_theme_mods_rotec-luxury', function ($mods) {
    if (! is_array($mods)) {
        return $mods;
    }

    $old_url = 'https://merchan.dev';
    $new_url = site_url();

    foreach ($mods as $key => $value) {
        if (is_string($value) && str_contains($value, $old_url)) {
            $mods[$key] = str_replace($old_url, $new_url, $value);
        }
    }

    return $mods;
});

foreach ($rotec_includes as $rotec_file) {
    require_once get_template_directory() . $rotec_file;
}
