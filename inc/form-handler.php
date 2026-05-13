<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function rotec_render_contact_form(array $args = []): string
{
    $defaults = [
        'context'     => 'general',
        'title'       => 'Hablemos de tu proyecto',
        'description' => 'Comparte los datos de tu proyecto y un asesor de Rotec te contactara a la brevedad.',
        'button_text' => 'Enviar formulario',
    ];

    $args   = wp_parse_args($args, $defaults);
    $notice = rotec_get_contact_feedback();

    ob_start();
    ?>
    <div class="contact-form-card">
        <div class="contact-form-card__header">
            <span class="section-kicker">Formulario Rotec</span>
            <h3><?php echo esc_html($args['title']); ?></h3>
            <p><?php echo esc_html($args['description']); ?></p>
        </div>

        <?php if ($notice) : ?>
            <div class="form-notice form-notice--<?php echo esc_attr($notice['type']); ?>">
                <?php echo esc_html($notice['message']); ?>
            </div>
        <?php endif; ?>

        <form class="rotec-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('rotec_contact_form_action', 'rotec_contact_nonce'); ?>
            <input type="hidden" name="action" value="rt_contact_form">
            <input type="hidden" name="context" value="<?php echo esc_attr($args['context']); ?>">

            <div class="rotec-form__grid">
                <label>
                    <span>Nombre completo</span>
                    <input type="text" name="name" required>
                </label>

                <label>
                    <span>Email</span>
                    <input type="email" name="email" required>
                </label>

                <label>
                    <span>Telefono</span>
                    <input type="text" name="phone" required>
                </label>

                <label>
                    <span>Ciudad / Estado</span>
                    <input type="text" name="city">
                </label>

                <label class="rotec-form__full">
                    <span>Tipo de requerimiento</span>
                    <select name="service">
                        <option value="Cotizacion">Cotizacion</option>
                        <option value="Distribucion">Distribucion</option>
                        <option value="Tienda WooCommerce">Tienda WooCommerce</option>
                        <option value="Asesoria tecnica">Asesoria tecnica</option>
                        <option value="Otro">Otro</option>
                    </select>
                </label>

                <label class="rotec-form__full">
                    <span>Cuentanos sobre tu proyecto</span>
                    <textarea name="message" rows="5" required></textarea>
                </label>

                <label class="rotec-form__trap" aria-hidden="true">
                    <span>Empresa</span>
                    <input type="text" name="company" tabindex="-1" autocomplete="off">
                </label>
            </div>

            <label class="rotec-form__consent">
                <input type="checkbox" name="consent" value="1" required>
                <span>Acepto que Rotec utilice mis datos para dar seguimiento comercial a mi solicitud.</span>
            </label>

            <button class="button button--primary" type="submit"><?php echo esc_html($args['button_text']); ?></button>
        </form>
    </div>
    <?php

    return (string) ob_get_clean();
}

function rotec_contact_form_shortcode(array $atts = []): string
{
    return rotec_render_contact_form($atts);
}
add_shortcode('rotec_contact_form', 'rotec_contact_form_shortcode');

function rotec_get_seminar_form_feedback(): ?array
{
    $status = isset($_GET['seminar_form_status']) ? sanitize_key((string) wp_unslash($_GET['seminar_form_status'])) : '';

    $messages = [
        'success' => [
            'type'    => 'success',
            'message' => 'Tu registro fue enviado correctamente. El equipo de Rotec dará seguimiento a tu lugar.',
        ],
        'error'   => [
            'type'    => 'error',
            'message' => 'No fue posible registrar tu inscripción. Intenta nuevamente.',
        ],
        'invalid' => [
            'type'    => 'error',
            'message' => 'Revisa los campos obligatorios antes de enviar el formulario.',
        ],
        'upload'  => [
            'type'    => 'error',
            'message' => 'El comprobante adjunto no es válido. Usa PDF, JPG, PNG o WEBP de hasta 5 MB.',
        ],
    ];

    return $messages[$status] ?? null;
}

