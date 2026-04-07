<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function rotec_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo', ['height' => 80, 'width' => 220, 'flex-height' => true, 'flex-width' => true]);
    add_theme_support('woocommerce');
    add_theme_support('editor-styles');

    add_editor_style('assets/css/main.css');

    register_nav_menus(
        [
            'primary' => 'Menu principal',
            'footer'  => 'Menu footer',
        ]
    );

    add_image_size('rotec-card', 960, 720, true);
    add_image_size('rotec-portrait', 900, 1200, true);
    add_image_size('rotec-wide', 1280, 720, true);
}
add_action('after_setup_theme', 'rotec_theme_setup');

function rotec_enqueue_assets(): void
{
    $main_css_version = filemtime(get_template_directory() . '/assets/css/main.css');
    $main_css_version = false !== $main_css_version ? (string) $main_css_version : ROTEC_THEME_VERSION;

    wp_enqueue_style(
        'rotec-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style('rotec-style', get_stylesheet_uri(), [], ROTEC_THEME_VERSION);
    wp_enqueue_style(
        'rotec-leaflet',
        get_template_directory_uri() . '/assets/vendor/leaflet/leaflet.css',
        [],
        ROTEC_THEME_VERSION
    );
    wp_enqueue_style(
        'rotec-main',
        get_template_directory_uri() . '/assets/css/main.css',
        ['rotec-style', 'rotec-fonts', 'rotec-leaflet'],
        $main_css_version
    );

    wp_enqueue_script(
        'rotec-leaflet',
        get_template_directory_uri() . '/assets/vendor/leaflet/leaflet.js',
        [],
        ROTEC_THEME_VERSION,
        true
    );

    wp_enqueue_script(
        'rotec-theme',
        get_template_directory_uri() . '/assets/js/theme.js',
        ['rotec-leaflet'],
        ROTEC_THEME_VERSION,
        true
    );

    wp_localize_script(
        'rotec-theme',
        'rotecTheme',
        [
            'strings' => [
                'open'  => 'Abrir menu',
                'close' => 'Cerrar menu',
            ],
        ]
    );
}
add_action('wp_enqueue_scripts', 'rotec_enqueue_assets', 100);

function rotec_force_theme_asset_priority(): void
{
    if (is_admin()) {
        return;
    }

    $style_handles = [
        'wp-block-library',
        'wp-block-library-theme',
        'classic-theme-styles',
        'global-styles',
    ];

    foreach ($style_handles as $handle) {
        wp_dequeue_style($handle);
        wp_deregister_style($handle);
    }
}
add_action('wp_enqueue_scripts', 'rotec_force_theme_asset_priority', 999);

function rotec_body_classes(array $classes): array
{
    $classes[] = 'rotec-theme-active';
    $classes[] = 'rotec-ui-lock';

    if (is_front_page()) {
        $classes[] = 'is-front-page';
    }

    if (class_exists('WooCommerce') && (is_shop() || is_product_taxonomy() || is_product())) {
        $classes[] = 'is-woocommerce-view';
    }

    return $classes;
}
add_filter('body_class', 'rotec_body_classes');

add_filter('should_load_separate_core_block_assets', '__return_false');

function rotec_wc_styles(array $styles): array
{
    return [];
}
add_filter('woocommerce_enqueue_styles', 'rotec_wc_styles');

function rotec_wc_columns(): int
{
    return 3;
}
add_filter('loop_shop_columns', 'rotec_wc_columns');

function rotec_wc_related_products(array $args): array
{
    $args['posts_per_page'] = 3;
    $args['columns']        = 3;

    return $args;
}
add_filter('woocommerce_output_related_products_args', 'rotec_wc_related_products');

function rotec_wc_loop_add_to_cart_text(string $text, $product): string
{
    if (! class_exists('WC_Product') || ! $product instanceof WC_Product) {
        return $text;
    }

    unset($text);

    return 'Ver producto';
}
add_filter('woocommerce_product_add_to_cart_text', 'rotec_wc_loop_add_to_cart_text', 10, 2);

function rotec_filter_primary_menu_items(array $items, stdClass $args): array
{
    if (($args->theme_location ?? '') !== 'primary') {
        return $items;
    }

    $nosotros     = get_page_by_path('nosotros');
    $nosotros_id  = $nosotros instanceof WP_Post ? (int) $nosotros->ID : 0;
    $nosotros_url = rotec_get_page_url('nosotros', '');

    return array_values(
        array_filter(
            $items,
            static function ($item) use ($nosotros_id, $nosotros_url): bool {
                $title = sanitize_title(remove_accents((string) ($item->title ?? '')));
                $url   = untrailingslashit((string) ($item->url ?? ''));

                if ($nosotros_id > 0 && (int) ($item->object_id ?? 0) === $nosotros_id) {
                    return false;
                }

                if ('' !== $nosotros_url && $url === untrailingslashit($nosotros_url)) {
                    return false;
                }

                return 'nosotros' !== $title;
            }
        )
    );
}
add_filter('wp_nav_menu_objects', 'rotec_filter_primary_menu_items', 10, 2);

function rotec_output_favicon(): void
{
    $favicon = rotec_get_favicon_url();
    ?>
    <link rel="icon" href="<?php echo esc_url($favicon); ?>" sizes="32x32">
    <link rel="shortcut icon" href="<?php echo esc_url($favicon); ?>">
    <link rel="apple-touch-icon" href="<?php echo esc_url($favicon); ?>">
    <?php
}
add_action('wp_head', 'rotec_output_favicon', 1);
