<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

function rotec_get_catalog_whatsapp_number(): string
{
    return preg_replace('/\D+/', '', ROTEC_WHATSAPP);
}

function rotec_get_catalog_shop_url(): string
{
    if (function_exists('wc_get_page_permalink')) {
        $shop_url = wc_get_page_permalink('shop');

        if (is_string($shop_url) && $shop_url !== '') {
            return $shop_url;
        }
    }

    return rotec_get_page_url('contacto', home_url('/'));
}

function rotec_catalog_bootstrap(): void
{
    remove_filter('woocommerce_add_to_cart_redirect', 'rotec_redirect_to_checkout_after_add_to_cart');
    remove_filter('woocommerce_order_button_text', 'rotec_checkout_order_button_text');
    remove_filter('woocommerce_available_payment_gateways', 'rotec_force_whatsapp_gateway', 999);
    remove_filter('woocommerce_payment_gateways', 'rotec_add_whatsapp_quote_gateway');
    remove_action('plugins_loaded', 'rotec_register_whatsapp_quote_gateway', 30);
    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);

    add_filter('woocommerce_is_purchasable', 'rotec_catalog_make_products_non_purchasable', 100, 2);
    add_filter('woocommerce_loop_add_to_cart_link', 'rotec_catalog_render_loop_product_link', 10, 3);
    add_action('woocommerce_product_options_general_product_data', 'rotec_catalog_render_pdf_fields');
    add_action('woocommerce_process_product_meta', 'rotec_catalog_save_pdf_fields');
    add_action('woocommerce_single_product_summary', 'rotec_catalog_render_product_module', 35);
    add_action('template_redirect', 'rotec_catalog_redirect_disabled_pages');
}
add_action('after_setup_theme', 'rotec_catalog_bootstrap', 30);

function rotec_catalog_make_products_non_purchasable(bool $purchasable, $product): bool
{
    if (is_admin() && ! wp_doing_ajax()) {
        return $purchasable;
    }

    unset($product);

    return false;
}

function rotec_catalog_render_loop_product_link(string $html, $product, array $args): string
{
    if (! class_exists('WC_Product') || ! $product instanceof WC_Product) {
        return $html;
    }

    $classes = array_filter(
        array_map(
            'sanitize_html_class',
            array_merge(
                ['button', 'product_type_catalog'],
                preg_split('/\s+/', (string) ($args['class'] ?? '')) ?: []
            )
        )
    );

    return sprintf(
        '<a href="%1$s" class="%2$s">%3$s</a>',
        esc_url(get_permalink($product->get_id())),
        esc_attr(implode(' ', array_unique($classes))),
        esc_html__('Ver producto', 'rotec-luxury')
    );
}

function rotec_catalog_render_pdf_fields(): void
{
    echo '<div class="options_group">';

    for ($index = 1; $index <= 2; $index++) {
        woocommerce_wp_text_input(
            [
                'id'          => '_pdf_' . $index . '_url',
                'label'       => 'URL del PDF ' . $index,
                'description' => 'Sube el archivo a Medios y pega la URL aqui.',
                'desc_tip'    => true,
                'placeholder' => 'https://',
                'type'        => 'url',
            ]
        );

        woocommerce_wp_text_input(
            [
                'id'          => '_pdf_' . $index . '_titulo',
                'label'       => 'Titulo del PDF ' . $index,
                'placeholder' => $index === 1 ? 'Ej: Ficha tecnica' : 'Ej: Manual de uso',
            ]
        );

        if ($index === 1) {
            echo '<hr style="margin:20px 0; border:0; border-top:1px solid #eee;">';
        }
    }

    echo '</div>';
}