function rotec_render_seminar_form(int|WP_Post $seminar, array $args = []): string
{
    $seminar = rotec_get_seminar_data($seminar);

    if (empty($seminar)) {
        return '';
    }

    $defaults = [
        'button_text' => 'Enviar registro',
    ];

    $args   = wp_parse_args($args, $defaults);
    $notice = rotec_get_seminar_form_feedback();

    ob_start();
    $event_location = trim(
        implode(
            ' - ',
            array_filter(
                [
                    (string) ($seminar['venue'] ?? ''),
                    (string) ($seminar['city'] ?? ''),
                ]
            )
        )
    );
    ?>
    <div class="contact-form-card seminar-form-card" id="registro">
        <div class="seminar-form-card__event">
            <strong><?php echo esc_html((string) $seminar['title']); ?></strong>
            <span><?php echo esc_html((string) $seminar['date_label']); ?></span>
            <?php if ($event_location !== '') : ?>
                <span><?php echo esc_html($event_location); ?></span>
            <?php endif; ?>
        </div>

        <?php if ($notice) : ?>
            <div class="form-notice form-notice--<?php echo esc_attr($notice['type']); ?>">
                <?php echo esc_html($notice['message']); ?>
            </div>
        <?php endif; ?>

        <form class="rotec-form rotec-form--seminar" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" enctype="multipart/form-data">
            <?php wp_nonce_field('rotec_seminar_form_action', 'rotec_seminar_nonce'); ?>
            <input type="hidden" name="action" value="rt_seminar_registration">
            <input type="hidden" name="seminar_id" value="<?php echo esc_attr((string) $seminar['id']); ?>">
            <input type="hidden" name="seminar_title" value="<?php echo esc_attr((string) $seminar['title']); ?>">

            <div class="rotec-form__grid">
                <label>
                    <span>Nombre</span>
                    <input type="text" name="first_name" required>
                </label>

                <label>
                    <span>Apellidos</span>
                    <input type="text" name="last_name" required>
                </label>

                <label class="rotec-form__full">
                    <span>Dirección</span>
                    <input type="text" name="address" required>
                </label>

                <label>
                    <span>Ciudad</span>
                    <input type="text" name="city" required>
                </label>

                <label>
                    <span>País</span>
                    <input type="text" name="country" required>
                </label>

                <label>
                    <span>Teléfono</span>
                    <input type="text" name="phone" required>
                </label>

                <label>
                    <span>Correo electrónico</span>
                    <input type="email" name="email" required>
                </label>

                <label>
                    <span>Personas adicionales</span>
                    <input type="number" name="additional_people" min="0" step="1" value="0">
                </label>

                <label class="rotec-form__full">
                    <span>¿Cómo se enteró de Rotec?</span>
                    <select name="heard_about" required>
                        <option value="Recomendación">Recomendación</option>
                        <option value="Buscadores">Buscadores</option>
                        <option value="Anuncio en revista">Anuncio en revista</option>
                        <option value="Correo electrónico">Correo electrónico</option>
                        <option value="Redes sociales">Redes sociales</option>
                        <option value="Otro">Otro</option>
                    </select>
                </label>

                <label class="rotec-form__full">
                    <span>Comentarios adicionales</span>
                    <textarea name="notes" rows="4" placeholder="Comparte si necesitas factura, información adicional o apoyo comercial."></textarea>
                </label>

                <label class="rotec-form__full">
                    <span>Comprobante de depósito (opcional)</span>
                    <input type="file" name="receipt" accept=".pdf,.jpg,.jpeg,.png,.webp">
                </label>

                <label class="rotec-form__trap" aria-hidden="true">
                    <span>Sitio web</span>
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </label>
            </div>

            <label class="rotec-form__consent">
                <input type="checkbox" name="consent" value="1" required>
                <span>Acepto que Rotec utilice mis datos para confirmar mi registro y dar seguimiento comercial.</span>
            </label>

            <button class="button button--primary" type="submit"><?php echo esc_html($args['button_text']); ?></button>
        </form>
    </div>
    <?php

    return (string) ob_get_clean();
}

