import { resolve } from "node:path";
import { defineConfig } from "vite";

export default defineConfig({
  publicDir: false,
  build: {
    manifest: true,
    outDir: "dist",
    emptyOutDir: true,
    rollupOptions: {
      input: {
        theme: resolve(__dirname, "assets/js/theme.js"),
        cart: resolve(__dirname, "assets/js/carrito-alpine.js"),
        adminGallery: resolve(__dirname, "assets/js/admin-gallery.js"),
        styles: resolve(__dirname, "assets/css/main.css"),
      },
      output: {
        entryFileNames: "js/[name].js",
        chunkFileNames: "js/[name]-[hash].js",
        assetFileNames: ({ name }) => {
          if ((name || "").endsWith(".css")) {
            return "css/[name][extname]";
          }

          return "assets/[name]-[hash][extname]";
        },
      },
    },
  },
});
