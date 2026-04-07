<?php
declare(strict_types=1);
/*
Template Name: Rotec Contacto
*/

if (! defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();
    $intro            = rotec_get_page_intro(get_post());
    $image_url        = has_post_thumbnail() ? wp_get_attachment_image_url((int) get_post_thumbnail_id(), 'full') : '';
    $locations        = rotec_get_featured_locations(-1);
    $default_location = ! empty($locations) ? rotec_get_location_data($locations[0]) : [];

    rotec_render_page_hero(get_the_title(), $intro, 'page-hero--contact', (string) $image_url);
    ?>

    <section class="section">
        <div class="container contact-layout">
            <div class="contact-copy" data-reveal>
                <span class="section-kicker">Atencion comercial</span>
                <h2>Solicita cotizacion, asesoria tecnica o informacion comercial</h2>
                <div class="prose">
                    <?php the_content(); ?>
                </div>

                <div class="contact-points">
                    <article>
                        <strong>Email principal</strong>
                        <a href="mailto:<?php echo esc_attr(rotec_get_primary_email()); ?>"><?php echo esc_html(rotec_get_primary_email()); ?></a>
                    </article>
                    <article>
                        <strong>Telefono</strong>
                        <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9\+]/', '', rotec_get_primary_phone())); ?>"><?php echo esc_html(rotec_get_primary_phone()); ?></a>
                    </article>
                    <article>
                        <strong>Cobertura nacional</strong>
                        <span>Atencion para proyectos, distribuidores y seguimiento comercial.</span>
                    </article>
                </div>
            </div>

            <div data-reveal>
                <?php echo rotec_render_contact_form(['context' => 'contacto', 'title' => 'Habla con el equipo Rotec', 'button_text' => 'Enviar solicitud']); ?>
            </div>
        </div>
    </section>

    <section class="section section--surface">
        <div class="container">
            <div class="section-heading" data-reveal>
                <span class="section-kicker">Google Maps</span>
                <h2>Direcciones de los locales destacados</h2>
                <p>Selecciona la sucursal mas conveniente para visualizar la ubicacion y abrir la ruta directamente en Google Maps.</p>
            </div>

            <div class="locations-layout">
                <div class="locations-panel" data-reveal>
                    <div class="locations-search">
                        <label class="locations-search__field" for="locations-search-contacto">
                            <span>Buscar tu ciudad</span>
                            <input
                                id="locations-search-contacto"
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

                <div class="map-shell" data-reveal>
                    <div class="map-shell__header">
                        <span class="section-kicker">Mapa de sucursales</span>
                        <h3 data-location-map-title><?php echo esc_html($default_location['title'] ?? 'Rotec'); ?></h3>
                        <p class="map-shell__intro">Consulta la cobertura destacada de Rotec y cambia de sucursal para revisar telefono, correo y direccion.</p>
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
        </div>
    </section>
<?php endwhile; ?>

<?php get_footer(); ?>