function rotec_handle_seminar_receipt_upload(array $file): array
{
    if (empty($file['name'])) {
        return [
            'path'  => '',
            'url'   => '',
            'error' => '',
        ];
    }

    $allowed_mimes = [
        'pdf'  => 'application/pdf',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
    ];

    $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    $size      = isset($file['size']) ? (int) $file['size'] : 0;

    if (! isset($allowed_mimes[$extension]) || $size > 5 * MB_IN_BYTES) {
        return [
            'path'  => '',
            'url'   => '',
            'error' => 'upload',
        ];
    }

    require_once ABSPATH . 'wp-admin/includes/file.php';

    $uploaded = wp_handle_upload(
        $file,
        [
            'test_form' => false,
            'mimes'     => $allowed_mimes,
        ]
    );

    if (! empty($uploaded['error'])) {
        return [
            'path'  => '',
            'url'   => '',
            'error' => 'upload',
        ];
    }

    return [
        'path'  => (string) ($uploaded['file'] ?? ''),
        'url'   => (string) ($uploaded['url'] ?? ''),
        'error' => '',
    ];
}

function rotec_get_seminar_redirect_url(string $status, string $fallback = ''): string
{
    $referrer = wp_get_referer();
    $base_url = is_string($referrer) && $referrer !== '' ? $referrer : ($fallback !== '' ? $fallback : home_url('/'));
    $base_url = strtok($base_url, '#') ?: $base_url;
    $base_url = remove_query_arg('seminar_form_status', $base_url);

    return add_query_arg('seminar_form_status', $status, $base_url) . '#registro';
}

