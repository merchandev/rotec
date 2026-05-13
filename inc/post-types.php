<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function rotec_register_post_types(): void
{
    register_post_type(
        'rt_seminar',
        [
            'labels'              => [
                'name'                  => 'Seminarios',
                'singular_name'         => 'Seminario',
                'menu_name'             => 'Seminarios',
                'add_new'               => 'Agregar seminario',
                'add_new_item'          => 'Agregar seminario',
                'edit_item'             => 'Editar seminario',
                'new_item'              => 'Nuevo seminario',
                'view_item'             => 'Ver seminario',
                'view_items'            => 'Ver seminarios',
                'search_items'          => 'Buscar seminarios',
                'not_found'             => 'No se encontraron seminarios',
                'not_found_in_trash'    => 'No hay seminarios en la papelera',
                'all_items'             => 'Todos los seminarios',
                'archives'              => 'Archivo de seminarios',
                'featured_image'        => 'Imagen destacada del seminario',
                'set_featured_image'    => 'Seleccionar imagen destacada',
                'remove_featured_image' => 'Quitar imagen destacada',
            ],
            'public'              => true,
            'publicly_queryable'  => true,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'menu_icon'           => 'dashicons-welcome-learn-more',
            'menu_position'       => 24,
            'supports'            => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
            'has_archive'         => 'seminarios',
            'rewrite'             => [
                'slug'       => 'seminarios',
                'with_front' => false,
            ],
            'exclude_from_search' => false,
        ]
    );

    register_post_type(
        'rt_location',
        [
            'labels'              => [
                'name'               => 'Locaciones',
                'singular_name'      => 'Locacion',
                'add_new_item'       => 'Agregar locacion',
                'edit_item'          => 'Editar locacion',
                'new_item'           => 'Nueva locacion',
                'view_item'          => 'Ver locacion',
                'search_items'       => 'Buscar locaciones',
                'not_found'          => 'No se encontraron locaciones',
                'not_found_in_trash' => 'No hay locaciones en la papelera',
            ],
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'menu_icon'           => 'dashicons-location-alt',
            'menu_position'       => 25,
            'supports'            => ['title', 'excerpt', 'thumbnail', 'page-attributes'],
            'has_archive'         => false,
            'rewrite'             => false,
            'exclude_from_search' => true,
        ]
    );

    register_post_type(
        'rt_gallery_item',
        [
            'labels'              => [
                'name'                  => 'Trabajos realizados',
                'singular_name'         => 'Trabajo realizado',
                'menu_name'             => 'Trabajos realizados',
                'add_new'               => 'Agregar trabajo',
                'add_new_item'          => 'Agregar trabajo realizado',
                'edit_item'             => 'Editar trabajo realizado',
                'new_item'              => 'Nuevo trabajo realizado',
                'view_item'             => 'Ver trabajo realizado',
                'search_items'          => 'Buscar trabajos realizados',
                'not_found'             => 'No se encontraron trabajos',
                'not_found_in_trash'    => 'No hay trabajos en la papelera',
                'all_items'             => 'Todos los trabajos',
                'featured_image'        => 'Imagen del trabajo',
                'set_featured_image'    => 'Seleccionar imagen desde Medios',
                'remove_featured_image' => 'Quitar imagen',
            ],
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => true,
            'menu_icon'           => 'dashicons-format-gallery',
            'menu_position'       => 26,
            'supports'            => ['title', 'excerpt', 'thumbnail', 'page-attributes'],
            'has_archive'         => false,
            'rewrite'             => false,
            'exclude_from_search' => true,
        ]
    );

    register_post_type(
        'rt_form_entry',
        [
            'labels'              => [
                'name'               => 'Leads y Formularios',
                'singular_name'      => 'Lead',
                'add_new_item'       => 'Agregar lead',
                'edit_item'          => 'Editar lead',
                'search_items'       => 'Buscar leads',
                'not_found'          => 'No se encontraron leads',
                'not_found_in_trash' => 'No hay leads en la papelera',
            ],
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'show_in_rest'        => false,
            'menu_icon'           => 'dashicons-email-alt2',
            'menu_position'       => 27,
            'supports'            => ['title'],
            'has_archive'         => false,
            'rewrite'             => false,
            'exclude_from_search' => true,
        ]
    );
}
add_action('init', 'rotec_register_post_types');

function rotec_flush_theme_rewrite_rules(): void
{
    rotec_register_post_types();
    flush_rewrite_rules(false);
    update_option('rotec_rewrite_version', '20260421-seminars');
}
add_action('after_switch_theme', 'rotec_flush_theme_rewrite_rules');

function rotec_maybe_flush_theme_rewrite_rules(): void
{
    if (get_option('rotec_rewrite_version') === '20260421-seminars') {
        return;
    }

    flush_rewrite_rules(false);
    update_option('rotec_rewrite_version', '20260421-seminars');
}
add_action('init', 'rotec_maybe_flush_theme_rewrite_rules', 99);

