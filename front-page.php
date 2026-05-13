<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();

$locations        = rotec_get_featured_locations(-1);
$default_location = ! empty($locations) ? rotec_get_location_data($locations[0]) : [];
$shop_tiles       = rotec_get_shop_tiles(3);
$shop_url         = class_exists('WooCommerce') ? wc_get_page_permalink('shop') : rotec_get_page_url('contacto');
$shop_url         = is_string($shop_url) && $shop_url !== '' ? $shop_url : rotec_get_page_url('contacto');
$gallery_query    = new WP_Query(
    [
        'post_type'      => 'rt_gallery_item',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => [
            'menu_order' => 'ASC',
            'date'       => 'DESC',
        ],
        'order'          => 'ASC',
    ]
);
$gallery_media_items = [];
$max_gallery_items   = 30;

if (! empty($gallery_query->posts)) {
    foreach ($gallery_query->posts as $gallery_post) {
        if (! $gallery_post instanceof WP_Post) {
            continue;
        }

        $image_ids = rotec_get_gallery_item_image_ids((int) $gallery_post->ID);

        if (empty($image_ids)) {
            continue;
        }

        foreach ($image_ids as $image_id) {
            $full_url = wp_get_attachment_image_url((int) $image_id, 'full');
            $alt_text = trim((string) get_post_meta((int) $image_id, '_wp_attachment_image_alt', true));

            if (! is_string($full_url) || $full_url === '') {
                continue;
            }

            $gallery_media_items[] = [
                'image_id' => (int) $image_id,
                'full_url' => $full_url,
                'alt'      => $alt_text !== '' ? $alt_text : 'Trabajo realizado',
            ];

            if (count($gallery_media_items) >= $max_gallery_items) {
                break 2;
            }
        }
    }
}
$hero_image = get_theme_mod('rotec_hero_image', site_url('/wp-content/uploads/2026/03/Colorfull_Foto-1-1-1-scaled.png'));
?>

