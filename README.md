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

Este tema fue construido para cubrir dos necesidades principales:

1. Presentar la marca Rotec como sitio corporativo.
2. Usar WooCommerce como catalogo de productos, pero con conversion comercial via WhatsApp en lugar de checkout tradicional.

## Stack tecnico

- **CMS:** WordPress
- **Catalogo:** WooCommerce
- **Frontend:** PHP + CSS + JavaScript vanilla
- **Mapas:** Leaflet + OpenStreetMap
- **Formularios:** flujo nativo con `admin-post.php`
- **Persistencia de leads:** Custom Post Type `rt_form_entry`

## Funcionalidades principales

### Sitio corporativo

- Home personalizada con secciones comerciales.
- Pagina de Nosotros con narrativa de marca y galeria independiente.
- Pagina de Contacto con formulario y locaciones.
- Header y footer personalizados.

### Locaciones

- Custom Post Type `rt_location`.
- Gestion desde el administrador de WordPress.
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
- Galeria bento independiente para la pagina Nosotros mediante metabox en la propia pagina.

### Formularios y leads

- Formulario de contacto renderizado desde PHP.
- Proteccion basica con nonce y honeypot.
- Guarda leads en el CPT `rt_form_entry`.
- Envia correo al email administrador del sitio.

### WooCommerce como catalogo WhatsApp

- WooCommerce se usa como catalogo visual y administrativo.
- Los productos no siguen flujo normal de compra.
- El frontend del producto muestra:
  - cantidad deseada
  - boton de solicitud por WhatsApp
  - hasta 2 documentos PDF por producto
- Se deshabilitan carrito y checkout para el flujo publico.

## Estructura del tema