function rotec_handle_contact_form(): void
{
    $referrer = wp_get_referer() ? (string) wp_get_referer() : home_url('/');

    if (! isset($_POST['rotec_contact_nonce']) || ! wp_verify_nonce((string) $_POST['rotec_contact_nonce'], 'rotec_contact_form_action')) {
        wp_safe_redirect(add_query_arg('form_status', 'invalid', $referrer));
        exit;
    }

    $honeypot = isset($_POST['company']) ? sanitize_text_field((string) wp_unslash($_POST['company'])) : '';

    if ('' !== $honeypot) {
        wp_safe_redirect(add_query_arg('form_status', 'success', $referrer));
        exit;
    }

    $name    = isset($_POST['name']) ? sanitize_text_field((string) wp_unslash($_POST['name'])) : '';
    $email   = isset($_POST['email']) ? sanitize_email((string) wp_unslash($_POST['email'])) : '';
    $phone   = isset($_POST['phone']) ? sanitize_text_field((string) wp_unslash($_POST['phone'])) : '';
    $city    = isset($_POST['city']) ? sanitize_text_field((string) wp_unslash($_POST['city'])) : '';
    $service = isset($_POST['service']) ? sanitize_text_field((string) wp_unslash($_POST['service'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field((string) wp_unslash($_POST['message'])) : '';
    $context = isset($_POST['context']) ? sanitize_key((string) wp_unslash($_POST['context'])) : 'general';
    $consent = isset($_POST['consent']) ? sanitize_key((string) wp_unslash($_POST['consent'])) : '';

    if ('' === $name || ! is_email($email) || '' === $phone || '' === $message || '1' !== $consent) {
        wp_safe_redirect(add_query_arg('form_status', 'invalid', $referrer));
        exit;
    }

    $entry_id = wp_insert_post(
        [
            'post_type'   => 'rt_form_entry',
            'post_status' => 'publish',
            'post_title'  => sprintf('Lead %s - %s', $name, wp_date('Y-m-d H:i')),
        ],
        true
    );

    if (is_wp_error($entry_id)) {
        wp_safe_redirect(add_query_arg('form_status', 'error', $referrer));
        exit;
    }

    update_post_meta($entry_id, 'lead_name', $name);
    update_post_meta($entry_id, 'lead_email', $email);
    update_post_meta($entry_id, 'lead_phone', $phone);
    update_post_meta($entry_id, 'lead_city', $city);
    update_post_meta($entry_id, 'lead_service', $service);
    update_post_meta($entry_id, 'lead_message', $message);
    update_post_meta($entry_id, 'lead_context', $context);

    $subject = sprintf('Nuevo lead Rotec: %s', $name);
    $body    = implode(
        "\n",
        [
            'Nuevo formulario recibido desde el sitio web de Rotec.',
            '',
            'Nombre: ' . $name,
            'Email: ' . $email,
            'Telefono: ' . $phone,
            'Ciudad: ' . $city,
            'Servicio: ' . $service,
            'Contexto: ' . $context,
            '',
            'Mensaje:',
            $message,
        ]
    );

    $headers = ['Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>'];
    wp_mail((string) get_option('admin_email'), $subject, $body, $headers);

    wp_safe_redirect(add_query_arg('form_status', 'success', $referrer));
    exit;
}
add_action('admin_post_nopriv_rt_contact_form', 'rotec_handle_contact_form');
add_action('admin_post_rt_contact_form', 'rotec_handle_contact_form');

function rotec_handle_seminar_registration(): void
{
    $seminar_id = isset($_POST['seminar_id']) ? absint(wp_unslash($_POST['seminar_id'])) : 0;
    $seminar    = $seminar_id > 0 ? get_post($seminar_id) : null;
    $fallback   = $seminar instanceof WP_Post ? (string) get_permalink($seminar) : home_url('/seminarios/');

    if (! isset($_POST['rotec_seminar_nonce']) || ! wp_verify_nonce((string) $_POST['rotec_seminar_nonce'], 'rotec_seminar_form_action')) {
        wp_safe_redirect(rotec_get_seminar_redirect_url('invalid', $fallback));
        exit;
    }

    $honeypot = isset($_POST['website']) ? sanitize_text_field((string) wp_unslash($_POST['website'])) : '';

    if ($honeypot !== '') {
        wp_safe_redirect(rotec_get_seminar_redirect_url('success', $fallback));
        exit;
    }

    if (! $seminar instanceof WP_Post || $seminar->post_type !== 'rt_seminar') {
        wp_safe_redirect(rotec_get_seminar_redirect_url('invalid', home_url('/seminarios/')));
        exit;
    }

    $first_name        = isset($_POST['first_name']) ? sanitize_text_field((string) wp_unslash($_POST['first_name'])) : '';
    $last_name         = isset($_POST['last_name']) ? sanitize_text_field((string) wp_unslash($_POST['last_name'])) : '';
    $address           = isset($_POST['address']) ? sanitize_text_field((string) wp_unslash($_POST['address'])) : '';
    $city              = isset($_POST['city']) ? sanitize_text_field((string) wp_unslash($_POST['city'])) : '';
    $country           = isset($_POST['country']) ? sanitize_text_field((string) wp_unslash($_POST['country'])) : '';
    $phone             = isset($_POST['phone']) ? sanitize_text_field((string) wp_unslash($_POST['phone'])) : '';
    $email             = isset($_POST['email']) ? sanitize_email((string) wp_unslash($_POST['email'])) : '';
    $heard_about       = isset($_POST['heard_about']) ? sanitize_text_field((string) wp_unslash($_POST['heard_about'])) : '';
    $additional_people = isset($_POST['additional_people']) ? max(0, absint(wp_unslash($_POST['additional_people']))) : 0;
    $notes             = isset($_POST['notes']) ? sanitize_textarea_field((string) wp_unslash($_POST['notes'])) : '';
    $consent           = isset($_POST['consent']) ? sanitize_key((string) wp_unslash($_POST['consent'])) : '';
    $full_name         = trim($first_name . ' ' . $last_name);
    $seminar_title     = get_the_title($seminar);

    if ($first_name === '' || $last_name === '' || $address === '' || $city === '' || $country === '' || $phone === '' || ! is_email($email) || $heard_about === '' || $consent !== '1') {
        wp_safe_redirect(rotec_get_seminar_redirect_url('invalid', $fallback));
        exit;
    }

    $receipt = [
        'path'  => '',
        'url'   => '',
        'error' => '',
    ];

    if (isset($_FILES['receipt']) && is_array($_FILES['receipt'])) {
        $receipt = rotec_handle_seminar_receipt_upload($_FILES['receipt']);

        if ($receipt['error'] !== '') {
            wp_safe_redirect(rotec_get_seminar_redirect_url('upload', $fallback));
            exit;
        }
    }

    $entry_id = wp_insert_post(
        [
            'post_type'   => 'rt_form_entry',
            'post_status' => 'publish',
            'post_title'  => sprintf('Registro seminario %s - %s - %s', $seminar_title, $full_name, wp_date('Y-m-d H:i')),
        ],
        true
    );

    if (is_wp_error($entry_id)) {
        wp_safe_redirect(rotec_get_seminar_redirect_url('error', $fallback));
        exit;
    }

    update_post_meta($entry_id, 'lead_name', $full_name);
    update_post_meta($entry_id, 'lead_last_name', $last_name);
    update_post_meta($entry_id, 'lead_email', $email);
    update_post_meta($entry_id, 'lead_phone', $phone);
    update_post_meta($entry_id, 'lead_address', $address);
    update_post_meta($entry_id, 'lead_city', $city);
    update_post_meta($entry_id, 'lead_country', $country);
    update_post_meta($entry_id, 'lead_source', $heard_about);
    update_post_meta($entry_id, 'lead_additional_people', (string) $additional_people);
    update_post_meta($entry_id, 'lead_message', $notes);
    update_post_meta($entry_id, 'lead_context', 'seminario');
    update_post_meta($entry_id, 'lead_service', 'Registro de seminario');
    update_post_meta($entry_id, 'lead_event', $seminar_title);
    update_post_meta($entry_id, 'lead_event_id', (string) $seminar_id);

    if ($receipt['url'] !== '') {
        update_post_meta($entry_id, 'lead_receipt_url', esc_url_raw($receipt['url']));
    }

    $subject = sprintf('Nuevo registro de seminario: %s', $seminar_title);
    $body    = implode(
        "\n",
        [
            'Nuevo registro de seminario recibido desde el sitio web de Rotec.',
            '',
            'Seminario: ' . $seminar_title,
            'Nombre: ' . $full_name,
            'Email: ' . $email,
            'Telefono: ' . $phone,
            'Dirección: ' . $address,
            'Ciudad: ' . $city,
            'País: ' . $country,
            'Cómo se enteró de Rotec: ' . $heard_about,
            'Personas adicionales: ' . (string) $additional_people,
            'Comprobante: ' . ($receipt['url'] !== '' ? $receipt['url'] : 'No adjunto'),
            '',
            'Comentarios:',
            $notes !== '' ? $notes : 'Sin comentarios adicionales.',
        ]
    );

    $headers     = ['Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $full_name . ' <' . $email . '>'];
    $attachments = $receipt['path'] !== '' ? [$receipt['path']] : [];

    wp_mail((string) get_option('admin_email'), $subject, $body, $headers, $attachments);

    wp_safe_redirect(rotec_get_seminar_redirect_url('success', $fallback));
    exit;
}
add_action('admin_post_nopriv_rt_seminar_registration', 'rotec_handle_seminar_registration');
add_action('admin_post_rt_seminar_registration', 'rotec_handle_seminar_registration');