<section class="hero"<?php echo $hero_image ? ' style="--hero-image:url(' . esc_url($hero_image) . ')"' : ''; ?>>
    <div class="container hero__inner">
        <div class="hero__copy" data-reveal>
            <span class="section-kicker">Soluciones para concreto decorativo</span>
            <h1>Fabricaci&oacute;n de productos qu&iacute;micos y revestimientos para el concreto decorativo</h1>
            <p>En Rotec desarrollamos soluciones para proteger, dar color y mejorar el acabado final de pisos, fachadas, terrazas, accesos, plazas y superficies de concreto.</p>
            <div class="hero__actions">
                <a class="button button--primary" href="<?php echo esc_url(rotec_get_page_url('contacto')); ?>">Cotizar ahora</a>
                <a class="button button--ghost" href="<?php echo esc_url(rotec_get_page_url('nosotros')); ?>">Nosotros</a>
            </div>
            <div class="hero__benefits" data-reveal-group>
                <article class="hero__benefit" data-reveal>
                    <strong>Asesoria tecnica</strong>
                    <span>Acompanamiento para especificacion, seleccion de sistema y seguimiento de proyecto.</span>
                </article>
                <article class="hero__benefit" data-reveal>
                    <strong>Cobertura nacional</strong>
                    <span>Atencion comercial desde sucursales estrategicas y soporte para distribuidores.</span>
                </article>
                <article class="hero__benefit" data-reveal>
                    <strong>Soluciones durables</strong>
                    <span>Productos para proteger, decorar y elevar el acabado final del concreto.</span>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section section--surface home-story">
    <div class="container">
        <div class="section-heading section-heading--center" data-reveal>
            <span class="section-kicker">Perfil de marca</span>
            <h2>&iquest;Qui&eacute;nes Somos?</h2>
            <p>Experiencia, fabricacion especializada y cobertura comercial para proyectos de concreto decorativo en distintos contextos y escalas.</p>
        </div>

        <div class="home-story__panel">
            <div class="home-story__visual" data-reveal>
                <div class="home-story__frame">
                    <img
                        src="<?php echo esc_url(get_theme_mod('rotec_about_image', site_url('/wp-content/uploads/2026/03/QUIEN-ES-ROTEC-scaled.png'))); ?>"
                        alt="Quienes somos Rotec"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
            </div>

            <article class="home-story__copy prose-card" data-reveal>
                <span class="section-kicker">Quimica, color y acabado</span>
                <p>Ofrecemos una nueva alternativa en la instalaci&oacute;n de pisos arquitect&oacute;nicos que van desde los acabados cl&aacute;sicos europeos hasta aquellos estilos contempor&aacute;neos, perfectamente adaptables a las zonas residenciales, centros comerciales y grandes desarrollos urbanos conservando la identidad de su entorno.</p>
                <p>Tenemos 24 a&ntilde;os de experiencia embelleciendo al paisaje urbano en todo el territorio nacional, centro y sudam&eacute;rica, adem&aacute;s de ser los primeros en llevar a cabo cursos de capacitaci&oacute;n, contamos con oficina matriz y 5 sucursales.</p>
                <div class="home-story__actions">
                    <a class="button button--primary" href="<?php echo esc_url(rotec_get_page_url('nosotros')); ?>">Conocer la empresa</a>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section--surface advantages-section">
    <div class="container">
        <div class="section-heading advantages-section__heading" data-reveal>
            <h2>Ventajas</h2>
            <p>Ventajas de utilizar Rotec en la aplicaci&oacute;n del concreto estampado y decorativo:</p>
        </div>

        <div class="advantages-grid" data-reveal-group>
            <article class="advantage-card" data-reveal>
                <figure class="advantage-card__media">
                    <img src="<?php echo esc_url(get_theme_mod('rotec_advantage_1_image', site_url('/wp-content/uploads/2026/03/SECO_SEMINARIOS-3-1536x1020-1.jpg'))); ?>" alt="Nueva alternativa de pavimentacion" loading="lazy" decoding="async">
                </figure>
                <div class="advantage-card__body">
                    <h3 class="advantage-card__title">Nueva alternativa de pavimentaci&oacute;n</h3>
                </div>
            </article>

            <article class="advantage-card" data-reveal>
                <figure class="advantage-card__media">
                    <img src="<?php echo esc_url(get_theme_mod('rotec_advantage_2_image', site_url('/wp-content/uploads/2026/03/manos-a-la-obra-sellalast-1-1536x896-1.jpg'))); ?>" alt="Gran variedad de disenos y colores" loading="lazy" decoding="async">
                </figure>
                <div class="advantage-card__body">
                    <h3 class="advantage-card__title">Gran variedad de dise&ntilde;os y colores</h3>
                </div>
            </article>

            <article class="advantage-card" data-reveal>
                <figure class="advantage-card__media">
                    <img src="<?php echo esc_url(get_theme_mod('rotec_advantage_3_image', site_url('/wp-content/uploads/2026/03/SECO_SEMINARIOS-2-1536x1020-1.jpg'))); ?>" alt="Bajo costo de mantenimiento" loading="lazy" decoding="async">
                </figure>
                <div class="advantage-card__body">
                    <h3 class="advantage-card__title">Bajo costo de mantenimiento</h3>
                </div>
            </article>

            <article class="advantage-card" data-reveal>
                <figure class="advantage-card__media">
                    <img src="<?php echo esc_url(get_theme_mod('rotec_advantage_4_image', site_url('/wp-content/uploads/2026/03/SECO_SEMINARIOS-1536x864-1.jpg'))); ?>" alt="Larga duracion" loading="lazy" decoding="async">
                </figure>
                <div class="advantage-card__body">
                    <h3 class="advantage-card__title">Larga duraci&oacute;n</h3>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section section--surface">
    <div class="container">
        <div class="section-heading" data-reveal>
            <span class="section-kicker">Productos</span>
            <h2>Lineas para proteger, decorar y dar mantenimiento al concreto</h2>
            <p>Estos productos se cargan automaticamente desde WooCommerce para mostrar lo mas reciente de la tienda.</p>
        </div>

        <div class="shop-preview-grid" data-reveal-group>
            <?php foreach ($shop_tiles as $tile) : ?>
                <article class="shop-tile" data-reveal>
                    <?php if (! empty($tile['image'])) : ?>
                        <a class="shop-tile__media" href="<?php echo esc_url($tile['url']); ?>">
                            <img src="<?php echo esc_url($tile['image']); ?>" alt="<?php echo esc_attr($tile['title']); ?>">
                        </a>
                    <?php else : ?>
                        <a class="shop-tile__media shop-tile__media--placeholder" href="<?php echo esc_url($tile['url']); ?>" aria-label="<?php echo esc_attr($tile['title']); ?>"></a>
                    <?php endif; ?>
                    <div class="shop-tile__body">
                        <h3><a href="<?php echo esc_url($tile['url']); ?>"><?php echo esc_html($tile['title']); ?></a></h3>
                        <a class="text-link" href="<?php echo esc_url($tile['url']); ?>">Explorar</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="shop-preview-actions" data-reveal>
            <a class="button button--primary" href="<?php echo esc_url($shop_url); ?>">Ir a la tienda</a>
        </div>
    </div>
