# Documentación Técnica Detallada de las Vistas (`resources/views/`)

Este documento presenta el desglose exhaustivo línea por línea y bloque por bloque de todos los archivos de interfaz de usuario (**Blade Templates**, componentes, layouts, modales y scripts en el cliente) que componen el sistema **FerrePinturas Yogurt**.

---

## 📑 Índice General de Archivos Documentados

1. [Plantillas Maestras y Layouts (`layouts/`)](#1-plantillas-maestras-y-layouts-resourcesviewslayouts)
   - [`layouts/app.blade.php`](#layoutsappbladephp-266-líneas)
   - [`layouts/navigation.blade.php`](#layoutsnavigationbladephp-62-líneas)
   - [`layouts/sidebar_admin.blade.php`](#layoutssidebar_adminbladephp-111-líneas)
   - [`layouts/sidebar_trabajador.blade.php`](#layoutssidebar_trabajadorbladephp-99-líneas)
   - [`layouts/guest.blade.php`](#layoutsguestbladephp-30-líneas)
2. [Componentes Reutilizables Blade (`components/`)](#2-componentes-reutilizables-blade-resourcesviewscomponents)
   - [`components/modal.blade.php`](#componentsmodalbladephp-78-líneas)
   - [`components/dropdown.blade.php`](#componentsdropdownbladephp-35-líneas)
   - [`components/nav-link.blade.php` y `responsive-nav-link.blade.php`](#componentsnav-linkbladephp-y-responsive-nav-linkbladephp)
   - [`components/primary-button.blade.php`, `secondary-button.blade.php`, `danger-button.blade.php`](#botones-reutilizables-primary-secondary-danger)
   - [`components/text-input.blade.php`, `input-label.blade.php`, `input-error.blade.php`](#entradas-y-validación-text-input-input-label-input-error)
   - [`components/auth-session-status.blade.php` y `application-logo.blade.php`](#estado-de-sesión-y-logotipo)
3. [Vistas del Módulo Administrador (`admin/`)](#3-vistas-del-módulo-administrador-resourcesviewsadmin)
   - [`admin/dashboard.blade.php`](#admindashboardbladephp-373-líneas)
   - [`admin/ventas/index.blade.php`](#adminventasindexbladephp-723-líneas)
   - [`admin/ventas/comprobante.blade.php`](#adminventascomprobantebladephp-165-líneas)
   - [`admin/productos/index.blade.php`](#adminproductosindexbladephp-627-líneas)
   - [`admin/categorias/index.blade.php`](#admincategoriasindexbladephp-233-líneas)
   - [`admin/mezclas/index.blade.php`](#adminmezclasindexbladephp-683-líneas)
   - [`admin/movimientos/index.blade.php`](#adminmovimientosindexbladephp-348-líneas)
   - [`admin/reportes/index.blade.php`](#adminreportesindexbladephp-534-líneas)
   - [`admin/usuarios/index.blade.php`](#adminusuariosindexbladephp-392-líneas)
   - [`admin/ia/index.blade.php`](#adminiaindexbladephp-241-líneas)
4. [Vistas del Módulo Trabajador (`trabajador/`)](#4-vistas-del-módulo-trabajador-resourcesviewstrabajador)
   - [`trabajador/dashboard.blade.php`](#trabajadordashboardbladephp-371-líneas)
   - [`trabajador/ventas/index.blade.php`](#trabajadorventasindexbladephp-676-líneas)
   - [`trabajador/ventas/comprobante.blade.php`](#trabajadorventascomprobantebladephp-165-líneas)
   - [`trabajador/productos/index.blade.php`](#trabajadorproductosindexbladephp-261-líneas)
   - [`trabajador/mezclas/index.blade.php`](#trabajadormezclasindexbladephp-193-líneas)
   - [`trabajador/movimientos/index.blade.php`](#trabajadormovimientosindexbladephp-138-líneas)
   - [`trabajador/ia/index.blade.php`](#trabajadoriaindexbladephp-211-líneas)
5. [Vistas de Autenticación (`auth/`)](#5-vistas-de-autenticación-resourcesviewsauth)
   - [`auth/login.blade.php`](#authloginbladephp-79-líneas)
   - [`auth/register.blade.php`](#authregisterbladephp-52-líneas)
   - [`auth/forgot-password.blade.php`](#authforgot-passwordbladephp-25-líneas)
   - [`auth/reset-password.blade.php`](#authreset-passwordbladephp-39-líneas)
   - [`auth/confirm-password.blade.php` y `verify-email.blade.php`](#confirmación-y-verificación-de-correo)
6. [Vistas de Perfil de Usuario (`profile/`)](#6-vistas-de-perfil-resourcesviewsprofile)
   - [`profile/edit.blade.php`](#profileeditbladephp-29-líneas)
   - [`profile/partials/update-profile-information-form.blade.php`](#profilepartialsupdate-profile-information-formbladephp-64-líneas)
   - [`profile/partials/update-password-form.blade.php`](#profilepartialsupdate-password-formbladephp-48-líneas)
   - [`profile/partials/delete-user-form.blade.php`](#profilepartialsdelete-user-formbladephp-55-líneas)
7. [Portada Pública Institucional](#7-portada-pública-institucional-welcomebladephp)
   - [`welcome.blade.php`](#welcomebladephp-553-líneas)

---

## 1. Plantillas Maestras y Layouts (`resources/views/layouts/`)

### `layouts/app.blade.php` (266 líneas)
Es el armazón maestro para los usuarios autenticados. Controla los estilos globales, la inyección de sidebars condicionales, los contenedores de notificaciones toast y el modal de confirmación unificado.

- **Líneas 1 - 9:** Declaración `<!DOCTYPE html>`, atributo `lang` localizado (`es`), meta viewport para adaptabilidad móvil y meta tag `csrf-token` consumido por llamadas asíncronas AJAX. Título dinámico mediante la variable `$title` con fallback `"FerrePinturas Yogurt - Ferretería & Pinturas"`.
- **Líneas 10 - 17:** Preconexión a Google Fonts y carga de la fuente tipográfica corporativa **Plus Jakarta Sans** (pesos 300 a 800). Enlace CDN a FontAwesome 6.5.1 para iconografía SVG vectorial.
- **Líneas 18 - 29:** Directiva `@vite(['resources/css/app.css', 'resources/js/app.js'])` que compila Tailwind y Alpine.js. Bloque `<style>` que define scrollbars estilizados redondeados (`.custom-scrollbar`).
- **Líneas 30 - 38:** Apertura de `<body>` con fondo `bg-slate-50`. Condicional de autorización de rol:
  - Si el usuario es administrador (`Auth::user()->isAdmin()`), incluye `@include('layouts.sidebar_admin')`.
  - Si no, incluye el menú de mostrador `@include('layouts.sidebar_trabajador')`.
- **Líneas 39 - 44:** Contenedor de contenido desplazado a la derecha en escritorios (`md:pl-64`). Inclusión de la barra de navegación superior `@include('layouts.navigation')`.
- **Líneas 45 - 75:** Contenedor `#toastContainer` con posición `fixed top-5 right-5 z-[999999]`. Renderizado inicial de alertas de sesión Flash de Laravel:
  - `@if(session('success'))`: Tarjeta blanca con borde esmeralda, ícono de verificación y botón de cierre manual.
  - `@if(session('error'))`: Tarjeta con borde rojo/rose e ícono de advertencia.
- **Líneas 76 - 110:** Área principal `<main class="flex-1 pb-16">` donde se inyecta la variable `$slot` (contenido de cada vista).
- **Líneas 111 - 130:** Pie de página institucional fijado al final con información de copyright, año dinámico `date('Y')` y estado del sistema.
- **Líneas 131 - 203:** Estructura HTML del Modal Global de Confirmación de Borrado (`#globalConfirmModal`):
  - Encabezado con degradado dinámico (`#globalConfirmHeader`).
  - Nombre del elemento a eliminar (`#globalConfirmItemName`).
  - Advertencia contextual de protección de datos (`#globalConfirmWarning`).
  - Botón de confirmación `#globalConfirmBtnOk` y botón de cancelación `#globalConfirmBtnCancel`.
- **Líneas 204 - 214:** Función JavaScript `toggleSidebar()` para alternar la clase `-translate-x-full` en dispositivos móviles al presionar el menú hamburguesa.
- **Líneas 215 - 250:** Función JavaScript global `window.showToast(message, type)`:
  - Genera nodos DOM dinámicos con estilos específicos según `type` (`success`, `warning`, `error`).
  - Configura animación de entrada y un temporizador `setTimeout` de 4.5 segundos para desvanecer y remover el elemento del DOM.
- **Líneas 251 - 266:** Listener `DOMContentLoaded` que programa el desvanecimiento automático de los mensajes flash existentes al cargar la página.

---

### `layouts/navigation.blade.php` (62 líneas)
Barra superior fijada (`sticky top-0 z-20`) con fondo blanco y sombra sutil.

- **Líneas 1 - 13:** Botón hamburguesa móvil (`md:hidden`) que dispara `toggleSidebar()`. Migas de pan (*Breadcrumbs*) con el texto "FerrePinturas > Sistema de Gestión".
- **Líneas 14 - 27:** Acciones rápidas en la cabecera:
  - Enlace al Punto de Venta directo (`route('ventas.create')`) con botón degradado naranja-ámbar.
  - Botón con ícono de varita mágica hacia el Asistente IA (`route('ia.index')`).
- **Líneas 28 - 40:** Menú desplegable del usuario autenticado manejado con Alpine.js (`x-data="{ open: false }"`):
  - Avatar circular con la inicial del nombre (`substr(Auth::user()->nombre_completo, 0, 1)`).
  - Nombre del usuario y denominación de su rol (`Auth::user()->role_name`).
- **Líneas 41 - 62:** Menú flotante animado (`x-show="open"`, `x-transition`):
  - Muestra nombre completo y correo electrónico.
  - Enlace a edición de perfil (`route('profile.edit')`).
  - Formulario seguro de salida con token CSRF (`@csrf`) que dispara `POST /logout`.

---

### `layouts/sidebar_admin.blade.php`
Barra lateral vertical fija para el perfil Administrador (`id_rol = 1`). Fondo espresso oscuro `#14100c` con bordes café `#2e231c`.

- **Líneas 1 - 11:** Encabezado con el logotipo institucional `asset('img/logo.png')` enmarcado en borde dorado ámbar y el rótulo "Panel Administrador".
- **Líneas 12 - 22:** Navegación hacia el **Dashboard** general (`route('dashboard')`) con resaltado automático si la ruta actual coincide (`request()->routeIs('dashboard*')`).
- **Líneas 23 - 28:** Sección **Ventas & Caja** con enlace a `ventas.index` (Terminal POS y registro de ventas).
- **Líneas 29 - 39:** Sección **Inventario** con enlaces a `productos.index` (Catálogo maestro) y `categorias.index`.
- **Líneas 40 - 51:** Sección **Kardex & Fórmulas** con enlaces a `movimientos.index` (Historial de stock) y `mezclas.index` (Fórmulas y recetas de pinturas).
- **Líneas 52 - 62:** Sección **Colorimetría & IA** con enlace a `ia.index` (Asistente de cálculo de superficies).
- **Líneas 63 - 78:** Sección **Administración** con enlaces a `reportes.index` (Métricas gerenciales y balances) y `usuarios.index` (Control de personal).
- **Líneas 79 - 98:** Botón inferior para cierre de sesión rápido (`POST /logout`) con ícono de puerta de salida en rojo suave.

---

### `layouts/sidebar_trabajador.blade.php`
Barra lateral simplificada para el personal de mostrador (`id_rol = 2`).

- **Líneas 1 - 11:** Encabezado con logotipo corporativo y el título "Terminal de Mostrador".
- **Líneas 12 - 21:** Enlace principal a **Mi Mostrador** (`route('dashboard')`).
- **Líneas 22 - 28:** Acceso al **Punto de Venta (POS)** (`route('ventas.index')`) destacado en color naranja.
- **Líneas 29 - 35:** Acceso a **Consultar Existencias** (`route('productos.index')`), vista protegida sin botones de edición o borrado.
- **Líneas 36 - 48:** Enlaces a **Mezclas de Pinturas** (consulta de recetas) y **Asistente IA Espacios** (asesoría técnica para clientes).
- **Líneas 49 - 60:** Enlace a **Historial de Movimientos** (auditoría de despachos propios).
- **Líneas 61 - 86:** Botón inferior de desconexión rápida (`POST /logout`). Excluye los accesos a creación de usuarios, balance de ganancias o eliminación de datos.

---

### `layouts/guest.blade.php` (30 líneas)
Layout ligero para usuarios no autenticados (pantallas de bienvenida y autenticación).

- **Líneas 1 - 15:** Estructura HTML básica, viewport, carga de fuentes Plus Jakarta Sans y assets Vite.
- **Líneas 16 - 22:** Contenedor centrado horizontal y verticalmente con fondo cálido `#fbf9f5`.
- **Líneas 23 - 27:** Logotipo superior con enlace a la raíz `/` y tarjeta blanca central con bordes redondeados `shadow-md` donde se inyecta `$slot`.
- **Líneas 28 - 30:** Cierre de etiquetas `</div>`, `</body>` y `</html>`.

---

## 2. Componentes Reutilizables Blade (`resources/views/components/`)

### `components/modal.blade.php` (78 líneas)
Componente modal accesible controlado por Alpine.js:
- **Líneas 1 - 20:** Directivas `@props(['name', 'show' => false, 'maxWidth' => '2xl'])`. Mapeo de anchos máximos Tailwind (`sm`, `md`, `lg`, `xl`, `2xl`).
- **Líneas 21 - 45:** Manejo de estado reactivo: escucha eventos `open-modal` y `close-modal`, previene el scroll en `<body>` cuando está abierto (`document.body.classList.add('overflow-y-hidden')`).
- **Líneas 46 - 65:** Backdrop oscuro semi-transparente con transiciones suaves (`opacity-0` a `opacity-100`).
- **Líneas 66 - 78:** Contenedor de diálogo centrado con ranura `$slot` para el cuerpo del formulario o mensaje.

### `components/dropdown.blade.php` (35 líneas)
Componente de menú desplegable:
- **Líneas 1 - 15:** Props para alineación (`align` => `left`, `top`, `right`), ancho (`width` => `48`) y clases de contenido.
- **Líneas 16 - 25:** Ranura `<x-slot name="trigger">` para el botón que alterna el estado `open = !open`.
- **Líneas 26 - 35:** Panel flotante con directiva `@click.outside="open = false"` para auto-cierre al hacer clic fuera del componente.

### `components/nav-link.blade.php` y `responsive-nav-link.blade.php`
- Evalúan la prop boolean `$active` para alternar entre clases de estado activo (`border-indigo-500 font-bold`) e inactivo (`border-transparent hover:border-slate-300`).

### Botones Reutilizables (`primary`, `secondary`, `danger`)
- **`primary-button.blade.php` (3 líneas):** Botón estilizado con fondo oscuro/ámbar, tipografía en mayúsculas pequeñas `uppercase tracking-widest` y estados `focus:ring-2`.
- **`secondary-button.blade.php` (3 líneas):** Botón gris claro neutral para cancelar operaciones sin recargar.
- **`danger-button.blade.php` (3 líneas):** Botón rojo carmesí `bg-red-600 hover:bg-red-500` para borrados permanentes.

### Entradas y Validación (`text-input`, `input-label`, `input-error`)
- **`text-input.blade.php` (3 líneas):** Entrada `<input>` con directiva `@props(['disabled' => false])`, bordes redondeados y sombra de foco suave.
- **`input-label.blade.php` (5 líneas):** Etiqueta `<label>` con tipografía seminegrita y fallback del valor `$value ?? $slot`.
- **`input-error.blade.php` (9 líneas):** Renderiza mensajes de la bolsa de errores de Laravel (`@foreach ((array) $messages as $message)`) en texto rojo `text-sm text-red-600`.

### Estado de Sesión y Logotipo
- **`auth-session-status.blade.php` (7 líneas):** Alerta en color verde para notificaciones de autenticación (ej: *"Enlace enviado con éxito"*).
- **`application-logo.blade.php` (1 línea):** Etiqueta `<img>` con ruta al archivo de logotipo corporativo `asset('img/logo.png')`.

---

## 3. Vistas del Módulo Administrador (`resources/views/admin/`)

### `admin/dashboard.blade.php` (373 líneas)
Tablero de control gerencial en tiempo real.

- **Líneas 1 - 25:** Título del módulo, saludo personalizado con fecha actual y botón de acceso rápido al punto de venta.
- **Líneas 26 - 95:** Cuatro tarjetas de indicadores clave (KPIs):
  1. **Ventas del Día:** Monto total facturado hoy en formato COP `$`.
  2. **Alertas de Stock Bajo:** Cantidad de artículos por debajo de su umbral mínimo (`stock_actual <= stock_minimo`).
  3. **Productos Agotados:** Conteo de productos con stock en 0 con distintivo rojo parpadeante.
  4. **Fórmulas Registradas:** Total de recetas de mezclas de color registradas.
- **Líneas 96 - 210:** Sección de balance gráfico y resumen de ventas recientes:
  - Listado de las últimas 5 ventas con ID de ticket, cajero responsable, total y estado.
  - Tabla de productos críticos que requieren reabastecimiento urgente a proveedores.
- **Líneas 211 - 320:** Panel de accesos directos gerenciales: Reportes de rentabilidad, auditoría de kardex y administración de empleados.
- **Líneas 321 - 373:** Scripts de gráficos y actualización automática de métricas.

---

### `admin/ventas/index.blade.php` (723 líneas)
Terminal de Punto de Venta (POS) del Administrador con terminal de caja y panel de auditoría de ventas.

- **Líneas 1 - 40:** Estructura de pestañas: modo Punto de Venta (POS) y modo Auditoría / Historial del Día.
- **Líneas 41 - 160 (Panel Izquierdo - Catálogo POS):**
  - Barra de búsqueda reactiva por código de barras o descripción (`input#posProductSearch`).
  - Filtro por categorías de productos.
  - Cuadrícula de tarjetas de productos disponibles: muestra imagen, código, nombre, precio unitario y badge de stock actual.
  - Al hacer clic sobre cualquier producto, llama a `posAddToCart(id)`.
- **Líneas 161 - 250 (Panel Derecho - Carrito Actual):**
  - Contenedor `#adminPosCartItems` que lista los productos seleccionados.
  - Inputs para modificar cantidades (`+` y `-`) o retirar items (`x`).
  - Campo opcional para registrar el nombre o documento del cliente.
  - Caja de total con desglose de IVA y monto neto a cobrar.
  - Formulario que envía los datos mediante `POST {{ route('ventas.store') }}`.
- **Líneas 251 - 420 (Historial de Ventas del Día):**
  - Tabla con tickets emitidos: número de ticket formateado con 6 dígitos (`#000020`), hora de despacho, cliente, monto total y estado.
  - Botón **Ticket**: abre modal con la vista detallada de productos despachados y permite la descarga directa en PDF.
  - Botón **Anular Venta**: dispara modal de confirmación y formulario hacia `POST /ventas/{id}/anular` que devuelve automáticamente el stock al inventario.
- **Líneas 421 - 520 (Motor JavaScript del Carrito):**
  - Array reactivo `posCart = []`.
  - Función `posAddToCart(id)`: evalúa si el producto ya existe en el carrito y verifica que la cantidad no exceda el stock físico disponible en base de datos.
  - Función `posChangeQty(index, delta)`: incrementa o reduce unidades con validación de límite. Si el usuario intenta superar el stock, invoca `openStockModal(nombre, stock)`.
  - Función `renderPosCart()`: compila los inputs ocultos `productos[i][id_producto]` y actualiza los totales matemáticos en pantalla.
- **Líneas 521 - 630 (Modal de Detalle y Descarga de Ticket PDF):**
  - Objeto serializado `ventasData` inyectado mediante Blade `@json($ventas)`.
  - Función `showVentaDetailModal(id)`: rellena dinámicamente la tabla de productos vendidos, cantidades y subtotales.
  - Función `downloadDirectTicketPdf(idVenta)`: utiliza la plantilla oculta `#ticketPrintTemplate` y la librería `html2pdf.bundle.min.js` para generar el archivo `Ticket_Venta_XXXXXX.pdf` y disparar su descarga directa sin abrir popups.
- **Líneas 631 - 723 (Modales de Advertencia):**
  - Modal de advertencia `#stockLimitModal` que alerta cuando un producto no cuenta con existencias suficientes.

---

### `admin/ventas/comprobante.blade.php` (165 líneas)
Plantilla para el comprobante térmico de 80mm.

- **Líneas 1 - 46:** Encabezado HTML, importación local del script `asset('js/html2pdf.bundle.min.js')`. Reglas CSS `@media print` y dimensiones estrictas de **76mm** de ancho para evitar saltos de línea indeseados en impresoras de tickets POS.
- **Líneas 47 - 85:** Encabezado del ticket: membrete "FERREPINTURAS YOGURT", NIT: 900.123.456-7, dirección física, teléfono y leyenda comercial.
- **Líneas 86 - 110:** Metadatos de la venta: número de ticket, fecha y hora, nombre del cajero, estado de la transacción y nombre del cliente.
- **Líneas 111 - 120:** Tabla de items vendidos con columnas de descripción, cantidad y precio unitario formateado en pesos colombianos.
- **Líneas 121 - 130:** Total general destacado en negrilla con recuadro punteado y mensaje de agradecimiento al pie.
- **Líneas 131 - 165:** Bloque JavaScript con la función `downloadTicketPdf()`:
  - Configura márgenes `[2, 2, 2, 2]`, formato de página `[80, alturaDinamica]` y compresión JPEG.
  - Ejecuta la descarga automática a los 350 milisegundos tras la carga del documento (`DOMContentLoaded`).

---

### `admin/productos/index.blade.php` (627 líneas)
Administración integral del catálogo de productos e inventarios.

- **Líneas 1 - 50:** Barra de herramientas superior: buscador en tiempo real, selector de filtros por categoría y stock, y botón principal para registrar producto nuevo.
- **Líneas 51 - 220:** Tabla maestra de existencias:
  - Columna con miniatura de la imagen del producto (o placeholder estilizado si no posee foto).
  - Nombre, código de referencia y categoría.
  - Indicador de stock con colores semafóricos: verde si es óptimo, ámbar si está cerca del mínimo y rojo si está agotado.
  - Precios de compra y venta al público con margen calculado.
  - Menú de acciones: editar datos, ajuste rápido de stock y eliminación protegida.
- **Líneas 221 - 380 (Modal Crear Producto):**
  - Formulario con subida de imagen (`enctype="multipart/form-data"`).
  - Previsualizador instantáneo de imágenes mediante JavaScript FileReader.
  - Selectores para categoría, unidad de medida (Galón, Cuarto, Litro, Unidad, Metro, Kilo), precio y umbrales de stock mínimo y máximo.
- **Líneas 381 - 480 (Modal Editar Producto):**
  - Carga asíncrona de datos existentes en los campos del formulario con ruta `PUT {{ route('productos.update', ':id') }}`.
- **Líneas 481 - 530 (Modal de Ajuste Rápido de Stock):**
  - Permite ingresar entradas directas por compras a proveedores o ajustes por auditoría física sin salir de la pantalla.
- **Líneas 531 - 627:** Funciones JavaScript: filtrado de tabla en el cliente, validación de campos obligatorios y apertura del modal de confirmación de borrado `window.showConfirmDelete()`.

---

### `admin/categorias/index.blade.php` (233 líneas)
Control de agrupaciones de productos.

- **Líneas 1 - 40:** Cabecera con estadísticas de categorías registradas y botón para nueva categoría.
- **Líneas 41 - 120:** Tarjetas de categorías que muestran el nombre, descripción corta, cantidad de productos asociados y estado activo/inactivo.
- **Líneas 121 - 175:** Modal para creación y edición de categorías con campos `nombre` y `descripcion`.
- **Líneas 176 - 233:** Script de validación relacional: antes de enviar la petición de eliminación a `DELETE /categorias/{id}`, comprueba si la tarjeta indica productos asociados; si contiene productos, previene el envío y lanza un Toast de advertencia protegiendo la integridad de la base de datos.

---

### `admin/mezclas/index.blade.php` (683 líneas)
Gestor de tintometría y fórmulas de preparación de colores.

- **Líneas 1 - 45:** Cabecera con catálogo de recetas de color existentes y botón de creación de fórmula.
- **Líneas 46 - 180:** Cuadrícula de tarjetas de colores:
  - Muestra muestra visual del color hexadecimal (`#HEX`).
  - Nombre de la fórmula (ej: *Verde Limón*, *Azul Caribe*), tipo de ambiente (Interior/Exterior) y volumen base.
  - Desglose de insumos y porcentajes que la componen.
  - Botones de acción: ver ficha técnica para preparación, editar dosificación y eliminar fórmula.
- **Líneas 181 - 350 (Modal Crear/Editar Fórmula):**
  - Campos de nombre, código de color, tono resultante y volumen base.
  - **Filtro de Unidades de Volumen:** Botones para filtrar insumos exclusivamente por **Galón**, **Cuarto** o **Litro**, evitando que el usuario mezcle insumos en unidades incompatibles.
  - Filas dinámicas de ingredientes (`#mezclaRowsContainer`): selector de producto base, cantidad dosificada y cálculo automático del porcentaje de participación en la mezcla.
  - Botón para agregar más filas de insumos dinámicamente (`+ Agregar Insumo`).
- **Líneas 351 - 416:** Modal de ficha técnica imprimible con proporciones para el operario de la máquina mezcladora.
- **Líneas 417 - 683 (Lógica JavaScript de Dosificación):**
  - Objeto `productosList` inyectado desde el backend.
  - Función `buildProductOptions(unitFilter)`: filtra dinámicamente las opciones del selector `<select>` según la unidad seleccionada.
  - Función `recalcPercentages()`: suma las cantidades de todos los insumos y calcula el porcentaje exacto de cada uno en tiempo real.
  - Validación antes del submit para asegurar que la fórmula posea al menos un insumo base y cantidades mayores a cero.

---

### `admin/movimientos/index.blade.php` (348 líneas)
Kardex general y auditoría de inventario.

- **Líneas 1 - 45:** Cabecera del Kardex con resumen de total de movimientos registrados.
- **Líneas 46 - 110:** Barra de filtros avanzados: filtro por tipo de movimiento (`ENTRADA`, `SALIDA`), selector de productos específicos y selector de rango de fechas.
- **Líneas 111 - 250:** Tabla cronológica de auditoría:
  - Fecha y hora exacta del registro.
  - Producto afectado y código SKU.
  - Tipo de movimiento con distintivo visual (verde para ENTRADA, rojo para SALIDA).
  - Cantidad modificada, stock anterior y stock resultante.
  - Motivo de la operación (ej: *Venta #000015*, *Compra de mercancía*, *Merma*) y proveedor vinculado en entradas.
  - Nombre del usuario que ejecutó la acción.
- **Líneas 251 - 365:** Modal y script para registro de movimiento manual de inventario (Entrada por compra/devolución con campo de Proveedor o Salida por merma/daño).

---

### `admin/reportes/index.blade.php` (534 líneas)
Centro de inteligencia de negocios, balances financieros y exportación documental.

- **Líneas 1 - 50:** Barra superior de pestañas: *Ventas & Facturación*, *Inventario Valorizado*, *Mezclas Más Preparadas*.
- **Líneas 51 - 120 (Pestaña Ventas):** Filtro de fechas (hoy, últimos 7 días, mes actual, rango personalizado), tarjetas con total recaudado, promedio por ticket y cantidad de transacciones. Tabla detallada de facturación.
- **Líneas 121 - 180 (Pestaña Inventario):** Valorización total del stock en bodega, lista de productos con mayor capital inmovilizado y productos con riesgo de quiebre de stock.
- **Líneas 181 - 239 (Pestaña Mezclas):** Métricas de colores más vendidos y volumen acumulado en galones preparados.
- **Líneas 240 - 306 (Modal de Vista Previa Oficial):**
  - Estructura `#modalPrintSheet` con membrete formal, NIT, fecha y hora de emisión y firma del administrador responsable.
  - Contenedor dinámico `#modalDynamicBody` donde se clonan los datos de la pestaña activa.
  - Botón para descarga directa en PDF (`#btnDownloadReport`).
- **Líneas 307 - 534 (Lógica de Exportación a PDF):**
  - Carga de `html2pdf.bundle.min.js`.
  - Función `openReportModal()`: recopila la tabla activa y la renderiza dentro de la hoja de vista previa.
  - Función `downloadReportPdf()`: compila el documento en orientación vertical u horizontal según la cantidad de columnas y genera la descarga limpia sin afectar la interfaz de usuario.

---

### `admin/usuarios/index.blade.php` (392 líneas)
Gestión de cuentas y personal del negocio.

- **Líneas 1 - 40:** Resumen de empleados activos y botón para registrar nuevo trabajador.
- **Líneas 41 - 160:** Tabla de colaboradores con nombre, correo institucional, teléfono, rol (*Administrador* o *Trabajador*), estado (activo/inactivo) y fecha de creación.
- **Líneas 161 - 260 (Modal Crear Usuario):**
  - Formulario con campos de nombre, correo, contraseña, confirmación de contraseña, rol y teléfono.
- **Líneas 261 - 330 (Modal Editar Usuario):**
  - Permite actualizar datos personales o resetear contraseñas de empleados.
- **Líneas 331 - 392:** Funciones JavaScript:
  - Formulario de alternancia de estado (`PATCH /usuarios/{id}/toggle`).
  - Protección en el cliente que impide al administrador en sesión presionar el botón de auto-eliminarse o inhabilitarse.

---

### `admin/ia/index.blade.php` (241 líneas)
Asistente virtual de cálculo de superficies y pinturas.

- **Líneas 1 - 40:** Introducción explicativa del motor de recomendación inteligente.
- **Líneas 41 - 130:** Formulario de captura de datos técnicos del cliente:
  - Tipo de superficie: pared de yeso/estuco, concreto rústico, madera o metal.
  - Ubicación: interior o intemperie/fachada.
  - Dimensiones: alto y ancho en metros (o metros cuadrados totales directos).
  - Número de manos estimadas (1 a 3 manos).
- **Líneas 131 - 200:** Panel de resultados:
  - Total de metros cuadrados calculados.
  - Cantidad exacta de galones o litros sugeridos.
  - Lista de pinturas recomendadas con stock disponible inmediato en la tienda.
  - Kit de herramientas sugeridas (rodillo, brocha, lija, cinta de enmascarar).
- **Líneas 201 - 241:** Script de cálculo en vivo y botón para enviar la cotización directa al Punto de Venta.

---

## 4. Vistas del Módulo Trabajador (`resources/views/trabajador/`)

### `trabajador/dashboard.blade.php` (371 líneas)
Tablero operativo para el personal de mostrador.

- **Líneas 1 - 35:** Saludo al cajero con su nombre en sesión y resumen del turno de trabajo.
- **Líneas 36 - 110:** Tarjetas de indicadores propios: total de ventas despachadas por el usuario hoy, monto total facturado y accesos rápidos de un clic al POS y al verificador de stock.
- **Líneas 111 - 250:** Tabla de sus últimas transacciones del día con estado y accesos para reimprimir tickets.
- **Líneas 251 - 371:** Catálogo visual de consulta rápida de colores populares para asesorar al cliente en mostrador.

---

### `trabajador/ventas/index.blade.php` (676 líneas)
Terminal POS optimizado para atención al público.

- **Líneas 1 - 150 (Catálogo de Productos para Venta):**
  - Buscador predictivo en tiempo real con lector de código de barras.
  - Tarjetas con imagen y precio en grande para selección rápida táctil.
- **Líneas 151 - 280 (Ticket de Venta en Construcción):**
  - Panel lateral fijo con los artículos agregados, subtotal e impuestos calculados.
  - Botón de cobro en grande: "COMPLETAR VENTA & IMPRIMIR TICKET".
- **Líneas 281 - 400 (Mis Ventas Despachadas):**
  - Registro de ventas realizadas por el trabajador.
  - Botón **Ticket** que abre el modal interactivo `#workerModalTicketDetail`.
- **Líneas 401 - 550 (Lógica del Carrito):**
  - Control de cantidades con advertencia de stock máximo disponible en tienda.
- **Líneas 551 - 676 (Generación y Descarga de PDF Directo):**
  - Función `downloadWorkerTicketPdf(id)` que compila el recibo térmico de 80mm en segundo plano y descarga el archivo `.pdf` sin abrir nuevas ventanas ni interrumpir la atención al siguiente cliente.

---

### `trabajador/ventas/comprobante.blade.php` (165 líneas)
Comprobante térmico idéntico al del módulo de administración, con auto-descarga a 80mm vía `html2pdf.js`.

---

### `trabajador/productos/index.blade.php` (261 líneas)
Verificador de existencias de sólo lectura para responder cotizaciones de clientes.

- **Líneas 1 - 45:** Barra de búsqueda rápida de repuestos, pinturas y herramientas.
- **Líneas 46 - 200:** Listado con nombre del artículo, foto, especificaciones, ubicación en tienda, precio de venta al público y badge de disponibilidad.
- **Líneas 201 - 261:** Filtro instantáneo mediante JavaScript sin recargar la página.

---

### `trabajador/mezclas/index.blade.php` (193 líneas)
Recetario de preparación de pinturas para mostrador.

- **Líneas 1 - 40:** Buscador de recetas por nombre o código de color.
- **Líneas 41 - 150:** Fichas de preparación con las proporciones exactas de bases y pigmentos necesarios para preparar 1 galón, 1 cuarto o 1 litro.
- **Líneas 151 - 193:** Modal de visualización rápida para el operario frente a la máquina dosificadora.

---

### `trabajador/movimientos/index.blade.php` (138 líneas)
Consulta de movimientos de inventario propios para verificar despachos realizados en el día.

---

### `trabajador/ia/index.blade.php` (211 líneas)
Asistente de cálculo de superficies simplificado para el mostrador, idéntico en precisión al panel de administrador pero enfocado en atención rápida.

---

## 5. Vistas de Autenticación (`resources/views/auth/`)

### `auth/login.blade.php` (79 líneas)
Formulario de inicio de sesión del sistema.
- **Líneas 1 - 15:** Envuelto en `<x-guest-layout>`, despliega el emblema oficial y el título del sistema.
- **Líneas 16 - 35:** Campo de correo electrónico (`correo`) con ícono de sobre y validación de errores.
- **Líneas 36 - 55:** Campo de contraseña (`password`) con selector para recordar sesión (*Remember me*).
- **Líneas 56 - 79:** Botón principal de acceso y enlace a recuperación de contraseña (`route('password.request')`).

### `auth/register.blade.php` (52 líneas)
Formulario para registro de nuevos usuarios con campos `name`, `correo`, `password` y confirmación.

### `auth/forgot-password.blade.php` (25 líneas)
Formulario para solicitar el enlace de restablecimiento de contraseña mediante correo electrónico.

### `auth/reset-password.blade.php` (39 líneas)
Formulario de actualización de contraseña con token criptográfico validado.

### Confirmación y Verificación de Correo
- **`auth/confirm-password.blade.php` (27 líneas):** Solicita la clave actual antes de acceder a zonas sensibles de la cuenta.
- **`auth/verify-email.blade.php` (31 líneas):** Mensaje de recordatorio para activar la cuenta vía correo electrónico.

---

## 6. Vistas de Perfil (`resources/views/profile/`)

- **`profile/edit.blade.php` (29 líneas):** Layout maestro del perfil que incrusta los tres formularios parciales.
- **`profile/partials/update-profile-information-form.blade.php` (64 líneas):** Actualización de nombre completo y correo electrónico del usuario activo.
- **`profile/partials/update-password-form.blade.php` (48 líneas):** Cambio de clave con validación de clave actual y confirmación de la nueva.
- **`profile/partials/delete-user-form.blade.php` (55 líneas):** Modal de confirmación para eliminación voluntaria de la cuenta personal.

---

## 7. Portada Pública Institucional (`welcome.blade.php`)

### `welcome.blade.php` (553 líneas)
Página web de bienvenida e identidad comercial de **FerrePinturas Yogurt**.

- **Líneas 1 - 20:** Configuración de cabecera, tipografía Plus Jakarta Sans y enlace a los assets compilados de Tailwind.
- **Líneas 21 - 65 (Navegación Superior):**
  - Logotipo circular oficial con borde ámbar.
  - Enlaces de navegación con scroll suave hacia `#modulos`, `#simulador`, `#contacto`.
  - Botón dinámico: si el usuario ya inició sesión muestra "Panel de Control" (`/dashboard`); si no, muestra "Acceder al Sistema" (`/login`).
- **Líneas 66 - 180 (Hero Section - Portada):**
  - Titular destacado con subrayado degradado dorado (`.gold-underline`): "Control total en Pinturas & Ferretería".
  - Subtítulo descriptivo y tarjeta interactiva lateral con el escudo oficial del negocio y badge de estado del servidor en línea.
- **Líneas 181 - 290 (Sección de Módulos):**
  - Cuadrícula de capacidades: Facturación POS, Control de Kardex en Tiempo Real, Asistente IA de Superficies y Catálogo de Fórmulas de Color.
- **Líneas 291 - 420 (Simulador Interactivo de Color):**
  - Demostración visual donde el visitante puede hacer clic sobre muestras de colores (*swatches*) para ver la mezcla y el código hexadecimal en tiempo real.
- **Líneas 421 - 510 (Sección Nosotros y Ubicación):**
  - Dirección física, canales de atención telefónica, horarios y credenciales de calidad.
- **Líneas 511 - 553 (Pie de Página):**
  - Copyright formal, enlaces institucionales y créditos de la plataforma.
