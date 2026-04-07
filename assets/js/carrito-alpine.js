document.addEventListener("alpine:init", () => {
  const config = window.rotecCatalog || {};

  const normalizeQuantity = (value) => {
    const parsed = Number.parseInt(value, 10);
    return Number.isInteger(parsed) && parsed > 0 ? parsed : 1;
  };

  const buildItem = (product) => {
    const item = product || {};
    const id = Number.parseInt(item.id, 10) || 0;
    const nombre = String(item.nombre || "Producto Rotec");
    const sku = String(item.sku || "");
    const url = String(item.url || "");
    const variation = String(item.variation || "");
    const key = [id || nombre, sku, variation].filter(Boolean).join(":");

    return {
      id,
      key,
      nombre,
      sku,
      url,
      cantidad: normalizeQuantity(item.cantidad),
    };
  };

  Alpine.store("carrito", {
    items: Alpine.$persist([]).as("rotec-catalog-cart"),

    get totalArticulos() {
      return this.items.reduce((total, item) => total + normalizeQuantity(item.cantidad), 0);
    },

    agregar(producto) {
      const item = buildItem(producto);
      const existing = this.items.find((entry) => String(entry.key) === String(item.key));

      if (existing) {
        existing.cantidad = normalizeQuantity(existing.cantidad) + item.cantidad;
      } else {
        this.items.push(item);
      }

      window.dispatchEvent(new CustomEvent("rotec-catalog-open"));
    },

    eliminar(index) {
      this.items.splice(index, 1);
    },

    vaciar() {
      this.items = [];
    },

    enviarWhatsApp() {
      const phone = String(config.whatsappNumber || "").replace(/\D+/g, "");

      if (!phone || !this.items.length) {
        return;
      }

      const lines = [
        String(config.messages?.greeting || "Hola, me interesa solicitar los siguientes productos de Rotec."),
        "",
      ];

      this.items.forEach((item) => {
        lines.push(`- ${normalizeQuantity(item.cantidad)}x ${item.nombre}`);

        if (item.sku) {
          lines.push(`  SKU: ${item.sku}`);
        }

        if (item.url) {
          lines.push(`  Enlace: ${item.url}`);
        }
      });

      lines.push("");
      lines.push(String(config.messages?.closing || "Quedo atento a su seguimiento."));

      const whatsappUrl = `https://wa.me/${phone}?text=${encodeURIComponent(lines.join("\n"))}`;
      const popup = window.open(whatsappUrl, "_blank", "noopener");

      if (!popup) {
        window.location.href = whatsappUrl;
      }
    },
  });

  Alpine.data("rotecCatalogProduct", (producto) => ({
    cantidad: 1,
    producto,

    agregar() {
      this.$store.carrito.agregar({
        ...this.producto,
        cantidad: this.cantidad,
      });

      this.cantidad = 1;
    },
  }));
});
