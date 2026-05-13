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
        get_template_directory_uri() . '/assets/css/fonts.css',
        [],
        ROTEC_THEME_VERSION
    );

    wp_enqueue_style(
        'rotec-material-symbols',
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=arrow_forward,check_circle,picture_as_pdf&display=swap',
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
        ['rotec-style', 'rotec-fonts', 'rotec-material-symbols', 'rotec-leaflet'],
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

// Eliminar productos relacionados
add_filter('woocommerce_related_products', '__return_empty_array', 99);
add_action('wp', function (): void {
    remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);
});

// Redirigir categoría que tenga un solo producto directamente al permalink del producto
add_action('template_redirect', 'rotec_redirect_single_product_category');
function rotec_redirect_single_product_category(): void
{
    if (! is_product_category() || is_admin()) {
        return;
    }

    $current_term = get_queried_object();
    if (! $current_term instanceof WP_Term) {
        return;
    }

    $query = new WP_Query([
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 2,
        'fields'         => 'ids',
        'tax_query'      => [[
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => $current_term->term_id,
        ]],
    ]);

    if (1 !== $query->found_posts || empty($query->posts)) {
        return;
    }

    $product_url = get_permalink((int) $query->posts[0]);
    if (! is_string($product_url) || '' === $product_url) {
        return;
    }

    wp_safe_redirect($product_url, 301);
    exit;
}

// Traducir pestañas de producto al español
add_filter('woocommerce_product_tabs', 'rotec_translate_product_tabs', 99);
function rotec_translate_product_tabs(array $tabs): array
{
    $translations = [
        'description'         => 'Descripción',
        'additional_information' => 'Especificaciones',
        'reviews'             => 'Reseñas',
        'technical_data'      => 'Datos técnicos',
        'Technical data'      => 'Datos técnicos',
    ];

    foreach ($tabs as $key => &$tab) {
        if (isset($tab['title'])) {
            $lower = strtolower((string)($tab['title']));
            $normalized = trim($lower);
            // Map by key
            if (isset($translations[$key])) {
                $tab['title'] = $translations[$key];
            } elseif (isset($translations[$tab['title']])) {
                $tab['title'] = $translations[$tab['title']];
            } elseif (in_array($normalized, ['technical data', 'datos técnicos', 'ficha tecnica', 'technical info'], true)) {
                $tab['title'] = 'Datos técnicos';
            }
        }
    }
    unset($tab);

    return $tabs;
}

// Eliminar el campo de búsqueda nativo de WooCommerce en los archivos
add_action('pre_get_posts', 'rotec_disable_wc_search_in_archive');
function rotec_disable_wc_search_in_archive(WP_Query $query): void
{
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    // No interferir con búsquedas legítimas del sitio
    if ($query->is_search() && ! is_shop()) {
        return;
    }
}

function rotec_wc_loop_add_to_cart_text(string $text, $product): string
{
    if (! class_exists('WC_Product') || ! $product instanceof WC_Product) {
        return $text;
    }

    unset($text);

    return 'Ver producto';
}
add_filter('woocommerce_product_add_to_cart_text', 'rotec_wc_loop_add_to_cart_text', 10, 2);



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
