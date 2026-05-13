<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function rotec_register_meta_boxes(): void
{
    add_meta_box(
        'rotec-seminar-details',
        'Configuración del seminario',
        'rotec_render_seminar_meta_box',
        'rt_seminar',
        'normal',
        'high'
    );

    add_meta_box(
        'rotec-location-details',
        'Detalles de la locacion',
        'rotec_render_location_meta_box',
        'rt_location',
        'normal',
        'high'
    );

    add_meta_box(
        'rotec-gallery-details',
        'Configuracion de trabajos realizados',
        'rotec_render_gallery_meta_box',
        'rt_gallery_item',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'rotec_register_meta_boxes');

function rotec_render_seminar_meta_box(WP_Post $post): void
{
    wp_nonce_field('rotec_save_seminar_meta', 'rotec_seminar_nonce');
    ?>
    <p>Usa el contenido principal del editor para describir el seminario y el extracto para el resumen de la tarjeta.</p>
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <th scope="row"><label for="rotec-seminar-start-date">Fecha de inicio</label></th>
                <td><input class="regular-text" type="date" id="rotec-seminar-start-date" name="rotec_seminar[start_date]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'start_date')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-end-date">Fecha de cierre opcional</label></th>
                <td>
                    <input class="regular-text" type="date" id="rotec-seminar-end-date" name="rotec_seminar[end_date]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'end_date')); ?>">
                    <p class="description">Déjalo vacío si el seminario dura un solo día.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-schedule">Horario</label></th>
                <td><input class="regular-text" type="text" id="rotec-seminar-schedule" name="rotec_seminar[schedule]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'schedule')); ?>" placeholder="Ej. 9:00 AM a 5:00 PM"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-city">Ciudad / Estado</label></th>
                <td><input class="regular-text" type="text" id="rotec-seminar-city" name="rotec_seminar[city]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'city')); ?>" placeholder="Ej. Toluca, Edo. Mex."></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-venue">Localidad / sede</label></th>
                <td><input class="large-text" type="text" id="rotec-seminar-venue" name="rotec_seminar[venue]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'venue')); ?>" placeholder="Ej. Showroom Rotec Toluca"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-address">Dirección completa</label></th>
                <td><textarea class="large-text" rows="4" id="rotec-seminar-address" name="rotec_seminar[address]"><?php echo esc_textarea(rotec_get_location_meta($post->ID, 'address')); ?></textarea></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-map-url">URL de Google Maps opcional</label></th>
                <td>
                    <input class="large-text" type="url" id="rotec-seminar-map-url" name="rotec_seminar[map_url]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'map_url')); ?>">
                    <p class="description">Si lo dejas vacío, el tema genera el enlace y mapa con la dirección.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-latitude">Latitud</label></th>
                <td><input class="regular-text" type="text" id="rotec-seminar-latitude" name="rotec_seminar[latitude]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'latitude')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-longitude">Longitud</label></th>
                <td><input class="regular-text" type="text" id="rotec-seminar-longitude" name="rotec_seminar[longitude]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'longitude')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-price">Costo</label></th>
                <td><input class="regular-text" type="text" id="rotec-seminar-price" name="rotec_seminar[price]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'price', '$95 USD + IVA')); ?>" placeholder="$95 USD + IVA"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-price-note">Nota de inversión</label></th>
                <td><textarea class="large-text" rows="3" id="rotec-seminar-price-note" name="rotec_seminar[price_note]"><?php echo esc_textarea(rotec_get_location_meta($post->ID, 'price_note', 'Las personas adicionales por empresa obtienen un 50% de descuento.')); ?></textarea></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-registration-note">Indicaciones de registro</label></th>
                <td>
                    <textarea class="large-text" rows="5" id="rotec-seminar-registration-note" name="rotec_seminar[registration_note]"><?php echo esc_textarea(rotec_get_location_meta($post->ID, 'registration_note', 'Si estás interesado, llena la forma y envíala junto con una ficha de depósito escaneada.')); ?></textarea>
                    <p class="description">Este texto aparece arriba del formulario de inscripción.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-payment-details">Información de pago personalizada</label></th>
                <td>
                    <textarea class="large-text" rows="8" id="rotec-seminar-payment-details" name="rotec_seminar[payment_details]"><?php echo esc_textarea(rotec_get_location_meta($post->ID, 'payment_details')); ?></textarea>
                    <p class="description">Opcional. Si lo dejas vacío, el tema usa los datos bancarios generales configurados en el diseño.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-seminar-cta-label">Texto del botón</label></th>
                <td><input class="regular-text" type="text" id="rotec-seminar-cta-label" name="rotec_seminar[cta_label]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'cta_label', 'Reservar mi lugar')); ?>"></td>
            </tr>
            <tr>
                <th scope="row">Marcar como destacado</th>
                <td><label><input type="checkbox" name="rotec_seminar[featured]" value="1" <?php checked('1', rotec_get_location_meta($post->ID, 'featured')); ?>> Destacar este seminario en el listado principal</label></td>
            </tr>
        </tbody>
    </table>
    <?php
}

function rotec_get_nosotros_page_id(): int
{
    $page = get_page_by_path('nosotros');

    if ($page instanceof WP_Post) {
        return (int) $page->ID;
    }

    $pages = get_posts(
        [
            'post_type'      => 'page',
            'post_status'    => ['publish', 'draft', 'pending', 'private'],
            'posts_per_page' => 1,
            'title'          => 'Nosotros',
        ]
    );

    return ! empty($pages[0]) && $pages[0] instanceof WP_Post ? (int) $pages[0]->ID : 0;
}

function rotec_is_nosotros_page(WP_Post $post): bool
{
    if ($post->post_type !== 'page') {
        return false;
    }

    if (get_page_template_slug($post->ID) === 'templates/page-nosotros.php') {
        return true;
    }

    if (sanitize_title((string) $post->post_name) === 'nosotros') {
        return true;
    }

    return sanitize_title(remove_accents((string) $post->post_title)) === 'nosotros';
}

function rotec_register_nosotros_page_meta_box(WP_Post $post): void
{
    if (! rotec_is_nosotros_page($post)) {
        return;
    }

    add_meta_box(
        'rotec-nosotros-gallery-details',
        'Galeria bento de Nosotros',
        'rotec_render_nosotros_gallery_meta_box',
        'page',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes_page', 'rotec_register_nosotros_page_meta_box');

function rotec_render_nosotros_gallery_admin_notice(): void
{
    $screen = get_current_screen();

    if (! $screen || $screen->post_type !== 'rt_gallery_item' || ! in_array($screen->base, ['edit', 'post'], true)) {
        return;
    }

    $nosotros_page_id = rotec_get_nosotros_page_id();

    if ($nosotros_page_id <= 0) {
        return;
    }

    $edit_url = admin_url('post.php?post=' . $nosotros_page_id . '&action=edit');
    ?>
    <div class="notice notice-info">
        <p>
            <strong>Galeria bento de la pagina Nosotros:</strong>
            esta galeria no se edita en <em>Trabajos realizados</em>.
            Se administra en la pagina <strong>Nosotros</strong>.
            <a href="<?php echo esc_url($edit_url); ?>">Abrir pagina Nosotros</a>
        </p>
    </div>
    <?php
}
add_action('admin_notices', 'rotec_render_nosotros_gallery_admin_notice');

function rotec_parse_media_ids(string $stored_ids): array
{
    return array_values(
        array_unique(
            array_filter(
                array_map(
                    'absint',
                    preg_split('/[\s,]+/', $stored_ids) ?: []
                )
            )
        )
    );
}

function rotec_enqueue_gallery_meta_assets(string $hook): void
{
    if (! in_array($hook, ['post.php', 'post-new.php'], true)) {
        return;
    }

    $screen = get_current_screen();

    if (! $screen || ! in_array($screen->post_type, ['rt_gallery_item', 'page'], true)) {
        return;
    }

    wp_enqueue_media();
    wp_enqueue_script(
        'rotec-gallery-admin',
        get_template_directory_uri() . '/assets/js/admin-gallery.js',
        ['jquery'],
        defined('ROTEC_THEME_VERSION') ? ROTEC_THEME_VERSION : null,
        true
    );
}
add_action('admin_enqueue_scripts', 'rotec_enqueue_gallery_meta_assets');

function rotec_render_location_meta_box(WP_Post $post): void
{
    wp_nonce_field('rotec_save_location_meta', 'rotec_location_nonce');
    ?>
    <table class="form-table" role="presentation">
        <tbody>
            <tr>
                <th scope="row"><label for="rotec-city">Ciudad / Estado</label></th>
                <td><input class="regular-text" type="text" id="rotec-city" name="rotec_location[city]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'city')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-address">Direccion completa</label></th>
                <td><textarea class="large-text" rows="4" id="rotec-address" name="rotec_location[address]"><?php echo esc_textarea(rotec_get_location_meta($post->ID, 'address')); ?></textarea></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-phone">Telefono</label></th>
                <td><input class="regular-text" type="text" id="rotec-phone" name="rotec_location[phone]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'phone')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-email">Email</label></th>
                <td><input class="regular-text" type="email" id="rotec-email" name="rotec_location[email]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'email')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-hours">Horarios / nota</label></th>
                <td><input class="regular-text" type="text" id="rotec-hours" name="rotec_location[hours]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'hours')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-badge">Badge visual</label></th>
                <td><input class="regular-text" type="text" id="rotec-badge" name="rotec_location[badge]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'badge')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-map-url">URL de Google Maps opcional</label></th>
                <td>
                    <input class="large-text" type="url" id="rotec-map-url" name="rotec_location[map_url]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'map_url')); ?>">
                    <p class="description">Si lo dejas vacio, el tema construye automaticamente el mapa con la direccion.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-latitude">Latitud</label></th>
                <td><input class="regular-text" type="text" id="rotec-latitude" name="rotec_location[latitude]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'latitude')); ?>"></td>
            </tr>
            <tr>
                <th scope="row"><label for="rotec-longitude">Longitud</label></th>
                <td><input class="regular-text" type="text" id="rotec-longitude" name="rotec_location[longitude]" value="<?php echo esc_attr(rotec_get_location_meta($post->ID, 'longitude')); ?>"></td>
            </tr>
            <tr>
                <th scope="row">Marcar como destacada</th>
                <td><label><input type="checkbox" name="rotec_location[featured]" value="1" <?php checked('1', rotec_get_location_meta($post->ID, 'featured')); ?>> Mostrar en home y paginas principales</label></td>
            </tr>
        </tbody>
    </table>
    <?php
}

function rotec_render_gallery_meta_box(WP_Post $post): void
{
    wp_nonce_field('rotec_save_gallery_meta', 'rotec_gallery_nonce');
    $stored_ids = rotec_get_location_meta($post->ID, 'gallery_image_ids');
    $image_ids  = rotec_parse_media_ids($stored_ids);
    ?>
    <p>Esta seccion alimenta la galeria bento simetrica del home (debajo de productos).</p>
    <ol style="margin:10px 0 0 18px;">
        <li>Haz clic en <strong>Seleccionar imagenes</strong> para elegir multiples fotos desde la Biblioteca de Medios.</li>
        <li>Usa el titulo para identificar el trabajo realizado.</li>
        <li>Si quieres controlar el orden visual, ajusta el campo <strong>Orden</strong>.</li>
    </ol>
    <div class="rotec-gallery-picker" data-target-input="rotec-gallery-image-ids">
        <input
            type="hidden"
            id="rotec-gallery-image-ids"
            name="rotec_gallery[gallery_image_ids]"
            value="<?php echo esc_attr(implode(',', $image_ids)); ?>"
        >
        <p style="margin:14px 0 10px;">
            <button type="button" class="button button-secondary rotec-gallery-select">Seleccionar imagenes</button>
            <button type="button" class="button rotec-gallery-clear">Limpiar seleccion</button>
        </p>
        <div class="rotec-gallery-preview" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(90px,1fr));gap:10px;">
            <?php foreach ($image_ids as $image_id) : ?>
                <div style="position:relative;border:1px solid #ddd;border-radius:6px;overflow:hidden;background:#fff;">
                    <?php echo wp_get_attachment_image($image_id, [180, 180], false, ['style' => 'width:100%;height:90px;object-fit:cover;display:block;']); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <p class="description">El layout bento se organiza automaticamente en el frontend con todas las imagenes seleccionadas.</p>
    <?php
}

function rotec_render_nosotros_gallery_meta_box(WP_Post $post): void
{
    wp_nonce_field('rotec_save_nosotros_meta', 'rotec_nosotros_nonce');
    $stored_ids = (string) get_post_meta($post->ID, 'nosotros_gallery_image_ids', true);
    $image_ids  = rotec_parse_media_ids($stored_ids);
    ?>
    <p>Selecciona imagenes para la galeria bento de la pagina Nosotros.</p>
    <ol style="margin:10px 0 0 18px;">
        <li>Haz clic en <strong>Seleccionar imagenes</strong> para elegir multiples fotos desde la Biblioteca de Medios.</li>
        <li>Estas imagenes son independientes de la galeria del home.</li>
        <li>El orden que selecciones se respeta en el layout bento.</li>
    </ol>
    <div class="rotec-gallery-picker" data-target-input="rotec-nosotros-gallery-image-ids">
        <input
            type="hidden"
            id="rotec-nosotros-gallery-image-ids"
            name="rotec_nosotros[nosotros_gallery_image_ids]"
            value="<?php echo esc_attr(implode(',', $image_ids)); ?>"
        >
        <p style="margin:14px 0 10px;">
            <button type="button" class="button button-secondary rotec-gallery-select">Seleccionar imagenes</button>
            <button type="button" class="button rotec-gallery-clear">Limpiar seleccion</button>
        </p>
        <div class="rotec-gallery-preview" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(90px,1fr));gap:10px;">
            <?php foreach ($image_ids as $image_id) : ?>
                <div style="position:relative;border:1px solid #ddd;border-radius:6px;overflow:hidden;background:#fff;">
                    <?php echo wp_get_attachment_image($image_id, [180, 180], false, ['style' => 'width:100%;height:90px;object-fit:cover;display:block;']); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <p class="description">Si no seleccionas imagenes, la seccion mostrara placeholders en el frontend.</p>
    <?php
}

function rotec_save_meta_boxes(int $post_id): void
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    $post_type = get_post_type($post_id);

    if ('rt_seminar' === $post_type) {
        if (! isset($_POST['rotec_seminar_nonce']) || ! wp_verify_nonce((string) $_POST['rotec_seminar_nonce'], 'rotec_save_seminar_meta')) {
            return;
        }

        $fields = isset($_POST['rotec_seminar']) && is_array($_POST['rotec_seminar']) ? wp_unslash($_POST['rotec_seminar']) : [];
        $map    = [
            'start_date'        => 'sanitize_text_field',
            'end_date'          => 'sanitize_text_field',
            'schedule'          => 'sanitize_text_field',
            'city'              => 'sanitize_text_field',
            'venue'             => 'sanitize_text_field',
            'address'           => 'sanitize_textarea_field',
            'map_url'           => 'esc_url_raw',
            'latitude'          => 'sanitize_text_field',
            'longitude'         => 'sanitize_text_field',
            'price'             => 'sanitize_text_field',
            'price_note'        => 'sanitize_textarea_field',
            'registration_note' => 'sanitize_textarea_field',
            'payment_details'   => 'sanitize_textarea_field',
            'cta_label'         => 'sanitize_text_field',
        ];

        foreach ($map as $key => $sanitizer) {
            $value = isset($fields[$key]) ? call_user_func($sanitizer, (string) $fields[$key]) : '';

            if ('' === $value) {
                delete_post_meta($post_id, $key);
            } else {
                update_post_meta($post_id, $key, $value);
            }
        }

        update_post_meta($post_id, 'featured', isset($fields['featured']) ? '1' : '0');
    }

    if ('rt_location' === $post_type) {
        if (! isset($_POST['rotec_location_nonce']) || ! wp_verify_nonce((string) $_POST['rotec_location_nonce'], 'rotec_save_location_meta')) {
            return;
        }

        $fields = isset($_POST['rotec_location']) && is_array($_POST['rotec_location']) ? wp_unslash($_POST['rotec_location']) : [];
        $map    = [
            'city'    => 'sanitize_text_field',
            'address' => 'sanitize_textarea_field',
            'phone'   => 'sanitize_text_field',
            'email'   => 'sanitize_email',
            'hours'   => 'sanitize_text_field',
            'badge'   => 'sanitize_text_field',
            'map_url' => 'esc_url_raw',
            'latitude' => 'sanitize_text_field',
            'longitude' => 'sanitize_text_field',
        ];

        foreach ($map as $key => $sanitizer) {
            $value = isset($fields[$key]) ? call_user_func($sanitizer, (string) $fields[$key]) : '';

            if ('' === $value) {
                delete_post_meta($post_id, $key);
            } else {
                update_post_meta($post_id, $key, $value);
            }
        }

        update_post_meta($post_id, 'featured', isset($fields['featured']) ? '1' : '0');
    }

    if ('rt_gallery_item' === $post_type) {
        if (! isset($_POST['rotec_gallery_nonce']) || ! wp_verify_nonce((string) $_POST['rotec_gallery_nonce'], 'rotec_save_gallery_meta')) {
            return;
        }

        $fields = isset($_POST['rotec_gallery']) && is_array($_POST['rotec_gallery']) ? wp_unslash($_POST['rotec_gallery']) : [];
        $raw_ids = isset($fields['gallery_image_ids']) ? (string) $fields['gallery_image_ids'] : '';
        $ids     = rotec_parse_media_ids($raw_ids);

        if (empty($ids)) {
            delete_post_meta($post_id, 'gallery_image_ids');
        } else {
            update_post_meta($post_id, 'gallery_image_ids', implode(',', $ids));
        }
    }

    if ('page' === $post_type) {
        if (! isset($_POST['rotec_nosotros_nonce']) || ! wp_verify_nonce((string) $_POST['rotec_nosotros_nonce'], 'rotec_save_nosotros_meta')) {
            return;
        }

        $fields = isset($_POST['rotec_nosotros']) && is_array($_POST['rotec_nosotros']) ? wp_unslash($_POST['rotec_nosotros']) : [];
        $raw_ids = isset($fields['nosotros_gallery_image_ids']) ? (string) $fields['nosotros_gallery_image_ids'] : '';
        $ids     = rotec_parse_media_ids($raw_ids);

        if (empty($ids)) {
            delete_post_meta($post_id, 'nosotros_gallery_image_ids');
        } else {
            update_post_meta($post_id, 'nosotros_gallery_image_ids', implode(',', $ids));
        }
    }
}
add_action('save_post', 'rotec_save_meta_boxes');
