<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function rotec_seed_theme_content(): void
{
    if (! current_user_can('switch_themes')) {
        return;
    }

    $pages = rotec_seed_pages();
    rotec_seed_seminars();
    rotec_seed_locations();
    rotec_seed_gallery_items();
    rotec_seed_navigation($pages);
    rotec_seed_shop_page();
}

function rotec_seed_required_pages_missing(): bool
{
    foreach (['inicio', 'nosotros', 'contacto'] as $slug) {
        if (! (get_page_by_path($slug) instanceof WP_Post)) {
            return true;
        }
    }

    return false;
}

function rotec_seed_seminars_missing(): bool
{
    $existing = get_posts(
        [
            'post_type'      => 'rt_seminar',
            'posts_per_page' => 1,
            'post_status'    => 'any',
        ]
    );

    return empty($existing);
}

function rotec_mark_seed_pending(): void
{
    update_option('rotec_seed_pending', '1');
}
add_action('after_switch_theme', 'rotec_mark_seed_pending');

function rotec_maybe_seed_theme_content(): void
{
    if (! is_admin() || ! current_user_can('switch_themes')) {
        return;
    }

    $pending = '1' === (string) get_option('rotec_seed_pending', '0');

    if (! $pending && ! rotec_seed_required_pages_missing() && ! rotec_seed_seminars_missing()) {
        return;
    }

    rotec_seed_theme_content();
    update_option('rotec_seed_pending', '0');
}
add_action('admin_init', 'rotec_maybe_seed_theme_content');

