# Documentación del Enrutamiento del Sistema (`routes/`)

Este documento detalla todas las rutas, métodos HTTP, nombres de ruta, controladores asignados, middlewares aplicados y propósitos de negocio definidos en la aplicación **FerrePinturas Yogurt**.

---

## 📑 Tabla de Contenidos

1. [Estructura de Archivos de Enrutamiento](#estructura-de-archivos-de-enrutamiento)
2. [Rutas Públicas y de Bienvenida](#rutas-públicas-y-de-bienvenida)
3. [Módulo de Autenticación (`routes/auth.php`)](#módulo-de-autenticación-routesauthphp)
4. [Módulo Autenticado Compartido (`routes/web.php`)](#módulo-autenticado-compartido-routeswebphp)
5. [Módulo Exclusivo para Administrador (`middleware: role:admin`)](#módulo-exclusivo-para-administrador-middleware-roleadmin)
6. [Comandos de Consola (`routes/console.php`)](#comandos-de-consola-routesconsolephp)
7. [Matriz Completa de Rutas del Sistema](#matriz-completa-de-rutas-del-sistema)

---

## 📁 Estructura de Archivos de Enrutamiento

```
routes/
├── auth.php      # Rutas del ciclo de autenticación Breeze (Login, Registro, Recuperación)
├── console.php   # Comandos Artisan basados en clausuras
└── web.php       # Enrutamiento principal del sistema ERP y Terminal POS
```

---

## 🌐 Rutas Públicas y de Bienvenida

| Método | URI | Nombre | Controlador / Acción | Descripción |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | *N/A* | Closure | Redirige al `/dashboard` si el usuario está autenticado; en caso contrario muestra la página de presentación `welcome.blade.php`. |

---

## 🔐 Módulo de Autenticación (`routes/auth.php`)

### Rutas para Usuarios Invitados (`middleware: guest`)
| Método | URI | Nombre de Ruta | Controlador y Método | Función de Negocio |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/login` | `login` | `AuthenticatedSessionController@create` | Muestra el formulario de inicio de sesión con marca FerrePinturas. |
| `POST` | `/login` | *N/A* | `AuthenticatedSessionController@store` | Autentica las credenciales con rate limiting y verificación de estado activo. |
| `GET` | `/register` | `register` | `RegisteredUserController@create` | Muestra el formulario de registro de usuario. |
| `POST` | `/register` | *N/A* | `RegisteredUserController@store` | Registra un nuevo usuario en la base de datos. |
| `GET` | `/forgot-password` | `password.request` | `PasswordResetLinkController@create` | Formulario para solicitar enlace de recuperación de contraseña. |
| `POST` | `/forgot-password` | `password.email` | `PasswordResetLinkController@store` | Envío de correo electrónico con token de recuperación. |
| `GET` | `/reset-password/{token}` | `password.reset` | `NewPasswordController@create` | Formulario de cambio de contraseña con token validado. |
| `POST` | `/reset-password` | `password.store` | `NewPasswordController@store` | Actualización de la clave en base de datos cifrada con Bcrypt. |

### Rutas de Autenticación Activa (`middleware: auth`)
| Método | URI | Nombre de Ruta | Controlador y Método | Función de Negocio |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/logout` | `logout` | `AuthenticatedSessionController@destroy` | Cierra la sesión activa, invalida el token de sesión y regenera CSRF. |
| `GET` | `/confirm-password` | `password.confirm` | `ConfirmablePasswordController@show` | Pantalla de confirmación de clave para acciones de alta sensibilidad. |
| `POST` | `/confirm-password` | *N/A* | `ConfirmablePasswordController@store` | Valida la contraseña temporalmente en sesión. |
| `PUT` | `/password` | `password.update` | `PasswordController@update` | Permite actualizar la clave desde el panel de perfil. |

---

## 👥 Módulo Autenticado Compartido (`routes/web.php`)

Estas rutas están disponibles para usuarios con sesión activa (`middleware: auth`), tanto Administrador (`id_rol = 1`) como Trabajador (`id_rol = 2`).

### 1. Tableros (Dashboards)
- `GET /dashboard`: `DashboardController@index` (nombre: `dashboard`). Enrutador inteligente que detecta el rol y redirige o renderiza la vista correspondiente.
- `GET /dashboard/admin`: `DashboardController@admin` (`role:admin`, nombre: `dashboard.admin`). Tablero gerencial con métricas y alertas.
- `GET /dashboard/trabajador`: `DashboardController@trabajador` (`role:trabajador,admin`, nombre: `dashboard.trabajador`). Tablero operativo para atención al mostrador.

### 2. Gestión de Perfil
- `GET /profile`: `ProfileController@edit` (nombre: `profile.edit`). Formulario de datos personales y credenciales.
- `PATCH /profile`: `ProfileController@update` (nombre: `profile.update`). Actualiza nombre y correo con validación única.
- `DELETE /profile`: `ProfileController@destroy` (nombre: `profile.destroy`). Eliminación voluntaria de cuenta.

### 3. Catálogo y Búsqueda de Productos
- `GET /productos/buscar`: `ProductoController@search` (nombre: `productos.search`). Endpoint AJAX para búsqueda rápida por nombre o código de barras desde el terminal POS.
- `GET /productos`: `ProductoController@index` (nombre: `productos.index`). Lista de existencias con alertas visuales de stock bajo.
- `GET /productos/{id}`: `ProductoController@show` (nombre: `productos.show`). Detalle de especificaciones de un producto.

### 4. Punto de Venta (POS) y Despachos
- `GET /ventas`: `VentaController@index` (nombre: `ventas.index`). Terminal interactivo POS con catálogo dinámico, carrito de compras y panel lateral de ventas del día.
- `GET /ventas/crear`: `VentaController@create` (nombre: `ventas.create`). Atajo para iniciar un nuevo ticket de venta.
- `POST /ventas`: `VentaController@store` (nombre: `ventas.store`). Transacción atómica de venta que descuenta inventario con bloqueo pesimista.
- `GET /ventas/{id}`: `VentaController@show` (nombre: `ventas.show`). Consulta en modal o JSON del detalle de un ticket.
- `GET /ventas/{id}/comprobante`: `VentaController@comprobante` (nombre: `ventas.comprobante`). Vista minimalista de ticket térmico (80mm) con integración para descarga directa en PDF sin abrir ventanas secundarias.

### 5. Fórmulas de Mezclas de Color
- `GET /mezclas`: `MezclaController@index` (nombre: `mezclas.index`). Catálogo de recetas de pinturas preparadas.
- `GET /mezclas/crear`: `MezclaController@create` (nombre: `mezclas.create`). Formulario para registro de proporciones de insumos.
- `POST /mezclas`: `MezclaController@store` (nombre: `mezclas.store`). Almacena la fórmula y su desglose porcentual o por litros/galones.
- `GET /mezclas/{id}`: `MezclaController@show` (nombre: `mezclas.show`). Ver fórmula y dosificación exacta.

### 6. Asistente IA de Espacios & Pinturas
- `GET /ia`: `RecomendacionIAController@index` (nombre: `ia.index`). Formulario de asesoría técnica para clientes.
- `POST /ia/generar`: `RecomendacionIAController@generar` (nombre: `ia.generar`). Procesamiento algorítmico del área a pintar y stock disponible.
- `GET /ia/resultado/{id}`: `RecomendacionIAController@resultado` (nombre: `ia.resultado`). Resumen de rendimiento y materiales recomendados.
- `GET /ia/historial`: `RecomendacionIAController@historial` (nombre: `ia.historial`). Histórico de cálculos realizados.

### 7. Kardex / Movimientos de Inventario
- `GET /movimientos`: `MovimientoInventarioController@index` (nombre: `movimientos.index`). Consulta y auditoría de entradas y salidas de mercancía.

---

## 🛡️ Módulo Exclusivo para Administrador (`middleware: role:admin`)

Rutas protegidas por el middleware `CheckRole` para usuarios con rol administrador (`id_rol = 1`). Cualquier intento de acceso por otro rol resulta en respuesta HTTP 403 Forbidden.

### 1. Administración de Productos
- `GET /productos/crear`: `ProductoController@create` (`productos.create`)
- `POST /productos`: `ProductoController@store` (`productos.store`)
- `GET /productos/{id}/editar`: `ProductoController@edit` (`productos.edit`)
- `PUT /productos/{id}`: `ProductoController@update` (`productos.update`)
- `PATCH /productos/{id}/toggle`: `ProductoController@toggle` (`productos.toggle`) - Habilitar/deshabilitar disponibilidad.
- `DELETE /productos/{id}`: `ProductoController@destroy` (`productos.destroy`) - Eliminar producto del catálogo.

### 2. Administración de Categorías
- `GET /categorias`: `CategoriaController@index` (`categorias.index`)
- `POST /categorias`: `CategoriaController@store` (`categorias.store`)
- `PUT /categorias/{id}`: `CategoriaController@update` (`categorias.update`)
- `PATCH /categorias/{id}/toggle`: `CategoriaController@toggle` (`categorias.toggle`)
- `DELETE /categorias/{id}`: `CategoriaController@destroy` (`categorias.destroy`) - Con validación relacional de productos activos.

### 3. Modificaciones Críticas de Inventario y Ventas
- `POST /movimientos`: `MovimientoInventarioController@store` (`movimientos.store`) - Registro de entradas manuales o ajustes por merma.
- `POST /ventas/{id}/anular`: `VentaController@anular` (`ventas.anular`) - Anulación de ticket con reversión inmediata de stock y creación de movimiento de entrada.
- `PUT /mezclas/{id}`: `MezclaController@update` (`mezclas.update`) - Modificación de proporciones de una fórmula existente.
- `DELETE /mezclas/{id}`: `MezclaController@destroy` (`mezclas.destroy`) - Eliminación de receta y sus detalles.

### 4. Reportes Gerenciales y Descarga
- `GET /reportes`: `ReporteController@index` (`reportes.index`) - Panel de control de ventas consolidadas.
- `GET /reportes/ventas`: `ReporteController@ventas` (`reportes.ventas`) - Reporte detallado de facturación.
- `GET /reportes/inventario`: `ReporteController@inventario` (`reportes.inventario`) - Balance valorizado de existencias.
- `GET /reportes/mezclas`: `ReporteController@mezclas` (`reportes.mezclas`) - Reporte de preparación de pinturas.

### 5. Gestión de Personal y Usuarios
- `GET /usuarios`: `UsuarioController@index` (`usuarios.index`) - Listado de administradores y trabajadores.
- `GET /usuarios/crear`: `UsuarioController@create` (`usuarios.create`) - Formulario de vinculación.
- `POST /usuarios`: `UsuarioController@store` (`usuarios.store`) - Creación de credenciales con cifrado seguro.
- `GET /usuarios/{id}`: `UsuarioController@show` (`usuarios.show`) - Detalle y actividad del usuario.
- `GET /usuarios/{id}/editar`: `UsuarioController@edit` (`usuarios.edit`) - Formulario de edición.
- `PUT /usuarios/{id}`: `UsuarioController@update` (`usuarios.update`) - Actualización de datos y roles.
- `PATCH /usuarios/{id}/toggle`: `UsuarioController@toggle` (`usuarios.toggle`) - Bloqueo de acceso al sistema.
- `DELETE /usuarios/{id}`: `UsuarioController@destroy` (`usuarios.destroy`) - Baja de empleado (protegido contra auto-eliminación).

---

## 💻 Comandos de Consola (`routes/console.php`)

- **`inspire`**: Comando nativo de Laravel para verificar la ejecución de la consola de comandos de Artisan en entornos interactivos o scripts de despliegue.
  ```bash
  php artisan inspire
  ```

