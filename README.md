# Rotec Corporativo

Tema WordPress corporativo para Rotec con enfoque comercial, paginas administrables, locaciones con mapa, galerias visuales y catalogo WooCommerce orientado a cotizacion por WhatsApp.

## Informacion general

- **Nombre del tema:** Rotec Corporativo
- **Text Domain:** `rotec-luxury`
- **Version actual:** `1.2.2`
- **Requiere WordPress:** `6.4+`
- **Probado hasta:** `6.8`
- **Requiere PHP:** `8.0+`

## Objetivo del tema

Este tema cubre dos necesidades principales:

1. Presentar la marca Rotec como sitio corporativo.
2. Usar WooCommerce como catalogo comercial con cierre por WhatsApp en lugar de checkout tradicional.

## Stack tecnico

- **CMS:** WordPress
- **Catalogo:** WooCommerce
- **Frontend:** PHP + CSS + JavaScript vanilla + Alpine.js
- **Persistencia local:** `@alpinejs/persist`
- **Mapas:** Leaflet + OpenStreetMap
- **Formularios:** flujo nativo con `admin-post.php`
- **Persistencia de leads:** Custom Post Type `rt_form_entry`
- **Build tooling:** Vite

## Funcionalidades principales

### Sitio corporativo

- Home personalizada con secciones comerciales.
- Pagina de Nosotros con narrativa de marca y galeria independiente.
- Pagina de Contacto con formulario y locaciones.
- Header y footer personalizados.

### Locaciones

- Custom Post Type `rt_location`.
- Gestion desde WordPress.
- Metadatos por sucursal:
  - ciudad
  - direccion
  - telefono
  - email
  - horarios
  - badge visual
  - URL de mapa opcional
  - latitud / longitud
  - destacada o no
- Visualizacion en frontend con buscador, tarjetas y mapa interactivo.

### Galerias

- Custom Post Type `rt_gallery_item` para trabajos realizados.
- Seleccion multiple de imagenes desde la biblioteca de medios.
- Galeria bento en home.
- Galeria bento independiente para la pagina Nosotros mediante metabox propia.

### Formularios y leads

- Formulario de contacto renderizado desde PHP.
- Proteccion con nonce y honeypot.
- Guarda leads en el CPT `rt_form_entry`.
- Envia correo al email administrador del sitio.

### WooCommerce como catalogo WhatsApp

- WooCommerce se usa como catalogo visual y administrativo.
- Los productos no siguen flujo normal de compra.
- El frontend del producto muestra:
  - documentos PDF opcionales
  - input de cantidad
  - boton para anadir a la lista persistente
- El carrito flotante consolida multiples productos y envia un solo mensaje por WhatsApp.
- Carrito y checkout se redirigen al catalogo.

## Estructura del tema

```text
rotec-luxury/
|-- .gitignore
|-- README.md
|-- archive.php
|-- footer.php
|-- front-page.php
|-- functions.php
|-- header.php
|-- index.php
|-- package-lock.json
|-- package.json
|-- page.php
|-- single-product.php
|-- single.php
|-- style.css
|-- vite.config.js
|-- woocommerce.php
|-- assets/
|   |-- css/
|   |   `-- main.css
|   |-- js/
|   |   |-- admin-gallery.js
|   |   |-- carrito-alpine.js
|   |   `-- theme.js
|   `-- vendor/
|       `-- leaflet/
|-- inc/
|   |-- form-handler.php
|   |-- helpers.php
|   |-- meta-boxes.php
|   |-- post-types.php
|   |-- setup.php
|   |-- starter-content.php
|   |-- woocommerce-catalog.php
|   `-- woocommerce-whatsapp.php
`-- templates/
    |-- page-contacto.php
    `-- page-nosotros.php