function rotec_seed_pages(): array
{
    $pages = [
        'inicio'   => [
            'title'    => 'Inicio',
            'slug'     => 'inicio',
            'content'  => '<p>Rotec desarrolla productos quimicos y revestimientos para el concreto decorativo, con soluciones para proteger, dar color y mejorar el acabado final de pisos, fachadas, terrazas, accesos y superficies de concreto.</p>',
            'template' => '',
        ],
        'nosotros' => [
            'title'    => 'Nosotros',
            'slug'     => 'nosotros',
            'content'  => '<p>En Rotec fabricamos productos químicos y revestimientos para el concreto decorativo orientados a durabilidad, imagen y desempeño en obra. Nuestro trabajo está enfocado en ofrecer soluciones para proyectos residenciales, comerciales y urbanos.</p><p>Acompañamos a distribuidores, constructores, arquitectos y aplicadores con atención comercial, asesoría técnica y sistemas pensados para proteger, sellar, decorar y mejorar la presentación final de cada superficie.</p>',
            'template' => 'templates/page-nosotros.php',
        ],
        'contacto' => [
            'title'    => 'Contacto',
            'slug'     => 'contacto',
            'content'  => '<p>Contacta al equipo de Rotec para solicitar cotización, asesoría técnica, información comercial o atención para distribuidores. Podemos ayudarte a identificar la solución adecuada según el tipo de superficie y proyecto.</p>',
            'template' => 'templates/page-contacto.php',
        ],
    ];

    $created = [];

    foreach ($pages as $key => $page) {
        $existing = get_page_by_path($page['slug']);

        if ($existing instanceof WP_Post) {
            $created[$key] = $existing->ID;
            continue;
        }

        $page_id = wp_insert_post(
            [
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_title'   => $page['title'],
                'post_name'    => $page['slug'],
                'post_content' => $page['content'],
            ],
            true
        );

        if (! is_wp_error($page_id)) {
            if ($page['template']) {
                update_post_meta($page_id, '_wp_page_template', $page['template']);
            }
            $created[$key] = $page_id;
        }
    }

    if (! empty($created['inicio'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $created['inicio']);
    }

    return $created;
}

function rotec_seed_seminars(): void
{
    if (! rotec_seed_seminars_missing()) {
        return;
    }

    $seminars = [
        [
            'title'   => 'Seminario Rotec Toluca',
            'slug'    => 'seminario-rotec-toluca',
            'excerpt' => 'Sesión intensiva para profesionales del concreto decorativo con enfoque técnico, práctico y comercial.',
            'content' => '<p>Seminario presencial orientado a aplicadores, distribuidores y profesionales que buscan fortalecer su ejecución de sistemas decorativos sobre concreto.</p><p>Durante la jornada se revisan fundamentos del concreto decorativo, práctica de aplicación, recomendaciones de campo y criterios para vender mejor el servicio en tu mercado.</p>',
            'meta'    => [
                'start_date'        => '2026-06-19',
                'schedule'          => '9:00 AM a 5:00 PM',
                'city'              => 'Toluca, Edo. Mex.',
                'venue'             => 'Centro de capacitación Rotec Toluca',
                'address'           => 'Benito Juárez 2B, Col. Reforma, San Mateo Atenco, Estado de México',
                'price'             => '$95 USD + IVA',
                'price_note'        => 'Precio por persona. Las personas adicionales por empresa obtienen un 50% de descuento.',
                'registration_note' => 'Llena la forma y adjunta tu ficha de depósito escaneada para agilizar la confirmación.',
                'cta_label'         => 'Registrarme en Toluca',
                'featured'          => '1',
                'latitude'          => '19.317457990621516',
                'longitude'         => '-99.55929840548548',
            ],
        ],
        [
            'title'   => 'Seminario Rotec Veracruz',
            'slug'    => 'seminario-rotec-veracruz',
            'excerpt' => 'Capacitación aplicada para dominar técnicas decorativas, lectura de precios y argumentos comerciales.',
            'content' => '<p>Rotec comparte teoría, práctica y tips de marketing para ayudarte a posicionarte como un especialista en concretos estampados, ácidos y recubrimientos poliméricos.</p><p>El seminario incluye trabajo guiado con el equipo técnico y ejercicios para aterrizar precios según tu mercado.</p>',
            'meta'    => [
                'start_date'        => '2026-07-03',
                'schedule'          => '9:00 AM a 5:00 PM',
                'city'              => 'Veracruz, Ver.',
                'venue'             => 'Showroom Rotec Veracruz',
                'address'           => 'Av. Ignacio Allende 120 A, Col. Centro, Veracruz, Veracruz',
                'price'             => '$95 USD + IVA',
                'price_note'        => 'Precio por persona con 50% de descuento para asistentes adicionales de la misma empresa.',
                'registration_note' => 'Envía tu registro con comprobante escaneado para apartar lugar.',
                'cta_label'         => 'Reservar en Veracruz',
                'featured'          => '1',
                'latitude'          => '19.186983472256934',
                'longitude'         => '-96.13712956316081',
            ],
        ],
        [
            'title'   => 'Seminario Rotec Cancún',
            'slug'    => 'seminario-rotec-cancun',
            'excerpt' => 'Entrenamiento presencial con práctica de muestras y enfoque en especificación de sistemas decorativos.',
            'content' => '<p>Una jornada pensada para entender productos, técnicas de aplicación y herramientas comerciales que te ayuden a concretar más proyectos.</p><p>Ideal para quienes buscan ampliar su portafolio con concreto decorativo y venderlo con una propuesta profesional.</p>',
            'meta'    => [
                'start_date'        => '2026-09-18',
                'schedule'          => '9:30 AM a 5:30 PM',
                'city'              => 'Cancún, Q. Roo',
                'venue'             => 'Aula técnica Rotec Cancún',
                'address'           => 'Super Manzana 309 Manzana 20 Calle Rinconada de las chachalacas Lote 11 Bodega 12, Cancún, Quintana Roo',
                'price'             => '$95 USD + IVA',
                'price_note'        => 'Incluye acceso al seminario y seguimiento comercial posterior.',
                'registration_note' => 'Completa tu registro y comparte tu ficha de depósito para confirmar disponibilidad.',
                'cta_label'         => 'Inscribirme en Cancún',
                'latitude'          => '21.09531608697213',
                'longitude'         => '-86.84503786310242',
            ],
        ],
        [
            'title'   => 'Seminario Rotec Hermosillo',
            'slug'    => 'seminario-rotec-hermosillo',
            'excerpt' => 'Programa dirigido a distribuidores y aplicadores que quieren escalar su oferta en concretos decorativos.',
            'content' => '<p>Aprende sobre sistemas decorativos, práctica de aplicación, lectura de costos y herramientas para comercializar acabados de mayor valor.</p><p>Rotec acompaña cada sesión con recomendaciones técnicas y criterios para cerrar mejores oportunidades.</p>',
            'meta'    => [
                'start_date'        => '2026-11-20',
                'schedule'          => '9:00 AM a 4:30 PM',
                'city'              => 'Hermosillo, Son.',
                'venue'             => 'Centro Rotec Hermosillo',
                'address'           => 'Eduardo Federico Sotelo Ortiz No. 24 A, Col. Micro Parque Industrial, Hermosillo, Sonora',
                'price'             => '$95 USD + IVA',
                'price_note'        => 'Las personas adicionales por empresa obtienen 50% de descuento.',
                'registration_note' => 'Llena el formulario y adjunta tu comprobante si ya realizaste el depósito.',
                'cta_label'         => 'Solicitar lugar en Hermosillo',
                'latitude'          => '29.020207752931878',
                'longitude'         => '-110.91194250180513',
            ],
        ],
    ];

    foreach ($seminars as $index => $seminar) {
        $post_id = wp_insert_post(
            [
                'post_type'    => 'rt_seminar',
                'post_status'  => 'publish',
                'post_title'   => $seminar['title'],
                'post_name'    => $seminar['slug'],
                'post_excerpt' => $seminar['excerpt'],
                'post_content' => $seminar['content'],
                'menu_order'   => $index,
            ]
        );

        if ($post_id && ! is_wp_error($post_id)) {
            foreach ($seminar['meta'] as $key => $value) {
                update_post_meta($post_id, $key, $value);
            }
        }
    }
}

function rotec_seed_locations(): void
{
    $existing = get_posts(
        [
            'post_type'      => 'rt_location',
            'posts_per_page' => 1,
            'post_status'    => 'any',
        ]
    );

    if (! empty($existing)) {
        return;
    }

    $locations = [
        [
            'title'   => 'Rotec Cancun',
            'excerpt' => 'Atencion comercial para distribuidores, contratistas y proyectos de concreto decorativo en la zona del Caribe mexicano.',
            'meta'    => [
                'city'     => 'Cancun, Quintana Roo',
                'address'  => 'Super Manzana 309 Manzana 20 Calle Rinconada de las chachalacas Lote 11 Bodega 12.',
                'phone'    => '+52 998 272 0306',
                'email'    => 'info@rotecsite.com',
                'hours'    => 'Atencion comercial y programacion de pedidos.',
                'badge'    => 'Caribe mexicano',
                'latitude' => '21.09531608697213',
                'longitude'=> '-86.84503786310242',
                'featured' => '1',
            ],
        ],
        [
            'title'   => 'Rotec Hermosillo',
            'excerpt' => 'Cobertura para obras, distribuidores y atencion tecnica en la zona noroeste.',
            'meta'    => [
                'city'     => 'Hermosillo, Sonora',
                'address'  => 'Eduardo Federico Sotelo Ortiz No. 24 A, Col. Micro Parque Industrial',
                'phone'    => '+52 662 261 9605',
                'email'    => 'info@rotecsite.com',
                'hours'    => 'Atencion a proyectos y seguimiento comercial regional.',
                'badge'    => 'Noroeste',
                'latitude' => '29.020207752931878',
                'longitude'=> '-110.91194250180513',
                'featured' => '1',
            ],
        ],
        [
            'title'   => 'Rotec Leon',
            'excerpt' => 'Punto estrategico para proyectos residenciales, urbanos y comerciales en el Bajio.',
            'meta'    => [
                'city'     => 'Leon, Guanajuato',
                'address'  => 'Desarrollo Industrial N 110 Fracc. Las Cruces',
                'phone'    => '477 780 8067',
                'email'    => 'info@rotecsite.com',
                'hours'    => 'Atencion a constructores, distribuidores y aplicadores.',
                'badge'    => 'Bajio',
                'latitude' => '21.106849161578904',
                'longitude'=> '-101.62149973241294',
                'featured' => '1',
            ],
        ],
        [
            'title'   => 'Rotec Tampico',
            'excerpt' => 'Sucursal para pedidos de producto, cobertura comercial y atencion a proyectos especiales en la zona del Golfo.',
            'meta'    => [
                'city'     => 'Altamira, Tamaulipas',
                'address'  => 'Central de Abastos Nave 5 Bodega No. 16',
                'phone'    => '+52 833 126 9720',
                'email'    => 'info@rotecsite.com',
                'hours'    => 'Atencion comercial y coordinacion de pedidos.',
                'badge'    => 'Golfo',
                'latitude' => '22.43464065265189',
                'longitude'=> '-97.87772137696729',
                'featured' => '1',
            ],
        ],
        [
            'title'   => 'Rotec Toluca',
            'excerpt' => 'Atencion a desarrollos residenciales y comerciales con cobertura hacia el Valle de Mexico.',
            'meta'    => [
                'city'     => 'San Mateo Atenco, Edo. de Mex',
                'address'  => 'Benito Juarez 2B, Col. Reforma',
                'phone'    => '+52 722 238 1498',
                'email'    => 'info@rotecsite.com',
                'hours'    => 'Seguimiento comercial para obras y distribuidores.',
                'badge'    => 'Valle de Mexico',
                'latitude' => '19.317457990621516',
                'longitude'=> '-99.55929840548548',
                'featured' => '1',
            ],
        ],
        [
            'title'   => 'Rotec Veracruz',
            'excerpt' => 'Cobertura para proyectos de exterior, obra comercial y atencion a clientes de la zona costera.',
            'meta'    => [
                'city'     => 'Veracruz, Veracruz',
                'address'  => 'Av. Ignacio Allende 120 A, Col. Centro',
                'phone'    => '+52 229 178 5656',
                'email'    => 'info@rotecsite.com',
                'hours'    => 'Atencion comercial y programacion de entregas.',
                'badge'    => 'Costa',
                'latitude' => '19.186983472256934',
                'longitude'=> '-96.13712956316081',
                'featured' => '1',
            ],
        ],
    ];

    foreach ($locations as $index => $location) {
        $post_id = wp_insert_post(
            [
                'post_type'    => 'rt_location',
                'post_status'  => 'publish',
                'post_title'   => $location['title'],
                'post_excerpt' => $location['excerpt'],
                'menu_order'   => $index,
            ]
        );

        if ($post_id && ! is_wp_error($post_id)) {
            foreach ($location['meta'] as $key => $value) {
                update_post_meta($post_id, $key, $value);
            }
        }
    }
}

function rotec_seed_gallery_items(): void
{
    $existing = get_posts(
        [
            'post_type'      => 'rt_gallery_item',
            'posts_per_page' => 1,
            'post_status'    => 'any',
        ]
    );

    if (! empty($existing)) {
        return;
    }

    $items = [
        ['title' => 'Acceso vehicular con concreto estampado', 'excerpt' => 'Aplicacion para accesos residenciales y comerciales con textura y orden visual.', 'grid_size' => 'feature', 'project_type' => 'Accesos', 'project_location' => 'Exterior'],
        ['title' => 'Terraza residencial texturizada', 'excerpt' => 'Superficie decorativa para areas sociales con acabado uniforme y facil mantenimiento.', 'grid_size' => 'tall', 'project_type' => 'Residencial', 'project_location' => 'Terraza'],
        ['title' => 'Area de alberca y amenidades', 'excerpt' => 'Recubrimiento para zonas humedas con presencia limpia y resistente al uso exterior.', 'grid_size' => 'wide', 'project_type' => 'Amenidades', 'project_location' => 'Exterior'],
        ['title' => 'Andadores y jardines', 'excerpt' => 'Solucion para recorridos peatonales que integra concreto decorativo con paisaje.', 'grid_size' => 'standard', 'project_type' => 'Paisajismo', 'project_location' => 'Jardines'],
        ['title' => 'Piso comercial de alto transito', 'excerpt' => 'Acabado pensado para imagen profesional, durabilidad y mantenimiento practico.', 'grid_size' => 'standard', 'project_type' => 'Comercial', 'project_location' => 'Interior'],
        ['title' => 'Patio con patron decorativo', 'excerpt' => 'Composicion de color y relieve para reforzar el caracter del espacio.', 'grid_size' => 'tall', 'project_type' => 'Decorativo', 'project_location' => 'Patio'],
        ['title' => 'Plaza y corredor peatonal', 'excerpt' => 'Aplicacion para espacios urbanos con lectura ordenada y mejor presencia superficial.', 'grid_size' => 'wide', 'project_type' => 'Urbanismo', 'project_location' => 'Plaza'],
        ['title' => 'Acceso principal de proyecto', 'excerpt' => 'Solucion de acabado para generar una llegada mas limpia y consistente.', 'grid_size' => 'standard', 'project_type' => 'Acceso', 'project_location' => 'Fachada'],
    ];

    foreach ($items as $index => $item) {
        $post_id = wp_insert_post(
            [
                'post_type'    => 'rt_gallery_item',
                'post_status'  => 'publish',
                'post_title'   => $item['title'],
                'post_excerpt' => $item['excerpt'],
                'menu_order'   => $index,
            ]
        );

        if ($post_id && ! is_wp_error($post_id)) {
            update_post_meta($post_id, 'grid_size', $item['grid_size']);
            update_post_meta($post_id, 'project_type', $item['project_type']);
            update_post_meta($post_id, 'project_location', $item['project_location']);
        }
    }
}

function rotec_seed_navigation(array $pages): void
{
    if (empty($pages)) {
        return;
    }

    $menu_map  = [
        'primary' => 'Rotec Principal',
        'footer'  => 'Rotec Footer',
    ];
    $menu_items = [
        'primary' => ['inicio', 'contacto'],
        'footer'  => ['inicio', 'nosotros', 'contacto'],
    ];
    $locations = (array) get_theme_mod('nav_menu_locations');

    foreach ($menu_map as $location => $name) {
        $menu = wp_get_nav_menu_object($name);

        if (! $menu) {
            $menu_id = wp_create_nav_menu($name);
        } else {
            $menu_id = $menu->term_id;
        }

        if (! is_int($menu_id) || $menu_id <= 0) {
            continue;
        }

        foreach ($menu_items[$location] ?? [] as $key) {
            if (empty($pages[$key])) {
                continue;
            }

            $existing_items = wp_get_nav_menu_items($menu_id) ?: [];
            $exists         = false;

            foreach ($existing_items as $item) {
                if ((int) $item->object_id === (int) $pages[$key]) {
                    $exists = true;
                    break;
                }
            }

            if (! $exists) {
                wp_update_nav_menu_item(
                    $menu_id,
                    0,
                    [
                        'menu-item-title'     => get_the_title($pages[$key]),
                        'menu-item-object'    => 'page',
                        'menu-item-object-id' => $pages[$key],
                        'menu-item-type'      => 'post_type',
                        'menu-item-status'    => 'publish',
                    ]
                );
            }
        }

        $locations[$location] = $menu_id;
    }

    set_theme_mod('nav_menu_locations', $locations);
}

function rotec_seed_shop_page(): void
{
    if (! class_exists('WooCommerce')) {
        return;
    }

    $shop_page = wc_get_page_id('shop');

    if ($shop_page > 0) {
        return;
    }

    $existing = get_page_by_path('tienda');

    if ($existing instanceof WP_Post) {
        update_option('woocommerce_shop_page_id', $existing->ID);
        return;
    }

    $page_id = wp_insert_post(
        [
            'post_type'    => 'page',
            'post_status'  => 'publish',
            'post_title'   => 'Tienda',
            'post_name'    => 'tienda',
            'post_content' => '<p>Explora las lineas de producto Rotec para concreto decorativo, proteccion superficial y acabados para obra residencial, comercial y urbana.</p>',
        ],
        true
    );

    if (! is_wp_error($page_id)) {
        update_option('woocommerce_shop_page_id', $page_id);
    }
}
