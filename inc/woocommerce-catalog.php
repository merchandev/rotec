<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

final class Rotec_WooCommerce_Catalog
{
    private const PDF_NONCE_ACTION = 'rotec_catalog_pdf_fields';
    private const PDF_NONCE_NAME = 'rotec_catalog_pdf_nonce';

    public function __construct()
    {
        add_action('after_setup_theme', [$this, 'bootstrap'], 30);
    }

    public static function get_whatsapp_number(): string
    {
        return preg_replace('/\D+/', '', ROTEC_WHATSAPP);
    }

    public static function get_shop_url(): string
    {
        if (function_exists('wc_get_page_permalink')) {
            $shop_url = wc_get_page_permalink('shop');

            if (is_string($shop_url) && $shop_url !== '') {
                return $shop_url;
            }
        }

        return rotec_get_page_url('contacto', home_url('/'));
    }

    public function bootstrap(): void
    {
        if (! class_exists('WooCommerce')) {
            return;
        }

        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);

        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets'], 20);
        add_action('wp_enqueue_scripts', [$this, 'maybe_unload_woocommerce_assets'], 100);
        add_action('wp_head', [$this, 'output_noindex_meta'], 1);
        add_action('wp_footer', [$this, 'render_floating_cart'], 20);
        add_action('woocommerce_product_options_general_product_data', [$this, 'render_pdf_fields']);
        add_action('woocommerce_process_product_meta', [$this, 'save_pdf_fields']);
        add_action('woocommerce_single_product_summary', [$this, 'render_summary_description_fallback'], 21);
        add_action('woocommerce_single_product_summary', [$this, 'render_product_module'], 35);
        add_action('template_redirect', [$this, 'redirect_disabled_pages']);
        add_filter('woocommerce_is_purchasable', [$this, 'make_products_non_purchasable'], 100, 2);
        add_filter('woocommerce_loop_add_to_cart_link', [$this, 'render_loop_product_link'], 10, 3);
    }

    public function enqueue_frontend_assets(): void
    {
        if (is_admin()) {
            return;
        }

        wp_enqueue_script(
            'alpine-persist',
            'https://cdn.jsdelivr.net/npm/@alpinejs/persist@3.x.x/dist/cdn.min.js',
            [],
            null,
            true
        );
        wp_script_add_data('alpine-persist', 'defer', true);

        wp_enqueue_script(
            'alpine-core',
            'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js',
            ['alpine-persist'],
            null,
            true
        );
        wp_script_add_data('alpine-core', 'defer', true);

        wp_enqueue_script(
            'rotec-carrito-alpine',
            get_template_directory_uri() . '/assets/js/carrito-alpine.js',
            ['alpine-core'],
            ROTEC_THEME_VERSION,
            true
        );
        wp_script_add_data('rotec-carrito-alpine', 'defer', true);

        wp_localize_script(
            'rotec-carrito-alpine',
            'rotecCatalog',
            [
                'whatsappNumber' => self::get_whatsapp_number(),
                'shopUrl'        => self::get_shop_url(),
                'messages'       => [
                    'greeting' => 'Hola, me interesa solicitar los siguientes productos de Rotec.',
                    'closing'  => 'Quedo atento a su seguimiento.',
                    'empty'    => 'No tienes productos en tu lista de cotizacion.',
                ],
            ]
        );
    }

    public function maybe_unload_woocommerce_assets(): void
    {
        if (is_admin()) {
            return;
        }

        wp_dequeue_script('wc-cart-fragments');
        wp_deregister_script('wc-cart-fragments');

        if ($this->is_catalog_context()) {
            return;
        }

        $style_handles = [
            'woocommerce-general',
            'woocommerce-layout',
            'woocommerce-smallscreen',
            'wc-blocks-style',
            'wc-blocks-vendors-style',
            'wc-blocks-packages-style',
            'wc-blocks-style-mini-cart',
        ];

        $script_handles = [
            'woocommerce',
            'wc-add-to-cart',
            'wc-add-to-cart-variation',
            'wc-single-product',
            'js-cookie',
            'sourcebuster-js',
            'wc-order-attribution',
            'zoom',
            'flexslider',
            'photoswipe',
            'photoswipe-ui-default',
        ];

        foreach ($style_handles as $handle) {
            wp_dequeue_style($handle);
        }

        foreach ($script_handles as $handle) {
            wp_dequeue_script($handle);
        }
    }

    public function output_noindex_meta(): void
    {
        if (is_admin()) {
            return;
        }

        $is_cart_page = function_exists('is_cart') && is_cart();
        $is_checkout_page = function_exists('is_checkout') && is_checkout();
        $is_account = function_exists('is_account_page') && is_account_page();

        if (! $is_cart_page && ! $is_checkout_page && ! $is_account) {
            return;
        }

        echo '<meta name="robots" content="noindex,nofollow">' . "\n";
    }

    public function make_products_non_purchasable(bool $purchasable, $product): bool
    {
        if (is_admin() && ! wp_doing_ajax()) {
            return $purchasable;
        }

        unset($product);

        return false;
    }

    public function render_loop_product_link(string $html, $product, array $args): string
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

    public function render_pdf_fields(): void
    {
        wp_nonce_field(self::PDF_NONCE_ACTION, self::PDF_NONCE_NAME);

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
                    'placeholder' => 1 === $index ? 'Ej: Ficha tecnica' : 'Ej: Manual de uso',
                ]
            );

            if (1 === $index) {
                echo '<hr style="margin:20px 0; border:0; border-top:1px solid #eee;">';
            }
        }

        echo '</div>';
    }

    public function save_pdf_fields(int $post_id): void
    {
        if (! current_user_can('edit_post', $post_id)) {
            return;
        }

        if (
            ! isset($_POST[self::PDF_NONCE_NAME]) ||
            ! wp_verify_nonce((string) wp_unslash($_POST[self::PDF_NONCE_NAME]), self::PDF_NONCE_ACTION)
        ) {
            return;
        }

        for ($index = 1; $index <= 2; $index++) {
            $url_key = '_pdf_' . $index . '_url';
            $title_key = '_pdf_' . $index . '_titulo';
            $url = isset($_POST[$url_key]) ? esc_url_raw((string) wp_unslash($_POST[$url_key])) : '';
            $title = isset($_POST[$title_key]) ? sanitize_text_field((string) wp_unslash($_POST[$title_key])) : '';

            if ('' === $url) {
                delete_post_meta($post_id, $url_key);
            } else {
                update_post_meta($post_id, $url_key, $url);
            }

            if ('' === $title) {
                delete_post_meta($post_id, $title_key);
            } else {
                update_post_meta($post_id, $title_key, $title);
            }
        }
    }

    public function render_product_module(): void
    {
        global $product;

        if (! class_exists('WC_Product') || ! $product instanceof WC_Product) {
            return;
        }

        $product_name = (string) $product->get_name();
        $product_url = get_permalink($product->get_id());
        $product_payload = [
            'id'     => $product->get_id(),
            'nombre' => $product_name,
            'sku'    => (string) $product->get_sku(),
            'url'    => is_string($product_url) ? $product_url : '',
        ];
        $product_x_data = sprintf(
            'rotecCatalogProduct(%s)',
            wp_json_encode($product_payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        );
        $documents = $this->get_product_documents($product->get_id());
        ?>
        <div
            class="catalog-product-card"
            x-data="<?php echo esc_attr($product_x_data); ?>"
        >
            <div class="catalog-product-card__intro">
                <span class="section-kicker">Catalogo WhatsApp</span>
                <h3>Arma tu solicitud en segundos</h3>
            </div>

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
                    <span>Cantidad</span>
                    <input type="number" min="1" step="1" inputmode="numeric" x-model.number="cantidad">
                </label>

                <button class="button button--primary catalog-product-add" type="button" @click.prevent="agregar()">
                    Agregar a mi pedido
                </button>
            </div>

            <p class="catalog-product-note">
                Guarda este producto en tu lista y envia una sola solicitud por WhatsApp cuando termines de explorar el catalogo.
            </p>
        </div>
        <?php
    }

    public function render_summary_description_fallback(): void
    {
        global $post, $product;

        if (
            ! $post instanceof WP_Post ||
            ! class_exists('WC_Product') ||
            ! $product instanceof WC_Product ||
            has_excerpt($product->get_id())
        ) {
            return;
        }

        $summary = wp_trim_words(
            wp_strip_all_tags((string) $post->post_content),
            42,
            '...'
        );

        if ('' === trim($summary)) {
            return;
        }
        ?>
        <div class="woocommerce-product-details__short-description catalog-product-description-fallback">
            <p><?php echo esc_html($summary); ?></p>
        </div>
        <?php
    }

    public function render_floating_cart(): void
    {
        if (is_admin()) {
            return;
        }
        ?>
        <div class="catalog-quote" x-data="{ abierto: false }" x-cloak @rotec-catalog-open.window="abierto = true">
            <button
                class="catalog-quote__toggle"
                type="button"
                x-show="$store.carrito.totalArticulos > 0"
                x-transition.opacity.scale
                @click="abierto = true"
                aria-controls="rotec-catalog-quote-panel"
            >
                <span>Ver pedido</span>
                <strong x-text="$store.carrito.totalArticulos"></strong>
            </button>

            <div
                class="catalog-quote__overlay"
                x-show="abierto"
                x-transition.opacity
                @keydown.escape.window="abierto = false"
            >
                <button class="catalog-quote__backdrop" type="button" @click="abierto = false" aria-label="Cerrar lista"></button>

                <section
                    id="rotec-catalog-quote-panel"
                    class="catalog-quote__panel"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Lista de cotizacion"
                    @click.away="abierto = false"
                >
                    <div class="catalog-quote__header">
                        <div>
                            <span class="section-kicker">Lista persistente</span>
                            <h3>Tu cotizacion</h3>
                        </div>
                        <button class="catalog-quote__close" type="button" @click="abierto = false" aria-label="Cerrar">
                            &times;
                        </button>
                    </div>

                    <div class="catalog-quote__body">
                        <template x-if="$store.carrito.items.length === 0">
                            <p class="catalog-quote__empty">No tienes productos en tu lista de cotizacion.</p>
                        </template>

                        <ul class="catalog-quote__list" x-show="$store.carrito.items.length > 0">
                            <template x-for="(item, index) in $store.carrito.items" :key="item.key || index">
                                <li class="catalog-quote__item">
                                    <div class="catalog-quote__item-copy">
                                        <strong x-text="item.nombre"></strong>
                                        <p x-show="item.sku">
                                            <span>SKU: </span>
                                            <span x-text="item.sku"></span>
                                        </p>
                                        <a x-show="item.url" :href="item.url" target="_blank" rel="noopener">Ver producto</a>
                                    </div>

                                    <div class="catalog-quote__item-meta">
                                        <span x-text="item.cantidad + 'x'"></span>
                                        <button type="button" @click="$store.carrito.eliminar(index)">Quitar</button>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>

                    <div class="catalog-quote__footer">
                        <button class="button button--ghost" type="button" @click="abierto = false">Seguir viendo</button>
                        <button class="button button--ghost" type="button" x-show="$store.carrito.items.length > 0" @click="$store.carrito.vaciar()">
                            Vaciar lista
                        </button>
                        <button
                            class="button button--primary"
                            type="button"
                            x-show="$store.carrito.items.length > 0"
                            @click="$store.carrito.enviarWhatsApp(); abierto = false"
                        >
                            Enviar por WhatsApp
                        </button>
                    </div>
                </section>
            </div>
        </div>
        <?php
    }

    public function redirect_disabled_pages(): void
    {
        if (is_admin() || wp_doing_ajax()) {
            return;
        }

        if (! function_exists('is_cart') || ! function_exists('is_checkout')) {
            return;
        }

        $is_cart_page = is_cart();
        $is_checkout_page = is_checkout();
        $is_checkout_endpoint = function_exists('is_wc_endpoint_url') && (is_wc_endpoint_url('order-pay') || is_wc_endpoint_url('order-received'));

        if (! $is_cart_page && (! $is_checkout_page || $is_checkout_endpoint)) {
            return;
        }

        wp_safe_redirect(self::get_shop_url());
        exit;
    }

    private function get_product_documents(int $product_id): array
    {
        $documents = [];

        for ($index = 1; $index <= 2; $index++) {
            $url = esc_url_raw((string) get_post_meta($product_id, '_pdf_' . $index . '_url', true));

            if ('' === $url) {
                continue;
            }

            $title = sanitize_text_field((string) get_post_meta($product_id, '_pdf_' . $index . '_titulo', true));

            $documents[] = [
                'url'   => $url,
                'title' => '' !== $title ? $title : 'Documento PDF ' . $index,
            ];
        }

        return $documents;
    }

    private function is_catalog_context(): bool
    {
        return (function_exists('is_shop') && is_shop()) ||
            (function_exists('is_product') && is_product()) ||
            (function_exists('is_product_taxonomy') && is_product_taxonomy()) ||
            (function_exists('is_woocommerce') && is_woocommerce());
    }
}

function rotec_get_catalog_whatsapp_number(): string
{
    return Rotec_WooCommerce_Catalog::get_whatsapp_number();
}

function rotec_get_catalog_shop_url(): string
{
    return Rotec_WooCommerce_Catalog::get_shop_url();
}

new Rotec_WooCommerce_Catalog();