```text
rotec-luxury/
├── assets/
│   ├── css/
│   │   └── main.css
│   ├── js/
│   │   ├── admin-gallery.js
│   │   └── theme.js
│   └── vendor/
│       └── leaflet/
├── inc/
│   ├── form-handler.php
│   ├── helpers.php
│   ├── meta-boxes.php
│   ├── post-types.php
│   ├── setup.php
│   ├── starter-content.php
│   ├── woocommerce-catalog.php
│   └── woocommerce-whatsapp.php
├── templates/
│   ├── page-contacto.php
│   └── page-nosotros.php
├── archive.php
├── footer.php
├── front-page.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── single-product.php
├── single.php
├── style.css
└── woocommerce.php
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

Contiene la configuracion base del tema:

- `add_theme_support`
- tamanos de imagen
- menus
- assets globales
- clases del `body`
- ajustes de layout WooCommerce
- favicon

### `inc/helpers.php`

Agrupa utilidades del tema:

- logo y favicon
- URLs de paginas clave
- datos de locaciones
- tiles de tienda
- parsing de galerias
- hero de paginas internas

### `inc/post-types.php`

Registra los Custom Post Types:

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

Modulo actual de catalogo WhatsApp.

Responsabilidades:

- desactivar compra publica estandar
- reemplazar botones en loop
- agregar campos PDF a productos
- renderizar CTA de WhatsApp en producto simple
- redirigir carrito y checkout al catalogo

### `inc/woocommerce-whatsapp.php`

Archivo legado del flujo anterior.

Actualmente **no se carga desde `functions.php`** y quedo en el proyecto solo como referencia historica. No debe reactivarse sin revisar conflictos con `inc/woocommerce-catalog.php`.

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

## 1. Activar el tema

Al activar el tema, se marca una semilla pendiente y en `admin_init` se crean automaticamente:

- pagina `Inicio`
- pagina `Nosotros`
- pagina `Contacto`
- locaciones base
- trabajos realizados base
- menus
- pagina de tienda si WooCommerce esta activo

## 2. Gestionar locaciones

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

## 3. Gestionar trabajos realizados

Menu:

- **Trabajos realizados**

Se pueden:

- definir titulo y extracto
- asignar imagen destacada
- seleccionar multiples imagenes desde medios

Estas imagenes alimentan la galeria del home.

## 4. Gestionar galeria de Nosotros

La pagina `Nosotros` tiene una metabox especifica para elegir sus propias imagenes, independientes del home.

## 5. Gestionar leads

Menu:

- **Leads y Formularios**

Cada envio se guarda como un post del tipo `rt_form_entry`.

## 6. Gestionar catalogo WooCommerce

WooCommerce sigue siendo la base administrativa de productos:

- imagenes
- titulo
- descripcion
- categorias
- atributos
- precio informativo

### PDFs por producto

En la pestaña **General** del producto aparecen 4 campos nuevos:

- `URL del PDF 1`
- `Titulo del PDF 1`
- `URL del PDF 2`
- `Titulo del PDF 2`

Estos documentos se muestran en la ficha de producto si estan cargados.

## Flujo del catalogo WhatsApp

### En tienda y categorias

- los botones publicos llevan a la ficha de producto
- no se usa flujo tradicional de compra

### En producto individual

Se muestra un bloque comercial con:

- documentos PDF si existen
- input de cantidad
- boton `Solicitar por WhatsApp`

El mensaje que se arma incluye:

- nombre del producto
- cantidad
- SKU si existe
- URL del producto

### Rutas deshabilitadas

En el flujo publico:

- `cart`
- `checkout`

Ambas se redirigen al catalogo o a la URL comercial definida.

## JavaScript del tema

### `assets/js/theme.js`

Gestiona:

- header sticky
- menu movil
- mapa interactivo de locaciones
- lightbox de galerias
- animaciones reveal
- construccion dinamica del enlace de WhatsApp del producto

### `assets/js/admin-gallery.js`

Se usa en administracion para:

- abrir el selector de medios
- hidratar previews de galerias
- guardar IDs de imagenes

## CSS del tema

### `assets/css/main.css`

Incluye toda la capa visual:

- variables de diseno
- layout global
- hero
- tarjetas
- formularios
- mapas
- galerias bento
- WooCommerce
- modulo catalogo WhatsApp

## Requisitos de instalacion

### Requisitos minimos

- WordPress `6.4+`
- PHP `8.0+`

### Recomendado

- WooCommerce activo si se va a usar catalogo
- logo configurado desde WordPress
- icono del sitio configurado desde WordPress
- imagenes reales cargadas en medios para reemplazar fallbacks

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

5. Revisar el numero configurado en la constante:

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

### 1. Archivo legado

`inc/woocommerce-whatsapp.php` sigue existiendo pero no forma parte del flujo activo.

### 2. Productos variables

El catalogo WhatsApp actual esta pensado principalmente para productos simples. Si se requiere incluir variaciones seleccionadas en el mensaje final, hace falta extender la logica JS/PHP.

### 3. Fallbacks de logo / favicon

Los helpers esperan rutas fallback dentro de `assets/images/`. Si se va a depender de esos fallbacks, conviene crear esa carpeta y subir los archivos correspondientes.

### 4. Imagenes por defecto

Algunas imagenes fallback todavia dependen de URLs externas. Para un entorno productivo estable, se recomienda migrarlas a la biblioteca del sitio o a assets locales.

### 5. Cache de CSS

El archivo `main.css` se encola con `time()` en el tema actual, lo que invalida cache en cada carga. Es util en desarrollo, pero en produccion conviene cambiarlo por una version fija.

## Desarrollo y mantenimiento

### Validacion rapida de sintaxis

Desde PowerShell:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

### Inicializar repositorio Git

```powershell
git init
git add .
git commit -m "Initial commit: rotec-luxury theme"
```

## Recomendaciones futuras

- registrar formalmente las imagenes del home en el Customizer o ACF
- mover fallbacks externos a medios locales
- ampliar soporte para productos variables en WhatsApp
- agregar selector de medios para los PDFs en lugar de URL manual
- limpiar archivos legados que ya no se usan
- revisar estrategia de cache de assets para produccion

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

La arquitectura esta pensada para que el contenido se administre desde WordPress y la conversion comercial ocurra fuera del checkout, directamente en conversacion con el equipo de ventas.