function rotec_seminar_columns(array $columns): array
{
    return [
        'cb'               => $columns['cb'],
        'title'            => 'Seminario',
        'seminar_date'     => 'Fecha',
        'seminar_city'     => 'Ciudad',
        'seminar_schedule' => 'Horario',
        'featured'         => 'Destacado',
        'thumbnail'        => 'Imagen',
    ];
}
add_filter('manage_rt_seminar_posts_columns', 'rotec_seminar_columns');

function rotec_location_columns(array $columns): array
{
    return [
        'cb'        => $columns['cb'],
        'title'     => 'Sucursal',
        'city'      => 'Ciudad',
        'phone'     => 'Telefono',
        'email'     => 'Email',
        'featured'  => 'Destacada',
        'thumbnail' => 'Imagen',
    ];
}
add_filter('manage_rt_location_posts_columns', 'rotec_location_columns');

function rotec_gallery_columns(array $columns): array
{
    return [
        'cb'        => $columns['cb'],
        'title'     => 'Trabajo',
        'thumbnail' => 'Imagen',
        'date'      => 'Fecha',
    ];
}
add_filter('manage_rt_gallery_item_posts_columns', 'rotec_gallery_columns');

function rotec_form_columns(array $columns): array
{
    return [
        'cb'         => $columns['cb'],
        'title'      => 'Lead',
        'lead_name'  => 'Nombre',
        'lead_email' => 'Email',
        'lead_phone' => 'Telefono',
        'service'    => 'Servicio',
        'date'       => 'Fecha',
    ];
}
add_filter('manage_rt_form_entry_posts_columns', 'rotec_form_columns');

function rotec_render_custom_columns(string $column, int $post_id): void
{
    if ('rt_location' === get_post_type($post_id)) {
        switch ($column) {
            case 'city':
                echo esc_html(rotec_get_location_meta($post_id, 'city'));
                break;
            case 'phone':
                echo esc_html(rotec_get_location_meta($post_id, 'phone'));
                break;
            case 'email':
                echo esc_html(rotec_get_location_meta($post_id, 'email'));
                break;
            case 'featured':
                echo '1' === rotec_get_location_meta($post_id, 'featured') ? 'Si' : 'No';
                break;
            case 'thumbnail':
                echo get_the_post_thumbnail($post_id, [72, 72]);
                break;
        }
    }

    if ('rt_seminar' === get_post_type($post_id)) {
        switch ($column) {
            case 'seminar_date':
                echo esc_html(rotec_get_seminar_date_label($post_id, true));
                break;
            case 'seminar_city':
                echo esc_html(rotec_get_location_meta($post_id, 'city'));
                break;
            case 'seminar_schedule':
                echo esc_html(rotec_get_location_meta($post_id, 'schedule'));
                break;
            case 'featured':
                echo '1' === rotec_get_location_meta($post_id, 'featured') ? 'Si' : 'No';
                break;
            case 'thumbnail':
                echo get_the_post_thumbnail($post_id, [72, 72]);
                break;
        }
    }

    if ('rt_gallery_item' === get_post_type($post_id)) {
        switch ($column) {
            case 'thumbnail':
                echo get_the_post_thumbnail($post_id, [72, 72]);
                break;
        }
    }

    if ('rt_form_entry' === get_post_type($post_id)) {
        switch ($column) {
            case 'lead_name':
                echo esc_html(rotec_get_location_meta($post_id, 'lead_name'));
                break;
            case 'lead_email':
                echo esc_html(rotec_get_location_meta($post_id, 'lead_email'));
                break;
            case 'lead_phone':
                echo esc_html(rotec_get_location_meta($post_id, 'lead_phone'));
                break;
            case 'service':
                $context = rotec_get_location_meta($post_id, 'lead_context');
                $label   = 'seminario' === $context
                    ? rotec_get_location_meta($post_id, 'lead_event', 'Registro de seminario')
                    : rotec_get_location_meta($post_id, 'lead_service');
                echo esc_html($label);
                break;
        }
    }
}
add_action('manage_posts_custom_column', 'rotec_render_custom_columns', 10, 2);

function rotec_order_seminars_by_date(WP_Query $query): void
{
    if ('rt_seminar' !== $query->get('post_type')) {
        return;
    }

    if (is_admin()) {
        $query->set('meta_key', 'start_date');
        $query->set('orderby', 'meta_value');
        $query->set('meta_type', 'DATE');
        $query->set('order', 'ASC');
        return;
    }

    if (! $query->is_main_query() || ! $query->is_post_type_archive('rt_seminar')) {
        return;
    }

    $query->set('posts_per_page', -1);
    $query->set('meta_key', 'start_date');
    $query->set('orderby', 'meta_value');
    $query->set('meta_type', 'DATE');
    $query->set('order', 'ASC');
}
add_action('pre_get_posts', 'rotec_order_seminars_by_date');