</section>

<section class="section section--intro">
    <div class="container split-intro">
        <div class="split-intro__copy" data-reveal>
            <span class="section-kicker">Soluciones integrales</span>
            <h2>Productos quimicos y revestimientos para lograr superficies durables, funcionales y visualmente atractivas.</h2>
            <p>Rotec acompana a constructores, arquitectos, aplicadores y distribuidores con sistemas para sellar, proteger, decorar y elevar la presentacion del concreto.</p>
            <div class="split-intro__highlights">
                <span>Acabados decorativos</span>
                <span>Asesoria para especificacion</span>
                <span>Cobertura comercial nacional</span>
            </div>
        </div>

        <div class="stats-grid" data-reveal-group>
            <article class="stat-card stat-card--primary" data-reveal>
                <span class="stat-card__eyebrow">Recubrimientos</span>
                <strong>Soluciones para pisos, fachadas, terrazas, accesos y superficies decorativas.</strong>
                <p>Productos pensados para proteger el concreto, dar color y mejorar la lectura final de cada proyecto.</p>
            </article>
            <article class="stat-card stat-card--secondary stat-card--support" data-reveal>
                <span class="stat-card__eyebrow">Soporte tecnico</span>
                <strong>Seleccion del sistema adecuado</strong>
                <p>Orientacion segun el tipo de obra, superficie y acabado requerido.</p>
            </article>
            <article class="stat-card stat-card--secondary stat-card--coverage" data-reveal>
                <span class="stat-card__eyebrow">Cobertura</span>
                <strong>Atencion comercial desde puntos estrategicos</strong>
                <p>Seguimiento para distribuidores, constructoras y desarrollos en distintos puntos de Mexico.</p>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-heading" data-reveal>
            <span class="section-kicker">Locaciones</span>
            <h2>Locaciones destacadas con mapa profesional</h2>
            <p>Consulta las sucursales destacadas de Rotec, identifica la direccion mas conveniente y abre la ruta directamente en Google Maps.</p>
        </div>

        <div class="locations-layout">
            <div class="locations-panel" data-reveal>
                <div class="locations-search">
                    <label class="locations-search__field" for="locations-search-home">
                        <span>Buscar tu ciudad</span>
                        <input
                            id="locations-search-home"
                            class="locations-search__input"
                            type="search"
                            placeholder="Ej. Cancun, Leon, Veracruz"
                            autocomplete="off"
                            data-location-search
                        >
                    </label>
                    <p class="locations-search__status" data-location-search-status><?php echo esc_html((string) count($locations)); ?> sucursales</p>
                </div>

                <div class="locations-list" data-reveal-group>
                    <?php foreach ($locations as $index => $location) : ?>
                        <?php $data = rotec_get_location_data($location); ?>
                        <article class="location-card<?php echo 0 === $index ? ' is-active' : ''; ?>" data-location-card data-reveal>
                            <button
                                type="button"
                                class="location-card__select"
                                data-location-trigger
                                data-lat="<?php echo esc_attr($data['latitude']); ?>"
                                data-lng="<?php echo esc_attr($data['longitude']); ?>"
                                data-title="<?php echo esc_attr($data['title']); ?>"
                                data-subtitle="<?php echo esc_attr($data['city']); ?>"
                                data-badge="<?php echo esc_attr($data['badge']); ?>"
                                data-address="<?php echo esc_attr($data['address']); ?>"
                                data-phone="<?php echo esc_attr($data['phone']); ?>"
                                data-phone-href="<?php echo esc_attr($data['phone_href']); ?>"
                                data-email="<?php echo esc_attr($data['email']); ?>"
                                data-embed="<?php echo esc_url($data['embed_url']); ?>"
                                data-hours="<?php echo esc_attr($data['hours']); ?>"
                                data-route="<?php echo esc_url($data['directions_url']); ?>"
                            >
                                <span class="location-card__badge"><?php echo esc_html($data['badge']); ?></span>
                                <h3><?php echo esc_html($data['title']); ?></h3>
                                <p><?php echo esc_html($data['excerpt']); ?></p>
                                <ul>
                                    <li><?php echo esc_html($data['address']); ?></li>
                                    <li><?php echo esc_html($data['city']); ?></li>
                                    <li><?php echo esc_html($data['hours']); ?></li>
                                </ul>
                            </button>
                            <div class="location-card__actions">
                                <a href="tel:<?php echo esc_attr($data['phone_href']); ?>"><?php echo esc_html($data['phone']); ?></a>
                                <a href="mailto:<?php echo esc_attr($data['email']); ?>"><?php echo esc_html($data['email']); ?></a>
                                <a href="<?php echo esc_url($data['directions_url']); ?>" target="_blank" rel="noopener">Como llegar</a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <p class="locations-empty" hidden data-location-empty>No encontramos una sucursal con ese criterio.</p>
            </div>

            <div class="map-shell" data-reveal>
                <div class="map-shell__header">
                    <span class="section-kicker">Mapa de sucursales</span>
                    <h3 data-location-map-title><?php echo esc_html($default_location['title'] ?? 'Rotec'); ?></h3>
                    <p class="map-shell__intro">Visualiza todas las sucursales destacadas en el mapa y selecciona una sede para consultar sus datos comerciales.</p>
                    <div class="map-shell__meta">
                        <span class="map-shell__location-tag" data-location-map-badge><?php echo esc_html($default_location['badge'] ?? 'Locacion destacada'); ?></span>
                        <p data-location-map-subtitle><?php echo esc_html($default_location['city'] ?? 'Cobertura nacional'); ?></p>
                    </div>
                </div>

                <div class="map-shell__frame">
                    <div class="location-map-canvas" data-location-map-canvas aria-label="Mapa de sucursales Rotec"></div>
                </div>

                <div class="map-shell__details">
                    <article class="map-detail map-detail--address">
                        <span>Direccion</span>
                        <strong data-location-map-address><?php echo esc_html($default_location['address'] ?? ''); ?></strong>
                    </article>
                    <article class="map-detail">
                        <span>Telefono</span>
                        <a href="tel:<?php echo esc_attr($default_location['phone_href'] ?? ''); ?>" data-location-map-phone-link>
                            <strong data-location-map-phone><?php echo esc_html($default_location['phone'] ?? ''); ?></strong>
                        </a>
                    </article>
                    <article class="map-detail">
                        <span>Correo</span>
                        <a href="mailto:<?php echo esc_attr($default_location['email'] ?? ''); ?>" data-location-map-email-link>
                            <strong data-location-map-email><?php echo esc_html($default_location['email'] ?? ''); ?></strong>
                        </a>
                    </article>
                    <article class="map-detail">
                        <span>Atencion</span>
                        <strong data-location-map-hours><?php echo esc_html($default_location['hours'] ?? ''); ?></strong>
                    </article>
                </div>

                <div class="map-shell__actions">
                    <a
                        class="button button--primary"
                        href="<?php echo esc_url($default_location['directions_url'] ?? 'https://www.google.com/maps'); ?>"
                        target="_blank"
                        rel="noopener"
                        data-location-route
                    >Abrir en Google Maps</a>
                    <a
                        class="button button--ghost"
                        href="tel:<?php echo esc_attr($default_location['phone_href'] ?? ''); ?>"
                        data-location-map-phone-action
                    >Llamar a la sucursal</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section--gallery">
    <div class="container">
        <div class="section-heading" data-reveal>
            <span class="section-kicker">Trabajos realizados</span>
            <h2>Galer&iacute;a de proyectos aplicados</h2>
            <p>Administra esta galeria desde el menu lateral de WordPress en "Trabajos realizados" y carga las fotos desde Medios.</p>
        </div>

        <div class="bento-grid bento-grid--symmetric bento-gallery" data-reveal>
            <?php if (! empty($gallery_media_items)) : ?>
                <?php foreach ($gallery_media_items as $index => $media_item) : ?>
                    <?php
                    $image_html = wp_get_attachment_image(
                        (int) $media_item['image_id'],
                        'large',
                        false,
                        [
                            'loading'  => 'lazy',
                            'decoding' => 'async',
                            'alt'      => (string) ($media_item['alt'] ?? ''),
                        ]
                    );
                    ?>
                    <button
                        type="button"
                        class="bento-item bento-gallery__item<?php echo $image_html === '' ? ' bento-item--placeholder' : ''; ?>"
                        <?php echo $index >= 10 ? 'style="display: none;" data-gallery-hidden="true"' : ''; ?>
                        data-gallery-lightbox-item
                        data-gallery-src="<?php echo esc_url((string) ($media_item['full_url'] ?? '')); ?>"
                        data-gallery-alt="<?php echo esc_attr((string) ($media_item['alt'] ?? '')); ?>"
                        data-gallery-index="<?php echo esc_attr((string) $index); ?>"
                        aria-label="<?php echo esc_attr('Ver imagen: ' . (string) ($media_item['alt'] ?? 'Trabajo realizado')); ?>"
                    >
                        <?php if ($image_html !== '') : ?>
                            <span class="bento-item__media"><?php echo $image_html; ?></span>
                            <span class="bento-gallery__zoom" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                            </span>
                        <?php else : ?>
                            <span class="bento-item__media bento-item__media--placeholder"></span>
                        <?php endif; ?>
                    </button>
                <?php endforeach; ?>
            <?php else : ?>
                <?php for ($fi = 0; $fi < 8; $fi++) : ?>
                    <div class="bento-item bento-item--placeholder">
                        <span class="bento-item__media bento-item__media--placeholder"></span>
                    </div>
                <?php endfor; ?>
            <?php endif; ?>
        </div>

        <?php if (count($gallery_media_items) > 10) : ?>
            <div class="section-actions section-actions--center">
                <button type="button" class="button button--primary" id="rotec-load-more-btn">
                    Ver m&aacute;s trabajos
                </button>
            </div>
            <script>
            document.addEventListener("DOMContentLoaded", function() {
                var btn = document.getElementById('rotec-load-more-btn');
                if (btn) {
                    btn.addEventListener('click', function() {
                        var hiddenItems = document.querySelectorAll('[data-gallery-hidden="true"]');
                        hiddenItems.forEach(function(el) {
                            el.style.display = '';
                            el.removeAttribute('data-gallery-hidden');
                        });
                        btn.style.display = 'none';
                    });
                }
            });
            </script>
        <?php endif; ?>
    </div>
