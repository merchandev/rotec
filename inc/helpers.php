<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function rotec_get_logo_url(): string
{
    $custom_logo_id = get_theme_mod('custom_logo');
    $logo = wp_get_attachment_image_src($custom_logo_id, 'full');

    if ($logo) {
        return $logo[0];
    }

    return get_template_directory_uri() . '/assets/images/logo.png';
}

function rotec_get_footer_logo_url(): string
{
    // Fallback to primary logo if no specific footer logo is set
    return rotec_get_logo_url();
}

function rotec_get_favicon_url(): string
{
    $site_icon_url = get_site_icon_url();

    if ($site_icon_url) {
        return $site_icon_url;
    }

    return get_template_directory_uri() . '/assets/images/favicon.png';
}

function rotec_get_page_url(string $slug, string $fallback = '#'): string
{
    $page = get_page_by_path($slug);

    if ($page instanceof WP_Post) {
        return (string) get_permalink($page);
    }

    return $fallback;
}

function rotec_get_page_intro(?WP_Post $post): string
{
    if (! $post instanceof WP_Post) {
        return '';
    }

    if (has_excerpt($post)) {
        return wp_strip_all_tags((string) get_the_excerpt($post));
    }

    return wp_trim_words(wp_strip_all_tags((string) $post->post_content), 28);
}

function rotec_get_featured_locations(int $limit = 6): array
{
    $posts_per_page = $limit > 0 ? $limit : -1;
    $featured_query = new WP_Query(
        [
            'post_type'      => 'rt_location',
            'post_status'    => 'publish',
            'posts_per_page' => $posts_per_page,
            'meta_query'     => [
                [
                    'key'   => 'featured',
                    'value' => '1',
                ],
            ],
            'orderby'        => [
                'menu_order' => 'ASC',
                'date'       => 'ASC',
            ],
            'order'          => 'ASC',
        ]
    );

    $all_query = new WP_Query(
        [
            'post_type'      => 'rt_location',
            'post_status'    => 'publish',
            'posts_per_page' => $posts_per_page,
            'orderby'        => [
                'menu_order' => 'ASC',
                'date'       => 'ASC',
            ],
            'order'          => 'ASC',
        ]
    );

    $combined = [];

    foreach (array_merge($featured_query->posts, $all_query->posts) as $post) {
        if (! $post instanceof WP_Post) {
            continue;
        }

        $combined[$post->ID] = $post;
    }

    if ($limit > 0) {
        return array_slice(array_values($combined), 0, $limit);
    }

    return array_values($combined);
}

function rotec_get_location_meta(int $post_id, string $key, string $default = ''): string
{
    $value = get_post_meta($post_id, $key, true);

    if (! is_scalar($value) || '' === trim((string) $value)) {
        return $default;
    }

    return trim((string) $value);
}

function rotec_get_default_location_coordinates(WP_Post $post): array
{
    $lookup = [
        'rotec cancun'     => ['lat' => '21.09531608697213', 'lng' => '-86.84503786310242'],
        'rotec hermosillo' => ['lat' => '29.020207752931878', 'lng' => '-110.91194250180513'],
        'rotec leon'       => ['lat' => '21.106849161578904', 'lng' => '-101.62149973241294'],
        'rotec tampico'    => ['lat' => '22.43464065265189', 'lng' => '-97.87772137696729'],
        'rotec toluca'     => ['lat' => '19.317457990621516', 'lng' => '-99.55929840548548'],
        'rotec veracruz'   => ['lat' => '19.186983472256934', 'lng' => '-96.13712956316081'],
    ];

    $title = sanitize_title(remove_accents((string) $post->post_title));
    $title = str_replace('-', ' ', $title);

    return $lookup[$title] ?? ['lat' => '', 'lng' => ''];
}

function rotec_get_location_embed_url(int $post_id): string
{
    $custom = rotec_get_location_meta($post_id, 'map_url');

    if ('' !== $custom) {
        if (str_contains($custom, 'output=embed') || str_contains($custom, 'openstreetmap.org/export/embed.html')) {
            return $custom;
        }

        if (filter_var($custom, FILTER_VALIDATE_URL)) {
            return $custom;
        }
    }

    $post = get_post($post_id);
    $coords = ['lat' => '', 'lng' => ''];

    if ($post instanceof WP_Post) {
        $coords = rotec_get_default_location_coordinates($post);
    }

    $latitude  = rotec_get_location_meta($post_id, 'latitude', $coords['lat'] ?? '');
    $longitude = rotec_get_location_meta($post_id, 'longitude', $coords['lng'] ?? '');

    if (is_numeric($latitude) && is_numeric($longitude)) {
        $lat   = (float) $latitude;
        $lng   = (float) $longitude;
        $delta = 0.16;
        $bbox  = implode(
            ',',
            [
                number_format($lng - $delta, 6, '.', ''),
                number_format($lat - $delta, 6, '.', ''),
                number_format($lng + $delta, 6, '.', ''),
                number_format($lat + $delta, 6, '.', ''),
            ]
        );
        $marker = implode(
            ',',
            [
                number_format($lat, 6, '.', ''),
                number_format($lng, 6, '.', ''),
            ]
        );

        return 'https://www.openstreetmap.org/export/embed.html?' . http_build_query(
            [
                'bbox'   => $bbox,
                'layer'  => 'mapnik',
                'marker' => $marker,
            ],
            '',
            '&',
            PHP_QUERY_RFC3986
        );
    }

    $query = trim(
        implode(
            ', ',
            array_filter(
                [
                    rotec_get_location_meta($post_id, 'address'),
                    rotec_get_location_meta($post_id, 'city'),
                ]
            )
        )
    );

    return 'https://www.google.com/maps?q=' . rawurlencode($query) . '&z=13&output=embed';
}

