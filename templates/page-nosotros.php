<?php
declare(strict_types=1);
/*
Template Name: Rotec Nosotros
*/

if (! defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $intro             = rotec_get_page_intro(get_post());
    $featured_image_id = has_post_thumbnail() ? (int) get_post_thumbnail_id() : 0;
    $image_url         = $featured_image_id > 0 ? wp_get_attachment_image_url($featured_image_id, 'full') : '';
    
    // Fallback if no image is set for Hero
    if (empty($image_url)) {
        $image_url = get_template_directory_uri() . '/assets/vendor/leaflet/images/layers.png'; 
    }

    $locations         = rotec_get_featured_locations(-1);
    $default_location  = ! empty($locations) ? rotec_get_location_data($locations[0]) : [];
    $raw_gallery_ids   = (string) get_post_meta((int) get_the_ID(), 'nosotros_gallery_image_ids', true);
    $gallery_ids       = array_values(
        array_unique(
            array_filter(
                array_map(
                    'absint',
                    preg_split('/[\s,]+/', $raw_gallery_ids) ?: []
                )
            )
        )
    );
    $gallery_media_items = [];
    $max_gallery_items   = 30;

    foreach ($gallery_ids as $gallery_id) {
        $full_url = wp_get_attachment_image_url((int) $gallery_id, 'full');
        $alt_text = trim((string) get_post_meta((int) $gallery_id, '_wp_attachment_image_alt', true));

        if (! is_string($full_url) || $full_url === '') {
            continue;
        }

        $gallery_media_items[] = [
            'image_id' => (int) $gallery_id,
            'full_url' => $full_url,
            'alt'      => $alt_text !== '' ? $alt_text : 'Obra Rotec',
        ];

        if (count($gallery_media_items) >= $max_gallery_items) {
            break;
        }
    }

    $logo_id           = (int) get_theme_mod('custom_logo');
    $logo_html         = $logo_id > 0
        ? wp_get_attachment_image($logo_id, 'full', false, ['loading' => 'lazy', 'decoding' => 'async', 'style' => 'width:min(220px,100%);height:auto;'])
        : '';
    $story_image_id    = $featured_image_id > 0 ? $featured_image_id : (int) ($gallery_media_items[0]['image_id'] ?? 0);
    $detail_image_id   = (int) ($gallery_media_items[1]['image_id'] ?? $story_image_id);
    $quality_image_id  = (int) ($gallery_media_items[2]['image_id'] ?? $detail_image_id);
    $office_count      = count($locations);
    $story_tags        = [
        'Acabados clasicos europeos',
        'Estilos contemporaneos',
        'Zonas residenciales',
        'Desarrollos urbanos',
    ];
    $story_stats       = [
        [
            'value' => '1999',
            'label' => 'Inicio de operaciones',
        ],
        [
            'value' => 'Internacional',
            'label' => 'Fabricacion y revestimientos especializados',
        ],
        [
            'value' => $office_count > 0 ? sprintf('%02d', $office_count) : 'Cobertura',
            'label' => $office_count > 0 ? 'Oficinas destacadas' : 'Atencion comercial',
        ],
    ];
    $quality_points    = [
        [
            'title' => 'Pruebas ASTM de abrasion',
            'text'  => 'Evaluacion de resistencia y desempeno para superficies de alto uso.',
            'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        ],
        [
            'title' => 'Color estable frente a rayos ultravioleta',
            'text'  => 'Formulaciones pensadas para conservar la apariencia del acabado por mas tiempo.',
            'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>',
        ],
        [
            'title' => 'Controles de calidad en toda la produccion',
            'text'  => 'Revision constante para mantener consistencia en cada lote fabricado.',
            'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        ],
    ];
    $coverage_countries = 'Mexico, Estados Unidos, Argentina, Panama, Brasil, Costa Rica y El Salvador';

    rotec_render_page_hero(get_the_title(), $intro, 'page-hero--about', (string) $image_url);
    ?>

    <section class="section about-story">
        <div class="container about-story__shell split-intro">
            <div class="about-story__content" data-reveal>
                <div class="section-heading">
                    <span class="section-kicker">Nuestra Historia</span>
                    <h2>Somos una empresa internacional que inicio operaciones en el ano 1999.</h2>
                </div>
                
                <p class="about-story__lead">Nuestra principal actividad es la fabricacion de productos quimicos y revestimientos para la decoracion del concreto; ofreciendo una nueva alternativa en la instalacion de pisos arquitectonicos.</p>
                
                <div class="prose">
                    <p>Las soluciones Rotec se adaptan a zonas residenciales, centros comerciales y grandes desarrollos urbanos, conservando la identidad de su entorno y elevando la presencia visual del concreto decorativo.</p>
                </div>

                <div class="about-story__tags">
                    <?php foreach ($story_tags as $story_tag) : ?>
                        <span><?php echo esc_html($story_tag); ?></span>
                    <?php endforeach; ?>
                </div>

                <div class="about-story__stats">
                    <?php foreach ($story_stats as $story_stat) : ?>
                        <article class="about-story__stat">
                            <strong><?php echo esc_html($story_stat['value']); ?></strong>
                            <span><?php echo esc_html($story_stat['label']); ?></span>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="about-story__actions">
                    <a class="button button--primary" href="<?php echo esc_url(rotec_get_page_url('contacto')); ?>">Inicia tu proyecto</a>
                </div>
            </div>

            <div class="about-story__visual" data-reveal>
                <div class="about-story__frame about-story__frame--primary">
                    <?php if ($story_image_id > 0) : ?>
                        <?php echo wp_get_attachment_image($story_image_id, 'large', false, ['loading' => 'lazy', 'decoding' => 'async', 'alt' => 'Historia Rotec']); ?>
                    <?php else : ?>
                        <div class="media-placeholder media-placeholder--portrait"></div>
                    <?php endif; ?>
                </div>

                <div class="about-story__stamp">
                    <strong>Excelencia desde 1999</strong>
                    <span>Innovando en revestimientos arquitectonicos.</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section dark-band about-promise">
        <div class="container about-promise__panel" data-reveal>
            <div class="about-promise__brand">
                <?php if ($logo_html !== '') : ?>
                    <div class="brand-logo--inverted"><?php echo $logo_html; ?></div>
                <?php endif; ?>
            </div>

            <div class="about-promise__copy">
                <h2>Rotec le proporciona al concreto un acabado de piedra, ladrillo, laja o granito.</h2>
                <p>&iquest;Te gustaria conocer mas acerca de nuestros productos? Nuestro equipo esta listo para asesorarte en tu proxima obra.</p>
            </div>

            <div class="about-promise__actions">
                <a class="button button--primary" href="<?php echo esc_url(rotec_get_page_url('contacto')); ?>">Hablemos de tu obra</a>
            </div>
        </div>
    </section>

    <section class="section section--surface about-quality">
        <div class="container about-quality__shell split-intro">
            <div class="about-quality__content" data-reveal>
                <div class="section-heading">
                    <span class="section-kicker">Nuestra Garantia</span>
                    <h2>Laboratorios internacionales avalan nuestros procesos.</h2>
                </div>
                
                <p class="about-quality__lead">Para asegurar la constante calidad de nuestros productos, laboratorios internacionales avalan cada formula, proceso y control aplicado en produccion.</p>

                <div class="about-quality__list">
                    <?php foreach ($quality_points as $quality_point) : ?>
                        <article class="about-quality__item">
                            <div class="about-quality__icon">
                                <?php echo $quality_point['icon']; ?>
                            </div>
                            <div class="about-quality__item-body">
                                <strong><?php echo esc_html($quality_point['title']); ?></strong>
                                <p><?php echo esc_html($quality_point['text']); ?></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div class="about-quality__actions">
                    <p class="about-quality__footnote">Nuestros productos han contribuido al embellecimiento de obras en <?php echo esc_html($coverage_countries); ?>.</p>
                    <a class="button button--primary" href="<?php echo esc_url(rotec_get_page_url('contacto')); ?>">Solicita una muestra</a>
                </div>
            </div>

            <div class="about-quality__visual" data-reveal>
                <div class="about-quality__media">
                    <?php if ($quality_image_id > 0) : ?>
                        <?php echo wp_get_attachment_image($quality_image_id, 'large', false, ['loading' => 'lazy', 'decoding' => 'async', 'alt' => 'Garantia Rotec']); ?>
                    <?php else : ?>
                        <div class="media-placeholder media-placeholder--portrait"></div>
                    <?php endif; ?>
                </div>

                <div class="about-quality__badge">
                    <span>Certificados por</span>
                    <strong>ASTM International</strong>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--gallery about-gallery">
        <div class="container">
            <div class="about-gallery__hero" data-reveal>
                <div class="section-heading">
                    <span class="section-kicker">Algunas de nuestras obras</span>
                    <h2>Galeria bento de proyectos</h2>
                    <p>Selecciona imagenes distintas desde la Biblioteca de Medios y esta seccion construye automaticamente una reticula mas expresiva para presentar las obras.</p>
                </div>

                <aside class="about-gallery__note">
                    <strong>Editable desde Medios</strong>
                    <p>La galeria de esta pagina es independiente del home, para que puedas mostrar referencias distintas en Nosotros.</p>
                </aside>
            </div>

            <div class="about-gallery__frame" data-reveal>
                <div class="bento-gallery" id="nosotros-bento-gallery" data-version="1.2.1">
                    <?php if (! empty($gallery_media_items)) : ?>
                        <?php foreach ($gallery_media_items as $index => $media_item) : ?>
                            <?php
                            $image_html    = wp_get_attachment_image(
                                (int) $media_item['image_id'],
                                'large',
                                false,
                                [
                                    'loading'  => 'lazy',
                                    'decoding' => 'async',
                                    'alt'      => (string) ($media_item['alt'] ?? ''),
                                ]
                            );
                            $project_title = (string) ($media_item['alt'] ?? '') !== '' ? (string) $media_item['alt'] : 'Aplicacion Rotec';
                            ?>
                            <button
                                type="button"
                                class="bento-item<?php echo $image_html === '' ? ' bento-item--placeholder' : ''; ?>"
                                <?php echo $index >= 10 ? 'style="display: none;" data-gallery-hidden="true"' : ''; ?>
                                data-gallery-lightbox-item
                                data-gallery-src="<?php echo esc_url((string) ($media_item['full_url'] ?? '')); ?>"
                                data-gallery-alt="<?php echo esc_attr((string) ($media_item['alt'] ?? '')); ?>"
                                data-gallery-index="<?php echo esc_attr((string) $index); ?>"
                                aria-label="<?php echo esc_attr('Ver imagen: ' . $project_title); ?>"
                            >
                                <?php if ($image_html !== '') : ?>
                                    <span class="bento-item__media"><?php echo $image_html; ?></span>
                                    <span class="bento-item__overlay">
                                        <span>Obra <?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                                        <strong><?php echo esc_html($project_title); ?></strong>
                                    </span>
                                    <span class="bento-gallery__zoom" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                                    </span>
                                <?php else : ?>
                                    <span class="bento-item__media bento-item__media--placeholder"></span>
                                <?php endif; ?>
                            </button>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <?php for ($fi = 0; $fi < 10; $fi++) : ?>
                            <div class="bento-item bento-item--placeholder about-gallery__placeholder">
                                <span class="bento-item__media bento-item__media--placeholder"></span>
                            </div>
                        <?php endfor; ?>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (count($gallery_media_items) > 10) : ?>
                <div class="about-gallery__actions">
                    <button type="button" class="button button--primary" id="rotec-load-more-btn-nosotros">
                        Ver m&aacute;s obras
                    </button>
                </div>
                <script>
                document.addEventListener("DOMContentLoaded", function() {
                    var btn = document.getElementById('rotec-load-more-btn-nosotros');
                    var grid = document.getElementById('nosotros-bento-gallery');
                    if (btn && grid) {
                        btn.addEventListener('click', function() {
                            var hiddenItems = grid.querySelectorAll('[data-gallery-hidden="true"]');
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
            <div class="gallery-lightbox__dialog" role="dialog" aria-modal="true" aria-label="Galeria de obras Rotec" tabindex="-1">
                <button class="gallery-lightbox__close" type="button" aria-label="Cerrar" data-gallery-lightbox-close>&times;</button>
                <button class="gallery-lightbox__nav gallery-lightbox__nav--prev" type="button" aria-label="Imagen anterior" data-gallery-lightbox-prev>&lsaquo;</button>
                <img src="" alt="" data-gallery-lightbox-image>
                <button class="gallery-lightbox__nav gallery-lightbox__nav--next" type="button" aria-label="Imagen siguiente" data-gallery-lightbox-next>&rsaquo;</button>
            </div>
        </div>
    <?php endif; ?>

    <section class="section section--surface about-offices">
        <div class="container">
            <div class="about-offices__intro" data-reveal>
                <div class="section-heading">
                    <span class="section-kicker">Nuestras oficinas</span>
                    <h2>Nuestras oficinas</h2>
                    <p>En cada una de nuestras ubicaciones, nos esforzamos por brindar un excelente servicio y satisfacer las necesidades de nuestros clientes. Esperamos recibirte en cualquiera de nuestras oficinas para atenderte personalmente y ofrecerte soluciones adaptadas a tus requerimientos.</p>
                </div>

                <div class="about-offices__stats">
                    <article>
                        <strong><?php echo esc_html($office_count > 0 ? sprintf('%02d', $office_count) : '00'); ?></strong>
                        <span>Ubicaciones destacadas</span>
                    </article>
                    <article>
                        <strong>Atencion personal</strong>
                        <span>Servicio cercano y soluciones adaptadas a cada proyecto.</span>
                    </article>
                    <article>
                        <strong>Google Maps</strong>
                        <span>Ruta directa, telefono, correo y datos actualizados por sucursal.</span>
                    </article>
                </div>
            </div>

            <?php if (! empty($locations)) : ?>
                <div class="locations-layout about-offices__layout">
                    <div class="locations-panel about-offices__panel" data-reveal>
                        <div class="locations-search about-offices__search">
                            <label class="locations-search__field" for="locations-search-nosotros">
                                <span>Buscar tu ciudad</span>
                                <input
                                    id="locations-search-nosotros"
                                    class="locations-search__input"
                                    type="search"
                                    placeholder="Ej. Cancun, Leon, Veracruz"
                                    autocomplete="off"
                                    data-location-search
                                >
                            </label>
                            <p class="locations-search__status" data-location-search-status><?php echo esc_html((string) $office_count); ?> sucursales</p>
                        </div>

                        <div class="locations-list" data-reveal-group>
                            <?php foreach ($locations as $index => $location) : ?>
                                <?php $data = rotec_get_location_data($location); ?>
                                <article class="location-card<?php echo 0 === $index ? ' is-active' : ''; ?> about-office-card" data-location-card data-reveal>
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
                                        <div class="about-office-card__top">
                                            <span class="location-card__badge"><?php echo esc_html($data['badge']); ?></span>
                                            <span class="about-office-card__index"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                                        </div>
                                        <h3><?php echo esc_html($data['title']); ?></h3>
                                        <p><?php echo esc_html($data['address']); ?></p>
                                        <ul>
                                            <li><?php echo esc_html($data['city']); ?></li>
                                            <li><?php echo esc_html($data['hours']); ?></li>
                                        </ul>
                                    </button>
                                    <div class="location-card__actions">
                                        <a href="tel:<?php echo esc_attr($data['phone_href']); ?>"><?php echo esc_html($data['phone']); ?></a>
                                        <a href="<?php echo esc_url($data['directions_url']); ?>" target="_blank" rel="noopener">Ruta</a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <p class="locations-empty" hidden data-location-empty>No encontramos una sucursal con ese criterio.</p>
                    </div>

                    <div class="map-shell about-offices__map" data-reveal>
                        <div class="map-shell__header">
                            <span class="section-kicker">Mapa de sucursales</span>
                            <h3 data-location-map-title><?php echo esc_html($default_location['title'] ?? 'Rotec'); ?></h3>
                            <p class="map-shell__intro">Consulta la cobertura de Rotec y cambia de sucursal para revisar telefono, correo y direccion.</p>
                            <div class="map-shell__meta">
                                <span class="map-shell__location-tag" data-location-map-badge><?php echo esc_html($default_location['badge'] ?? 'Locacion destacada'); ?></span>
                                <p data-location-map-subtitle><?php echo esc_html($default_location['city'] ?? 'Mexico'); ?></p>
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
            <?php else : ?>
                <div class="prose" data-reveal>
                    <p>No hay sucursales destacadas configuradas. Puedes crearlas desde el menu de Locaciones en el administrador.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endwhile; ?>

<?php
wp_reset_postdata();
get_footer();
