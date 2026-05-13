<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

get_header();

global $wp_query;

$intro             = rotec_get_seminar_intro_content();
$topics            = rotec_get_seminar_topics();
$topic_titles      = ['Fundamentos', 'Aplicación', 'Muestras', 'Marketing', 'Precios'];
$seminars          = [];
$hero_image        = '';
$spotlight_index   = 0;
$city_names        = [];
$seminar_count     = 0;
$seminar_city_count = 0;

if (! empty($wp_query->posts)) {
    foreach ($wp_query->posts as $index => $post) {
        if (! $post instanceof WP_Post) {
            continue;
        }

        $seminar = rotec_get_seminar_data($post);

        if (empty($seminar)) {
            continue;
        }

        if ($hero_image === '' && ! empty($seminar['hero_image'])) {
            $hero_image = (string) $seminar['hero_image'];
        }

        if (! empty($seminar['city'])) {
            $city_names[] = (string) $seminar['city'];
        }

        if (! empty($seminar['is_featured'])) {
            $spotlight_index = count($seminars);
        }

        $seminars[] = $seminar;
    }
}

$seminar_count      = count($seminars);
$seminar_city_count = count(array_unique($city_names));
$spotlight          = $seminars[$spotlight_index] ?? null;
$secondary_seminars = $seminars;

if ($spotlight) {
    unset($secondary_seminars[$spotlight_index]);
    $secondary_seminars = array_values($secondary_seminars);
}

$seminar_metrics = [
    [
        'value' => (string) max(1, $seminar_count),
        'label' => 'fechas activas',
    ],
    [
        'value' => (string) max(1, $seminar_city_count),
        'label' => 'sedes en rotación',
    ],
    [
        'value' => (string) count($topics),
        'label' => 'bloques clave',
    ],
];

$spotlight_benefits = [
    'Técnicas de aplicación de vanguardia.',
    'Optimización de precios y estructura comercial.',
    'Argumentos de venta más claros para cerrar mejor.',
];

rotec_render_page_hero((string) $intro['title'], (string) $intro['copy'], 'page-hero--seminars', $hero_image);
?>