function rotec_catalog_save_pdf_fields(int $post_id): void
{
    if (! current_user_can('edit_post', $post_id)) {
        return;
    }

    for ($index = 1; $index <= 2; $index++) {
        $url_key   = '_pdf_' . $index . '_url';
        $title_key = '_pdf_' . $index . '_titulo';

        $url = isset($_POST[$url_key]) ? esc_url_raw((string) wp_unslash($_POST[$url_key])) : '';
        $title = isset($_POST[$title_key]) ? sanitize_text_field((string) wp_unslash($_POST[$title_key])) : '';

        if ($url === '') {
            delete_post_meta($post_id, $url_key);
        } else {
            update_post_meta($post_id, $url_key, $url);
        }

        if ($title === '') {
            delete_post_meta($post_id, $title_key);
        } else {
            update_post_meta($post_id, $title_key, $title);
        }
    }
}

function rotec_catalog_get_product_documents(int $product_id): array
{
    $documents = [];

    for ($index = 1; $index <= 2; $index++) {
        $url = esc_url_raw((string) get_post_meta($product_id, '_pdf_' . $index . '_url', true));

        if ($url === '') {
            continue;
        }

        $title = sanitize_text_field((string) get_post_meta($product_id, '_pdf_' . $index . '_titulo', true));

        $documents[] = [
            'url'   => $url,
            'title' => $title !== '' ? $title : 'Documento PDF ' . $index,
        ];
    }

    return $documents;
}

function rotec_catalog_render_product_module(): void
{
    global $product;

    if (! class_exists('WC_Product') || ! $product instanceof WC_Product) {
        return;
    }

    $whatsapp_number = rotec_get_catalog_whatsapp_number();

    if ($whatsapp_number === '') {
        return;
    }

    $documents    = rotec_catalog_get_product_documents($product->get_id());
    $product_name = $product->get_name();
    $product_url  = get_permalink($product->get_id());
    $product_sku  = $product->get_sku();
    $message      = implode(
        "\n",
        array_filter(
            [
                'Hola, me interesa este producto de Rotec.',
                'Producto: ' . $product_name,
                'Cantidad: 1',
                $product_sku !== '' ? 'SKU: ' . $product_sku : '',
                is_string($product_url) && $product_url !== '' ? 'Enlace: ' . $product_url : '',
            ]
        )
    );
    ?>
    <div class="catalog-product-card" data-catalog-whatsapp>
        <?php if (! empty($documents)) : ?>
            <div class="catalog-product-documents">
                <span class="catalog-product-documents__label">Documentos del producto</span>
                <div class="catalog-product-documents__links">
                    <?php foreach ($documents as $document) : ?>
                        <a class="catalog-product-doc" href="<?php echo esc_url((string) $document['url']); ?>" target="_blank" rel="noopener">
                            <?php echo esc_html((string) $document['title']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="catalog-product-actions">
            <label class="catalog-product-qty">
                <span>Cantidad deseada</span>
                <input type="number" min="1" step="1" value="1" inputmode="numeric" data-catalog-whatsapp-qty>
            </label>

            <a
                class="button button--primary catalog-product-whatsapp"
                href="<?php echo esc_url('https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode($message)); ?>"
                target="_blank"
                rel="noopener"
                data-catalog-whatsapp-trigger
                data-wa-number="<?php echo esc_attr($whatsapp_number); ?>"
                data-wa-product="<?php echo esc_attr($product_name); ?>"
                data-wa-url="<?php echo esc_attr(is_string($product_url) ? $product_url : ''); ?>"
                data-wa-sku="<?php echo esc_attr($product_sku); ?>"
            >Solicitar por WhatsApp</a>
        </div>

        <p class="catalog-product-note">Te atendemos por WhatsApp para confirmar disponibilidad, documentos y detalles comerciales.</p>
    </div>
    <?php
}

function rotec_catalog_redirect_disabled_pages(): void
{
    if (is_admin() || wp_doing_ajax()) {
        return;
    }

    if (! function_exists('is_cart') || ! function_exists('is_checkout')) {
        return;
    }

    $is_checkout_endpoint = function_exists('is_wc_endpoint_url') && (is_wc_endpoint_url('order-pay') || is_wc_endpoint_url('order-received'));

    if (! is_cart() && (! is_checkout() || $is_checkout_endpoint)) {
        return;
    }

    wp_safe_redirect(rotec_get_catalog_shop_url());
    exit;
}