```

## Archivos clave

### `functions.php`

Punto de entrada del tema. Define constantes globales y carga los modulos desde `inc/`.

Constantes actuales:

- `ROTEC_THEME_VERSION`
- `ROTEC_PHONE`
- `ROTEC_WHATSAPP`
- `ROTEC_EMAIL`

### `inc/setup.php`

Configuracion base del tema:

- `add_theme_support`
- tamanos de imagen
- menus
- assets globales
- clases del `body`
- ajustes de layout WooCommerce
- favicon
- versionado de CSS con `filemtime`

### `inc/helpers.php`

Utilidades del tema:

- logo y favicon
- URLs de paginas clave
- datos de locaciones
- tiles de tienda
- parsing de galerias
- hero de paginas internas

### `inc/post-types.php`

Registra los CPTs:

- `rt_location`
- `rt_gallery_item`
- `rt_form_entry`

### `inc/meta-boxes.php`

Define las metaboxes para:

- detalles de locaciones
- galerias de trabajos realizados
- galeria de la pagina Nosotros

### `inc/form-handler.php`

Maneja:

- render del formulario
- shortcode `[rotec_contact_form]`
- validacion y guardado de leads
- envio de email

### `inc/starter-content.php`

Genera contenido base al activar el tema:

- paginas iniciales
- locaciones semilla
- trabajos realizados semilla
- navegacion principal y footer
- pagina de tienda si WooCommerce esta activo

### `inc/woocommerce-catalog.php`

Modulo actual del catalogo WhatsApp.

Responsabilidades:

- inicializar el flujo WooCommerce como catalogo
- cargar Alpine.js y `@alpinejs/persist`
- renderizar carrito flotante global
- desactivar compra publica estandar
- reemplazar botones en loop
- agregar campos PDF a productos
- proteger el guardado de PDFs con nonce
- redirigir carrito y checkout al catalogo
- emitir `noindex,nofollow` para rutas WooCommerce fantasma
- descargar assets WooCommerce innecesarios fuera del contexto de catalogo

### `inc/woocommerce-whatsapp.php`

Archivo legado del flujo anterior.

Actualmente **no se carga desde `functions.php`** y se conserva solo como referencia historica. No debe reactivarse sin revisar conflictos con `inc/woocommerce-catalog.php`.

## Plantillas del frontend

### `front-page.php`

Renderiza la home principal con:

- hero
- bloque quienes somos
- ventajas
- preview de productos
- bloque de valor comercial
- sucursales con mapa
- galeria de trabajos
- CTA con formulario

### `templates/page-nosotros.php`

Incluye:

- hero interno
- historia de marca
- promesa de marca
- bloque de garantia
- galeria bento independiente
- oficinas destacadas con mapa

### `templates/page-contacto.php`

Incluye:

- hero interno
- contenido editorial
- datos de contacto
- formulario
- mapa de sucursales

### `woocommerce.php`

Wrapper general para vistas WooCommerce.

### `single-product.php`

Wrapper para ficha individual de producto usando la salida de WooCommerce dentro del layout del tema.

## Flujo administrativo

### 1. Activar el tema

Al activar el tema, se marca una semilla pendiente y en `admin_init` se crean automaticamente:

- pagina `Inicio`
- pagina `Nosotros`
- pagina `Contacto`
- locaciones base
- trabajos realizados base
- menus
- pagina de tienda si WooCommerce esta activo

### 2. Gestionar locaciones

Menu de administracion:

- **Locaciones**

Campos disponibles:

- Ciudad / Estado
- Direccion completa
- Telefono
- Email
- Horarios / nota
- Badge visual
- URL de mapa
- Latitud
- Longitud
- Destacada

### 3. Gestionar trabajos realizados

Menu:

- **Trabajos realizados**

Se puede:

- definir titulo y extracto
- asignar imagen destacada
- seleccionar multiples imagenes desde medios

Estas imagenes alimentan la galeria del home.

### 4. Gestionar galeria de Nosotros

La pagina `Nosotros` tiene una metabox especifica para elegir sus propias imagenes, independientes del home.

### 5. Gestionar leads

Menu:

- **Leads y Formularios**

Cada envio se guarda como un post del tipo `rt_form_entry`.

### 6. Gestionar catalogo WooCommerce

WooCommerce sigue siendo la base administrativa de productos:

- imagenes
- titulo
- descripcion
- categorias
- atributos
- precio informativo

#### PDFs por producto

En la pestaña **General** del producto aparecen 4 campos nuevos:

- `URL del PDF 1`
- `Titulo del PDF 1`
- `URL del PDF 2`
- `Titulo del PDF 2`

El guardado se protege con nonce y los documentos se muestran en la ficha de producto si estan cargados.

## Flujo del catalogo WhatsApp

### En tienda y categorias

- los botones publicos llevan a la ficha de producto
- no se usa flujo tradicional de compra

### En producto individual

Se muestra un bloque comercial con:

- documentos PDF si existen
- input de cantidad
- boton `Anadir a la lista de cotizacion`

### Carrito reactivo global

El tema incluye un carrito flotante con Alpine.js:

- persiste en `localStorage`
- acumula productos entre paginas
- permite quitar items o vaciar la lista
- consolida los productos en un solo mensaje
- envia la lista por WhatsApp

### Rutas deshabilitadas

En el flujo publico:

- `cart`
- `checkout`

Ambas se redirigen al catalogo o a la URL comercial definida.

### Noindex

Las paginas fantasma de WooCommerce reciben:

- `noindex,nofollow`

Aplicado a:

- carrito
- checkout
- mi cuenta

## JavaScript del tema

### `assets/js/theme.js`

Gestiona:

- header sticky
- menu movil
- mapa interactivo de locaciones
- lightbox de galerias
- animaciones reveal

### `assets/js/carrito-alpine.js`

Gestiona:

- store global Alpine `carrito`
- persistencia local con `@alpinejs/persist`
- agregado y eliminacion de productos
- total reactivo de articulos
- envio consolidado a WhatsApp
- componente `rotecCatalogProduct(...)` para la ficha de producto

### `assets/js/admin-gallery.js`

Se usa en administracion para:

- abrir el selector de medios
- hidratar previews de galerias
- guardar IDs de imagenes

## CSS del tema

### `assets/css/main.css`

Incluye:

- variables de diseno
- layout global
- hero
- tarjetas
- formularios
- mapas
- galerias bento
- WooCommerce
- modulo de producto del catalogo
- carrito flotante reactivo
- utilidades como `[x-cloak]`

## Requisitos de instalacion

### Requisitos minimos

- WordPress `6.4+`
- PHP `8.0+`

### Recomendado

- WooCommerce activo si se va a usar catalogo
- logo configurado desde WordPress
- icono del sitio configurado desde WordPress
- imagenes reales cargadas en medios para reemplazar fallbacks
- Node.js si se va a trabajar con Vite

## Instalacion

1. Copiar la carpeta del tema dentro de:

```text
wp-content/themes/rotec-luxury
```

2. Activar el tema desde WordPress.

3. Verificar que existan o se generen:

- Inicio
- Nosotros
- Contacto
- Tienda

4. Activar WooCommerce si se usara catalogo de productos.

5. Revisar el numero configurado en:

```php
define('ROTEC_WHATSAPP', '524791018471');
```

## Configuracion recomendada despues de instalar

### Branding

- definir logo personalizado
- definir icono del sitio

### Contenido

- revisar textos de paginas semilla
- revisar locaciones
- revisar trabajos realizados

### WooCommerce

- cargar productos
- asignar categorias
- agregar PDFs

## Theme mods utilizados actualmente

El tema consulta varias `theme_mod` para imagenes comerciales:

- `rotec_hero_image`
- `rotec_about_image`
- `rotec_advantage_1_image`
- `rotec_advantage_2_image`
- `rotec_advantage_3_image`
- `rotec_advantage_4_image`
- `rotec_shop_tile_1_image`
- `rotec_shop_tile_2_image`
- `rotec_shop_tile_3_image`

### Importante

Actualmente el proyecto **no incluye un registro propio del Customizer** para estos campos. Eso significa que:

- pueden establecerse por codigo
- pueden establecerse desde otro plugin o implementacion custom
- si no se configuran, el tema usa sus valores por defecto

## Consideraciones tecnicas importantes

### 1. Refactor OOP

La capa del catalogo WooCommerce ya fue movida a una clase PHP:

- `Rotec_WooCommerce_Catalog`

El resto del tema todavia conserva modulos procedurales, por lo que la migracion a OOP queda iniciada pero no completada en todo el proyecto.

### 2. Productos variables

El carrito Alpine actual esta preparado para catalogo basico. Si se quiere soportar variaciones elegidas por el usuario, hay que extender el payload del producto y la UI de seleccion.

### 3. Fallbacks de logo / favicon

Los helpers esperan rutas fallback dentro de `assets/images/`. Si se va a depender de esos fallbacks, conviene crear esa carpeta y subir los archivos correspondientes.

### 4. Imagenes por defecto

Algunas imagenes fallback todavia dependen de URLs externas. Para un entorno productivo estable, se recomienda migrarlas a la biblioteca del sitio o a assets locales.

### 5. Cache de CSS

`main.css` ya no se encola con `time()`. Ahora se versiona con `filemtime`, lo que permite cache agresiva sin perder actualizacion automatica al modificar el archivo.

### 6. Assets WooCommerce

El tema descarga scripts y estilos WooCommerce innecesarios fuera del contexto del catalogo y desactiva `wc-cart-fragments` para evitar peticiones AJAX que ya no aportan al flujo comercial.

## Desarrollo y mantenimiento

### Entorno Node y bundling

El proyecto incluye un setup base con Vite:

- `package.json`
- `package-lock.json`
- `vite.config.js`

Instalacion:

```powershell
npm install
```

Desarrollo:

```powershell
npm run dev
```

Build:

```powershell
npm run build
```

La compilacion genera `dist/` con manifest y assets minificados. Hoy el tema sigue encolando los assets fuente de `assets/`; el pipeline Vite queda preparado para una integracion posterior con manifest si se desea completar la migracion.

### Validacion rapida de sintaxis PHP

Desde PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

### Validacion rapida de JavaScript

```powershell
node --check assets\js\carrito-alpine.js
node --check assets\js\theme.js
```

### Inicializar repositorio Git

```powershell
git init
git add .
git commit -m "Initial commit: rotec-luxury theme"
```

## Recomendaciones futuras

- migrar CPTs y metaboxes restantes a OOP
- integrar el manifest de Vite a los `enqueue` de WordPress
- mover fallbacks externos a medios locales
- ampliar soporte para productos variables en Alpine
- reemplazar URLs manuales de PDF por selector de medios
- eliminar archivos legados que ya no se usan

## Licencia y autoria

- **Autor:** Rotec Engineering
- **Theme URI:** `https://rotecsite.com`
- **Author URI:** `https://rotecsite.com`

## Resumen operativo

Este tema combina:

- sitio corporativo
- gestion de sucursales
- galerias administrables
- formulario de leads
- catalogo WooCommerce convertido en canal de venta por WhatsApp
- carrito reactivo persistente en frontend

La arquitectura esta pensada para que el contenido se administre desde WordPress y la conversion comercial ocurra fuera del checkout, directamente en conversacion con el equipo de ventas.