<section class="section seminar-overview">
    <div class="container seminar-overview__shell">
        <div class="seminar-overview__lead" data-reveal>
            <span class="section-kicker"><?php echo esc_html((string) $intro['eyebrow']); ?></span>
            <h2>Capacitación aplicada para vender mejor, ejecutar mejor y crecer con respaldo técnico.</h2>
            <p><?php echo esc_html((string) $intro['copy']); ?></p>
            <div class="seminar-pill-list">
                <?php foreach ((array) ($intro['pills'] ?? []) as $pill) : ?>
                    <span><?php echo esc_html((string) $pill); ?></span>
                <?php endforeach; ?>
            </div>
            <div class="seminar-overview__actions">
                <a class="button button--primary" href="#proximos-seminarios">Ver próximos seminarios</a>
                <a class="button button--ghost" href="<?php echo esc_url(rotec_get_page_url('contacto', home_url('/contacto/'))); ?>">Solicitar información</a>
            </div>
        </div>

        <div class="seminar-overview__rail">
            <div class="seminar-metric-grid" data-reveal-group>
                <?php foreach ($seminar_metrics as $index => $metric) : ?>
                    <article class="seminar-metric-card<?php echo 0 === $index ? ' seminar-metric-card--accent' : ''; ?>" data-reveal>
                        <strong><?php echo esc_html((string) $metric['value']); ?></strong>
                        <span><?php echo esc_html((string) $metric['label']); ?></span>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="seminar-insight-stack" data-reveal-group>
                <article class="seminar-insight seminar-insight--warm" data-reveal>
                    <span class="seminar-insight__eyebrow">Técnica + práctica</span>
                    <strong>Aprende en campo con profesionales de Rotec y desarrolla muestras dentro del seminario.</strong>
                </article>
                <article class="seminar-insight" data-reveal>
                    <span class="seminar-insight__eyebrow">Negocio</span>
                    <strong>Integramos marketing y estructura comercial para ayudarte a vender mejor tus sistemas decorativos.</strong>
                </article>
                <article class="seminar-insight seminar-insight--dark" data-reveal>
                    <span class="seminar-insight__eyebrow">Rentabilidad</span>
                    <strong>Trabajamos criterios de precios, condiciones de compra y paquetes de distribución por mercado.</strong>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section seminar-roadmap">
    <div class="container seminar-roadmap__grid">
        <div class="section-heading" data-reveal>
            <span class="section-kicker">Lo que aprenderás</span>
            <h2>Un programa pensado para aplicadores, distribuidores y profesionales del concreto decorativo.</h2>
            <p>La experiencia se estructura como una ruta clara: entender el sistema, verlo en acción, practicarlo y aterrizarlo comercialmente en tu mercado.</p>
        </div>

        <div class="seminar-roadmap__steps" data-reveal-group>
            <?php foreach ($topics as $index => $topic) : ?>
                <article class="seminar-step" data-reveal>
                    <span class="seminar-step__index"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                    <h3><?php echo esc_html($topic_titles[$index] ?? 'Bloque'); ?></h3>
                    <p><?php echo esc_html($topic); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--surface seminar-schedule" id="proximos-seminarios">
    <div class="container">
        <div class="section-heading seminar-schedule__heading" data-reveal>
            <span class="section-kicker">Calendario</span>
            <h2>Próximos seminarios Rotec</h2>
            <p>Selecciona la sede que te convenga. Cada fecha abre su propia página con inversión, dirección, mapa y formulario de registro.</p>
        </div>

        <?php if ($spotlight) : ?>
            <?php
            $spotlight_style = ! empty($spotlight['image'])
                ? '--seminar-main-image:url(' . esc_url((string) $spotlight['image']) . ');'
                : '';
            ?>
            <div class="seminar-bento">
                <article class="seminar-bento-main" data-reveal>
                    <div class="seminar-bento-main__media"<?php echo $spotlight_style !== '' ? ' style="' . esc_attr($spotlight_style) . '"' : ''; ?>>
                        <span class="seminar-bento-main__badge"><?php echo ! empty($spotlight['is_featured']) ? 'Evento destacado' : 'Próxima fecha'; ?></span>

                        <div class="seminar-bento-main__date">
                            <strong><?php echo esc_html((string) $spotlight['day']); ?></strong>
                            <div>
                                <span><?php echo esc_html((string) $spotlight['month']); ?></span>
                                <small><?php echo esc_html((string) $spotlight['year']); ?></small>
                            </div>
                        </div>

                        <div class="seminar-bento-main__overlay">
                            <p><?php echo esc_html((string) $spotlight['city']); ?></p>
                            <h3><?php echo esc_html((string) ($spotlight['venue'] !== '' ? $spotlight['venue'] : $spotlight['title'])); ?></h3>
                        </div>
                    </div>

                    <div class="seminar-bento-main__content">
                        <div class="seminar-bento-main__copy">
                            <h3><a href="<?php echo esc_url((string) $spotlight['permalink']); ?>"><?php echo esc_html((string) $spotlight['title']); ?></a></h3>
                            <p><?php echo esc_html((string) $spotlight['summary']); ?></p>
                        </div>

                        <div class="seminar-bento-main__benefits">
                            <span class="seminar-bento-main__benefits-label">Beneficios clave</span>
                            <ul>
                                <?php foreach ($spotlight_benefits as $benefit) : ?>
                                    <li>
                                        <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
                                        <strong><?php echo esc_html($benefit); ?></strong>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <div class="seminar-bento-main__facts">
                            <article>
                                <span>Fecha</span>
                                <strong><?php echo esc_html((string) $spotlight['date_label']); ?></strong>
                            </article>
                            <article>
                                <span>Sede</span>
                                <strong><?php echo esc_html((string) ($spotlight['venue'] !== '' ? $spotlight['venue'] : $spotlight['city'])); ?></strong>
                            </article>
                            <article>
                                <span>Dirección</span>
                                <strong><?php echo esc_html((string) $spotlight['address']); ?></strong>
                            </article>
                            <article>
                                <span>Inversión</span>
                                <strong><?php echo esc_html((string) $spotlight['price']); ?></strong>
                            </article>
                        </div>

                        <div class="seminar-bento-main__actions">
                            <a class="button button--primary" href="<?php echo esc_url((string) $spotlight['permalink']); ?>"><?php echo esc_html((string) $spotlight['cta_label']); ?></a>
                            <div class="seminar-bento-main__links">
                                <a class="text-link" href="<?php echo esc_url((string) $spotlight['permalink']); ?>">Ver programa completo</a>
                                <a class="text-link" href="<?php echo esc_url((string) $spotlight['directions_url']); ?>" target="_blank" rel="noopener">Ver en Maps</a>
                            </div>
                        </div>
                    </div>
                </article>

                <?php if (! empty($secondary_seminars)) : ?>
                    <aside class="seminar-bento-side" data-reveal-group>
                        <?php foreach ($secondary_seminars as $seminar) : ?>
                            <?php
                            $side_image_style = ! empty($seminar['image'])
                                ? '--seminar-side-image:url(' . esc_url((string) $seminar['image']) . ');'
                                : '';
                            ?>
                            <article class="seminar-side-card" data-reveal>
                                <div class="seminar-side-card__date">
                                    <strong><?php echo esc_html((string) $seminar['day']); ?></strong>
                                    <span><?php echo esc_html((string) $seminar['month']); ?></span>
                                </div>

                                <a
                                    class="seminar-side-card__media"
                                    href="<?php echo esc_url((string) $seminar['permalink']); ?>"
                                    <?php echo $side_image_style !== '' ? ' style="' . esc_attr($side_image_style) . '"' : ''; ?>
                                    aria-label="<?php echo esc_attr((string) $seminar['title']); ?>"
                                ></a>

                                <div class="seminar-side-card__content">
                                    <div class="seminar-side-card__copy">
                                        <h3><a href="<?php echo esc_url((string) $seminar['permalink']); ?>"><?php echo esc_html((string) $seminar['title']); ?></a></h3>
                                        <p><?php echo esc_html(wp_trim_words((string) $seminar['summary'], 16)); ?></p>
                                    </div>

                                    <div class="seminar-side-card__actions">
                                        <a class="button button--ghost" href="<?php echo esc_url((string) $seminar['permalink']); ?>">Ver detalles</a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </aside>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <div class="seminar-empty-state prose-card" data-reveal>
                <h3>No hay seminarios publicados por ahora.</h3>
                <p>Cuando el equipo cargue nuevas fechas aparecerán aquí con sede, horario, dirección y formulario de registro.</p>
                <a class="button button--primary" href="<?php echo esc_url(rotec_get_page_url('contacto', home_url('/contacto/'))); ?>">Solicitar información</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
