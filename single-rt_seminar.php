<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();

    $seminar          = rotec_get_seminar_data(get_post());
    $payment_defaults = rotec_get_seminar_payment_defaults();
    $payment_accounts = rotec_get_seminar_payment_accounts();
    $topics           = rotec_get_seminar_topics();
    $content_html     = trim((string) apply_filters('the_content', (string) get_the_content()));
    $location_title   = (string) ($seminar['venue'] !== '' ? $seminar['venue'] : ($seminar['city'] !== '' ? $seminar['city'] : $seminar['title']));
    $location_line    = trim(
        implode(
            ' ',
            array_filter(
                [
                    (string) ($seminar['address'] ?? ''),
                    (string) ($seminar['city'] ?? ''),
                ]
            )
        )
    );
    $payment_copy     = (string) ($seminar['payment_details'] !== '' ? $seminar['payment_details'] : $payment_defaults['intro']);

    rotec_render_page_hero(get_the_title(), (string) ($seminar['summary'] ?? ''), 'page-hero--seminars', (string) ($seminar['hero_image'] ?? ''));
    ?>

    <section class="section">
        <div class="container seminar-detail-grid">
            <article class="seminar-detail-card seminar-detail-card--overview" data-reveal>
                <span class="section-kicker">Detalles del evento</span>
                <h2><?php echo esc_html((string) $seminar['title']); ?></h2>
                <p>Reserva tu lugar y revisa toda la información comercial, operativa y de ubicación del seminario.</p>

                <dl class="seminar-detail-list">
                    <div>
                        <dt>Fecha</dt>
                        <dd><?php echo esc_html((string) $seminar['date_label']); ?></dd>
                    </div>
                    <?php if (! empty($seminar['schedule'])) : ?>
                        <div>
                            <dt>Horario</dt>
                            <dd><?php echo esc_html((string) $seminar['schedule']); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if (! empty($seminar['city'])) : ?>
                        <div>
                            <dt>Ciudad</dt>
                            <dd><?php echo esc_html((string) $seminar['city']); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if (! empty($seminar['venue'])) : ?>
                        <div>
                            <dt>Sede</dt>
                            <dd><?php echo esc_html((string) $seminar['venue']); ?></dd>
                        </div>
                    <?php endif; ?>
                    <?php if (! empty($seminar['address'])) : ?>
                        <div>
                            <dt>Dirección</dt>
                            <dd><?php echo esc_html((string) $seminar['address']); ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>

                <div class="seminar-detail-card__actions">
                    <a class="button button--primary" href="#registro"><?php echo esc_html((string) $seminar['cta_label']); ?></a>
                    <a class="button button--ghost" href="<?php echo esc_url((string) $seminar['directions_url']); ?>" target="_blank" rel="noopener">Abrir en Google Maps</a>
                </div>
            </article>

            <aside class="seminar-detail-card seminar-detail-card--investment" data-reveal>
                <span class="section-kicker">Inversión</span>
                <h3><?php echo esc_html((string) $seminar['price']); ?></h3>
                <p><?php echo esc_html((string) $seminar['price_note']); ?></p>

                <ul class="seminar-checklist">
                    <li>Técnica, teoría y práctica en un solo espacio.</li>
                    <li>Tips comerciales y lectura de mercado.</li>
                    <li>Seguimiento para aplicadores, distribuidores y representantes.</li>
                </ul>

                <div class="seminar-detail-card__note">
                    <?php echo esc_html((string) $seminar['registration_note']); ?>
                </div>
            </aside>
        </div>
    </section>

    <section class="section section--surface">
        <div class="container seminar-content-layout">
            <article class="prose-card" data-reveal>
                <span class="section-kicker">Programa</span>
                <h2>Qué cubre este seminario</h2>
                <?php if ($content_html !== '') : ?>
                    <?php echo $content_html; ?>
                <?php else : ?>
                    <p>Este seminario está enfocado en compartir criterios técnicos, práctica en campo y herramientas comerciales para que puedas ejecutar y vender concretos decorativos con mayor seguridad.</p>
                <?php endif; ?>

                <div class="seminar-topic-stack">
                    <?php foreach ($topics as $topic) : ?>
                        <article class="seminar-topic-stack__item">
                            <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
                            <p><?php echo esc_html($topic); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </article>

            <div class="seminar-map-card" data-reveal>
                <div class="seminar-map-card__header">
                    <span class="section-kicker">Ubicación</span>
                    <h3><?php echo esc_html($location_title); ?></h3>
                    <?php if ($location_line !== '') : ?>
                        <p><?php echo esc_html($location_line); ?></p>
                    <?php endif; ?>
                </div>
                <div class="seminar-map-card__frame">
                    <iframe
                        src="<?php echo esc_url((string) $seminar['embed_url']); ?>"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="<?php echo esc_attr('Mapa del seminario ' . (string) $seminar['title']); ?>"
                    ></iframe>
                </div>
                <a class="button button--ghost" href="<?php echo esc_url((string) $seminar['directions_url']); ?>" target="_blank" rel="noopener">Cómo llegar</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-heading" data-reveal>
                <span class="section-kicker">Pago y registro</span>
                <h2><?php echo esc_html((string) $payment_defaults['heading']); ?></h2>
                <?php echo wpautop(esc_html($payment_copy)); ?>
            </div>

            <div class="seminar-bank-grid" data-reveal-group>
                <?php foreach ($payment_accounts as $account) : ?>
                    <article class="seminar-bank-card" data-reveal>
                        <span class="seminar-bank-card__bank"><?php echo esc_html((string) $account['bank']); ?></span>
                        <?php foreach ((array) ($account['accounts'] ?? []) as $line) : ?>
                            <strong><?php echo esc_html((string) $line); ?></strong>
                        <?php endforeach; ?>
                        <p><?php echo esc_html((string) ($account['holder'] ?? '')); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section--cta">
        <div class="container seminar-registration-layout">
            <div class="cta-panel" data-reveal>
                <span class="section-kicker">Inscripción</span>
                <h2>Completa tu registro para apartar tu lugar</h2>
                <p><?php echo esc_html((string) $seminar['registration_note']); ?></p>
                <ul class="cta-panel__list">
                    <li>Selección del seminario ya precargada.</li>
                    <li>Adjunta tu ficha de depósito si ya realizaste el pago.</li>
                    <li>El equipo de Rotec dará seguimiento a tu registro por correo o teléfono.</li>
                </ul>
            </div>

            <div data-reveal>
                <?php echo rotec_render_seminar_form(get_post()); ?>
            </div>
        </div>
    </section>
<?php endwhile; ?>

<?php get_footer(); ?>
