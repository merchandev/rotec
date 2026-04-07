<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function rotec_register_post_types(): void
{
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
                echo esc_html(rotec_get_location_meta($post_id, 'lead_service'));
                break;
        }
    }
}
add_action('manage_posts_custom_column', 'rotec_render_custom_columns', 10, 2);
