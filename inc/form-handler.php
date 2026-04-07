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
