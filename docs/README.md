# Documentación del Sistema - FerrePinturas Yogurt

Bienvenido a la documentación técnica exhaustiva del sistema **FerrePinturas Yogurt**, desarrollado sobre el framework **Laravel** con soporte para arquitectura cliente-servidor monolítica optimizada mediante **Blade**, **Tailwind CSS** y **Alpine.js**.

---

## 📌 Mapa General de la Documentación

Esta documentación está dividida en tres módulos principales que cubren en su totalidad las carpetas clave del proyecto:

| Módulo Documentado | Archivo de Documentación | Alcance y Contenido |
| :--- | :--- | :--- |
| **Núcleo de la Aplicación (`app/`)** | [`docs/app.md`](app.md) | Controladores, Modelos Eloquent, Servicios transaccionales, Middlewares de roles, Form Requests, View Components y Providers. |
| **Enrutamiento y Endpoints (`routes/`)** | [`docs/routes.md`](routes.md) | Enrutamiento web, autenticación Breeze/Fortify, rutas protegidas por middleware de rol y comandos de consola. |
| **Capa de Presentación e Interfaces (`resources/`)** | [`docs/resources.md`](resources.md) | Vistas Blade (Admin y Trabajador), layouts maestros, componentes reutilizables, modales interactivos, scripts POS y estilos Tailwind. |

---

## 🏗️ Arquitectura y Flujo Global del Sistema

El sistema implementa el patrón **MVC (Modelo - Vista - Controlador)** potenciado con una capa de **Servicios (Service Layer)** para garantizar atomicidad y consistencia en operaciones críticas (como transacciones de inventario y cálculos matemáticos de colorimetría).

```mermaid
graph TD
    User([Usuario / Cajero / Admin]) -->|HTTP Request| Routes[Capa de Rutas: routes/web.php & auth.php]
    Routes -->|Middleware CheckRole| Controllers[Controladores: app/Http/Controllers]
    
    Controllers -->|Lógica Transaccional| Services[Servicios: InventoryService & IAService]
    Controllers -->|Consultas Eloquent| Models[Modelos: app/Models]
    
    Services -->|DB Transaction / LockForUpdate| Models
    Models -->|Persistencia| Database[(Base de Datos MySQL)]
    
    Controllers -->|Inyección de Datos Compact| Views[Vistas Blade: resources/views]
    Views -->|Vite / Tailwind / Alpine.js| UI([Interfaz de Usuario Renderizada])
```

---

## 👥 Modelo de Roles y Permisos

El sistema maneja dos roles principales definidos en la base de datos y controlados mediante el middleware `CheckRole` (`role:admin`):

1. **Administrador (`id_rol = 1`)**:
   - Acceso total a todas las funciones.
   - Creación, actualización y eliminación de productos e inventarios.
   - Creación, edición y eliminación protegida de fórmulas de mezclas de pintura.
   - Gestión y eliminación de categorías (únicamente si no contienen productos asociados).
   - Gestión de usuarios y personal (con protección contra el auto-borrado y eliminación de admins en uso).
   - Anulación de ventas (con reversión automática de stock al inventario).
   - Generación y exportación de reportes gerenciales en PDF.

2. **Trabajador / Personal de Mostrador (`id_rol = 2`)**:
   - Acceso a su Dashboard operativo personal.
   - Terminal Punto de Venta (POS) rápido para registro de despachos.
   - Descarga directa de comprobantes y tickets en formato PDF térmico de 80mm sin popups ni pestañas secundarias.
   - Consulta de existencias de productos en tiempo real con alertas de agotado.
   - Consulta de catálogo de mezclas y recetas de pintura.
   - Acceso al Asistente Virtual IA para recomendar productos y galones requeridos según superficie y ambiente.

---

## 🛠️ Tecnologías Principales

- **Backend:** PHP 8.3 / Laravel 11/13 Framework.
- **Base de Datos:** MySQL / MariaDB con transacciones InnoDB y bloqueos pesimistas (`lockForUpdate`).
- **Frontend:** Blade Templates, Tailwind CSS v3/v4, Alpine.js.
- **Exportación de Documentos:** `html2pdf.js` integrado localmente para descarga directa en navegador.
- **Iconografía:** FontAwesome 6 Pro / Free SVG icons.

