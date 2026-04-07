<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

// 1. Cambiar el texto del botón de "Añadir al carrito" en archivos de tienda y productos
add_filter('woocommerce_product_single_add_to_cart_text', 'rotec_custom_cart_button_text');
add_filter('woocommerce_product_add_to_cart_text', 'rotec_custom_cart_button_text');
function rotec_custom_cart_button_text(): string {
    return 'Añadir a mi Cotización';
}

// 2. Remover el botón estándar "Proceder al Checkout" del Carrito
remove_action('woocommerce_proceed_to_checkout', 'woocommerce_button_proceed_to_checkout', 20);

// 3. Agregar el botón personalizado de Checkout vía WhatsApp
add_action('woocommerce_proceed_to_checkout', 'rotec_whatsapp_checkout_button', 20);
function rotec_whatsapp_checkout_button(): void {
    if (! function_exists('WC') || null === WC()->cart) {
        return;
    }

    $cart = WC()->cart;
    if ($cart->is_empty()) {
        return;
    }

    $phone = '524791018471';
    // Mensaje base
    $message = "Hola equipo Rotec! 👋\nMe interesa formalizar una compra de los siguientes productos:\n\n";

    // Recorrer el carrito
    foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
        $product = $cart_item['data'];
        if (! $product instanceof WC_Product) {
            continue;
        }
        $name = wp_strip_all_tags($product->get_name());
        $qty  = $cart_item['quantity'];
        
        $price_float = wc_get_price_to_display($product, ['qty' => 1]);
        $price = wp_strip_all_tags(wc_price($price_float));
        
        $message .= "🛒 {$qty}x {$name} ({$price})\n";
    }

    $total = wp_strip_all_tags(wc_price(WC()->cart->get_total('edit')));
    $message .= "\n*Total estimado:* {$total}\n\nQuedo a la espera de su confirmación y asesoría.";

    $whatsapp_url = 'https://api.whatsapp.com/send?phone=' . urlencode($phone) . '&text=' . rawurlencode($message);

    echo '<a href="' . esc_url($whatsapp_url) . '" target="_blank" class="button alt wc-forward button--whatsapp" style="background: #25D366; box-shadow: 0 12px 30px rgba(37,211,102,0.3); border:0; display:flex; align-items:center; justify-content:center; gap: 10px; font-size: 1.1rem; min-height: 56px; border-radius: 999px;">';
    echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>';
    echo 'Confirmar pedido vía WhatsApp</a>';
}

// 4. Bloquear la página normal de Checkout redirigiendo de vuelta al carrito si intentan entrar.
add_action('template_redirect', 'rotec_redirect_checkout');
function rotec_redirect_checkout(): void {
    if (is_checkout() && ! is_wc_endpoint_url('order-pay') && ! is_wc_endpoint_url('order-received')) {
        wp_safe_redirect(wc_get_cart_url());
        exit;
    }
}