</section>

<?php if (! empty($gallery_media_items)) : ?>
    <div class="gallery-lightbox" hidden data-gallery-lightbox-modal>
        <button class="gallery-lightbox__backdrop" type="button" aria-label="Cerrar galeria" data-gallery-lightbox-close></button>
        <div class="gallery-lightbox__dialog" role="dialog" aria-modal="true" aria-label="Galeria de trabajos realizados" tabindex="-1">
            <button class="gallery-lightbox__close" type="button" aria-label="Cerrar" data-gallery-lightbox-close>&times;</button>
            <button class="gallery-lightbox__nav gallery-lightbox__nav--prev" type="button" aria-label="Imagen anterior" data-gallery-lightbox-prev>&lsaquo;</button>
            <img src="" alt="" data-gallery-lightbox-image>
            <button class="gallery-lightbox__nav gallery-lightbox__nav--next" type="button" aria-label="Imagen siguiente" data-gallery-lightbox-next>&rsaquo;</button>
        </div>
    </div>
<?php endif; ?>

<section class="section section--cta">
    <div class="container contact-layout">
        <div class="cta-panel" data-reveal>
            <span class="section-kicker">Solicita informacion</span>
            <h2>Recibe acompanamiento para cotizar, especificar o distribuir productos Rotec</h2>
            <ul class="cta-panel__list">
                <li>Cotizacion para obra residencial o comercial</li>
                <li>Atencion a distribuidores y puntos de venta</li>
                <li>Recomendacion de sistema segun tipo de superficie</li>
            </ul>
        </div>

        <div data-reveal>
            <?php echo rotec_render_contact_form([
                'context'     => 'home',
                'title'       => 'Solicita cotizacion o asesoria',
                'description' => 'Atendemos proyectos nuevos, remodelaciones, desarrollos comerciales y requerimientos de distribuidores con seguimiento personalizado.'
            ]); ?>
        </div>
    </div>
</section>

<?php
wp_reset_postdata();
get_footer();
