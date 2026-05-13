<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

global $product;

$product_id     = $product instanceof WC_Product ? $product->get_id() : get_the_ID();
$category_names = [];
$product_badges = [];
$document_count = 0;

if ($product instanceof WC_Product && function_exists('wc_get_product_terms')) {
    $category_names = wc_get_product_terms($product_id, 'product_cat', ['fields' => 'names']);
    if (is_wp_error($category_names)) {
        $category_names = [];
    }
}

foreach ([1, 2] as $document_index) {
    if ('' !== trim((string) get_post_meta($product_id, '_pdf_' . $document_index . '_url', true))) {
        $document_count++;
    }
}

foreach (array_slice(array_filter(array_map('trim', $category_names)), 0, 2) as $category_name) {
    $product_badges[] = $category_name;
}

$sku = $product instanceof WC_Product ? trim((string) $product->get_sku()) : '';
if ('' !== $sku) {
    $product_badges[] = 'SKU ' . $sku;
}

// Descripción larga del producto (post_content)
$long_description = '';
$post_obj         = get_post($product_id);
if ($post_obj instanceof WP_Post && '' !== trim($post_obj->post_content)) {
    $long_description = apply_filters('the_content', $post_obj->post_content);
}

// Descripción corta (excerpt)
$short_description = '';
if ($product instanceof WC_Product) {
    $short_description = $product->get_short_description();
}

do_action('woocommerce_before_single_product');

if (post_password_required()) {
    echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class('rotec-product-layout', $product); ?>>

    <div class="rotec-product-layout__row">

        <!-- Columna izquierda: galería y datos rápidos -->
        <div class="rotec-product-layout__media">

            <?php if (! empty($product_badges)) : ?>
                <div class="rotec-product-layout__badges" aria-label="Datos clave del producto">
                    <?php foreach ($product_badges as $badge) : ?>
                        <span class="rotec-product-layout__badge"><?php echo esc_html($badge); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="rotec-product-layout__media-frame">
                <?php do_action('woocommerce_before_single_product_summary'); ?>
            </div>

            <!-- Datos rápidos -->
            <div class="rotec-product-layout__facts" aria-label="Resumen comercial">
                <article class="rotec-product-layout__fact">
                    <span>Familia</span>
                    <strong><?php echo esc_html(! empty($category_names) ? implode(' / ', array_slice($category_names, 0, 2)) : 'Acabado decorativo'); ?></strong>
                </article>
                <article class="rotec-product-layout__fact">
                    <span>Documentación</span>
                    <strong><?php echo $document_count > 0
                        ? esc_html(sprintf('%d archivo%s disponible%s', $document_count, 1 === $document_count ? '' : 's', 1 === $document_count ? '' : 's'))
                        : 'Ficha técnica bajo solicitud'; ?></strong>
                </article>
                <article class="rotec-product-layout__fact">
                    <span>Cotización</span>
                    <strong>Directa vía WhatsApp sin intermediarios</strong>
                </article>
            </div>

        </div>

        <!-- Columna derecha: nombre, descripción corta, acción WhatsApp -->
        <div class="rotec-product-layout__summary">
            <div class="rotec-product-layout__summary-card">
                <div class="summary entry-summary">
                    <?php
                    // Se disparan: product_title (10), rating (11), short_desc (20), meta (40)
                    // Se omite price (10) y add_to_cart (30) — ya removidos en catalog.php
                    remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20);
                    do_action('woocommerce_single_product_summary');
                    ?>
                </div>
            </div>
        </div>

    </div><!-- /.rotec-product-layout__row -->

    <!-- Sección de contenido ampliado: layout vertical en lugar de tabs -->
    <div class="rotec-product-layout__after rotec-product-sections">

        <?php
        // Mostrar atributos/especificaciones (antes en "Additional information")
        if ($product instanceof WC_Product) :
            $attributes = $product->get_attributes();
            if (! empty($attributes)) :
        ?>
            <section class="rotec-product-section" id="rotec-especificaciones">
                <div class="rotec-product-section__header">
                    <h2 class="rotec-product-section__title">Especificaciones técnicas</h2>
                </div>
                <div class="rotec-product-section__body">
                    <table class="rotec-product-specs">
                        <tbody>
                        <?php foreach ($attributes as $attribute) : ?>
                            <?php if (! $attribute->get_visible()) { continue; } ?>
                            <tr>
                                <th><?php echo esc_html(wc_attribute_label($attribute->get_name(), $product)); ?></th>
                                <td><?php
                                    if ($attribute->is_taxonomy()) {
                                        $terms = wp_get_post_terms($product_id, $attribute->get_name(), ['fields' => 'names']);
                                        echo esc_html(is_array($terms) ? implode(', ', $terms) : '');
                                    } else {
                                        echo esc_html(implode(', ', $attribute->get_options()));
                                    }
                                ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php
            endif;
        endif;
        ?>

    </div><!-- /.rotec-product-sections -->

</div><!-- /.rotec-product-layout -->

<?php do_action('woocommerce_after_single_product'); ?>