function rotec_get_location_directions_url(int $post_id): string
{
    $query = trim(
        implode(
            ', ',
            array_filter(
                [
                    rotec_get_location_meta($post_id, 'address'),
                    rotec_get_location_meta($post_id, 'city'),
                ]
            )
        )
    );

    return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($query);
}

function rotec_get_location_data(int|WP_Post $location): array
{
    $post = get_post($location);

    if (! $post instanceof WP_Post) {
        return [];
    }

    $fallback_coords = rotec_get_default_location_coordinates($post);
    $latitude        = rotec_get_location_meta($post->ID, 'latitude', $fallback_coords['lat']);
    $longitude       = rotec_get_location_meta($post->ID, 'longitude', $fallback_coords['lng']);

    return [
        'id'             => $post->ID,
        'title'          => get_the_title($post),
        'excerpt'        => get_the_excerpt($post),
        'city'           => rotec_get_location_meta($post->ID, 'city'),
        'address'        => rotec_get_location_meta($post->ID, 'address'),
        'phone'          => rotec_get_location_meta($post->ID, 'phone'),
        'phone_href'     => preg_replace('/[^0-9\+]/', '', rotec_get_location_meta($post->ID, 'phone')),
        'email'          => rotec_get_location_meta($post->ID, 'email', get_option('admin_email')),
        'hours'          => rotec_get_location_meta($post->ID, 'hours', 'Atencion comercial personalizada.'),
        'badge'          => rotec_get_location_meta($post->ID, 'badge', 'Locacion destacada'),
        'latitude'       => $latitude,
        'longitude'      => $longitude,
        'embed_url'      => rotec_get_location_embed_url($post->ID),
        'directions_url' => rotec_get_location_directions_url($post->ID),
    ];
}

function rotec_get_primary_phone(): string
{
    $locations = rotec_get_featured_locations(1);

    if (! empty($locations)) {
        return rotec_get_location_meta((int) $locations[0]->ID, 'phone', ROTEC_PHONE);
    }

    return ROTEC_PHONE;
}

function rotec_get_primary_email(): string
{
    $locations = rotec_get_featured_locations(1);

    if (! empty($locations)) {
        return rotec_get_location_meta((int) $locations[0]->ID, 'email', ROTEC_EMAIL);
    }

    return ROTEC_EMAIL;
}

function rotec_get_shop_tiles(int $limit = 3): array
{
    $shop_url = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : rotec_get_page_url('contacto');
    $shop_url = is_string($shop_url) && $shop_url !== '' ? $shop_url : rotec_get_page_url('contacto');

    $sections = [
        [
            'title'       => 'Stamped Concrete',
            'description' => 'Sistemas para concreto estampado.',
            'image'       => get_theme_mod('rotec_shop_tile_1_image', 'https://merchan.dev/wp-content/uploads/2026/03/Rotec_obras-1-300x300-1.jpg'),
        ],
        [
            'title'       => 'Other Systems',
            'description' => 'Soluciones complementarias para acabados especiales.',
            'image'       => get_theme_mod('rotec_shop_tile_2_image', 'https://merchan.dev/wp-content/uploads/2026/03/One-Deck-Guia-Rotec-300x300-1.jpg'),
        ],
        [
            'title'       => 'Commercial Products',
            'description' => 'Linea orientada a proyectos comerciales.',
            'image'       => get_theme_mod('rotec_shop_tile_3_image', 'https://merchan.dev/wp-content/uploads/2026/03/Sella-Facil-Beneficios-Rotec.jpg'),
        ],
    ];

    $tiles = [];

    foreach (array_slice($sections, 0, max(1, $limit)) as $section) {
        $title = (string) ($section['title'] ?? '');
        $url   = $shop_url;

        if (class_exists('WooCommerce') && taxonomy_exists('product_cat') && $title !== '') {
            $term = get_term_by('name', $title, 'product_cat');

            if (! $term instanceof WP_Term) {
                $term = get_term_by('slug', sanitize_title($title), 'product_cat');
            }

            if ($term instanceof WP_Term) {
                $term_link = get_term_link($term);

                if (! is_wp_error($term_link) && is_string($term_link) && $term_link !== '') {
                    $url = $term_link;
                }
            }
        }

        $tiles[] = [
            'title'       => $title,
            'description' => (string) ($section['description'] ?? ''),
            'url'         => $url,
            'image'       => (string) ($section['image'] ?? ''),
        ];
    }

    return $tiles;
}

function rotec_get_bento_size(?int $post_id, int $index = 0): string
{
    $allowed = ['standard', 'wide', 'tall', 'feature'];
    $stored  = $post_id ? rotec_get_location_meta($post_id, 'grid_size') : '';

    if (in_array($stored, $allowed, true)) {
        return $stored;
    }

    $sequence = ['feature', 'tall', 'wide', 'standard', 'standard', 'tall', 'wide', 'standard'];

    return $sequence[$index % count($sequence)];
}

function rotec_get_gallery_item_image_ids(int $post_id): array
{
    $stored_ids = rotec_get_location_meta($post_id, 'gallery_image_ids');
    $image_ids  = array_values(
        array_unique(
            array_filter(
                array_map(
                    'absint',
                    preg_split('/[\s,]+/', $stored_ids) ?: []
                )
            )
        )
    );

    if (! empty($image_ids)) {
        return $image_ids;
    }

    $thumbnail_id = (int) get_post_thumbnail_id($post_id);

    return $thumbnail_id > 0 ? [$thumbnail_id] : [];
}

function rotec_get_fallback_gallery_items(): array
{
    return [
        [
            'title'       => 'Terrazas Residenciales',
            'description' => 'Acabados con textura y color para espacios exteriores de uso residencial.',
            'size'        => 'feature',
            'label'       => 'Residencial',
        ],
        [
            'title'       => 'Avenidas y Plazas',
            'description' => 'Superficies resistentes para obra urbana con presencia ordenada y durable.',
            'size'        => 'tall',
            'label'       => 'Obra Urbana',
        ],
        [
            'title'       => 'Piscinas y Amenidades',
            'description' => 'Soluciones para zonas humedas con acabado decorativo y buen desempeno exterior.',
            'size'        => 'wide',
            'label'       => 'Amenidades',
        ],
        [
            'title'       => 'Pisos Interiores',
            'description' => 'Texturas tecnicas para interiores comerciales y residenciales.',
            'size'        => 'standard',
            'label'       => 'Interior',
        ],
        [
            'title'       => 'Senderos y Andadores',
            'description' => 'Rutas peatonales con acabados decorativos y sellado pensado para uso constante.',
            'size'        => 'standard',
            'label'       => 'Exterior',
        ],
        [
            'title'       => 'Lobby y Accesos',
            'description' => 'Superficies de bienvenida con terminaciones limpias y presencia arquitectonica.',
            'size'        => 'tall',
            'label'       => 'Comercial',
        ],
        [
            'title'       => 'Patios y Jardines',
            'description' => 'Acabados para integrar concreto, paisaje y mobiliario en una misma composicion.',
            'size'        => 'wide',
            'label'       => 'Jardines',
        ],
        [
            'title'       => 'Detalles Artesanales',
            'description' => 'Disenos con patron, relieve y color para reforzar el caracter visual del proyecto.',
            'size'        => 'standard',
            'label'       => 'Detalle',
        ],
    ];
}

function rotec_get_contact_feedback(): ?array
{
    $status = isset($_GET['form_status']) ? sanitize_key((string) wp_unslash($_GET['form_status'])) : '';

    $messages = [
        'success' => [
            'type'    => 'success',
            'message' => 'Tu mensaje fue enviado correctamente. El equipo de Rotec te contactara pronto.',
        ],
        'error'   => [
            'type'    => 'error',
            'message' => 'No fue posible registrar el formulario. Intenta nuevamente.',
        ],
        'invalid' => [
            'type'    => 'error',
            'message' => 'Revisa los campos obligatorios antes de enviar el formulario.',
        ],
    ];

    return $messages[$status] ?? null;
}

function rotec_render_page_hero(string $title, string $intro = '', string $modifier = '', string $image_url = ''): void
{
    $classes = trim('page-hero ' . $modifier);
    $style   = $image_url ? '--hero-image:url(' . esc_url($image_url) . ');' : '';
    ?>
    <section class="<?php echo esc_attr($classes); ?>"<?php echo $style ? ' style="' . esc_attr($style) . '"' : ''; ?>>
        <div class="container page-hero__inner" data-reveal>
            <span class="section-kicker">Rotec</span>
            <h1><?php echo esc_html($title); ?></h1>
            <?php if ($intro) : ?>
                <p><?php echo esc_html($intro); ?></p>
            <?php endif; ?>
        </div>
    </section>
    <?php
}
