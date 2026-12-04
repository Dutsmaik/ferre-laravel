# Documentación Técnica del Núcleo de la Aplicación (`app/`)

Este documento detalla la arquitectura, responsabilidades, métodos, modelos, servicios transaccionales, middlewares y proveedores que conforman la lógica de negocio del sistema **FerrePinturas Yogurt**.

---

## 📑 Tabla de Contenidos

1. [Estructura del Directorio `app/`](#estructura-del-directorio-app)
2. [Capa de Servicios (`app/Services/`)](#capa-de-servicios-appservices)
   - [InventoryService](#inventoryservice)
   - [IAService](#iaservice)
3. [Modelos Eloquent (`app/Models/`)](#modelos-eloquent-appmodels)
4. [Controladores del Sistema (`app/Http/Controllers/`)](#controladores-del-sistema-apphttpcontrollers)
   - [Controladores Principales](#controladores-principales)
   - [Controladores de Autenticación (`Auth/`)](#controladores-de-autenticación-auth)
5. [Seguridad y Validación (`Middleware` y `Requests`)](#seguridad-y-validación-middleware-y-requests)
6. [Proveedores y Componentes de Vista](#proveedores-y-componentes-de-vista)

---

## 📁 Estructura del Directorio `app/`

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                     # Controladores del ciclo de autenticación
│   │   ├── CategoriaController.php    # Gestión de categorías de productos
│   │   ├── Controller.php             # Controlador base de Laravel
│   │   ├── DashboardController.php    # Tableros diferenciados Admin / Trabajador
│   │   ├── MezclaController.php       # Catálogo y fórmulas de pinturas
│   │   ├── MovimientoInventarioController.php # Auditoría y Kardex de inventario
│   │   ├── ProductoController.php     # Catálogo de productos e inventario
│   │   ├── ProfileController.php      # Edición de perfil de usuario
│   │   ├── RecomendacionIAController.php # Asistente inteligente de pinturas
│   │   ├── ReporteController.php      # Generación de reportes y balances
│   │   ├── UsuarioController.php      # Gestión de empleados y credenciales
│   │   └── VentaController.php        # Terminal POS, tickets y anulación
│   ├── Middleware/
│   │   └── CheckRole.php              # Control de acceso basado en roles
│   └── Requests/
│       ├── Auth/LoginRequest.php      # Validación y rate limiting de login
│       └── ProfileUpdateRequest.php   # Validación de datos de usuario
├── Models/                            # Entidades de base de datos
├── Providers/
│   └── AppServiceProvider.php         # Configuración global del framework
├── Services/                          # Lógica de negocio y transacciones complejas
│   ├── IAService.php                  # Cálculos de rendimiento y recomendaciones
│   └── InventoryService.php           # Operaciones atómicas de stock y kardex
└── View/Components/                   # Componentes de renderizado de layouts
```

---

## ⚙️ Capa de Servicios (`app/Services/`)

### `InventoryService.php`
- **Ubicación:** `app/Services/InventoryService.php`
- **Propósito:** Centralizar las mutaciones de stock de productos mediante operaciones atómicas con bloqueo pesimista (`lockForUpdate`), asegurando que nunca ocurra sobreventa o inconsistencia en inventario ante compras concurrentes.
- **Métodos Principales:**
  1. `registrarSalidaVenta(Producto $producto, float|int $cantidad, int $idVenta, int $idUsuario)`:
     - Ejecuta una verificación del stock actual.
     - Si el stock es insuficiente, lanza una excepción `\Exception("Stock insuficiente para el producto...")`.
     - Reduce el campo `stock_actual` del producto.
     - Registra un registro en `movimiento_inventarios` con `tipo_movimiento = 'SALIDA'`, motivo `'Venta #<id>'` y referencia a la venta.
  2. `registrarEntrada(Producto $producto, float|int $cantidad, string $motivo, int $idUsuario)`:
     - Incrementa el campo `stock_actual`.
     - Registra una `ENTRADA` en el historial de movimientos de inventario.
  3. `revertirVenta(Venta $venta, int $idUsuario)`:
     - Itera sobre todos los items de `$venta->detalles`.
     - Bloquea la fila del producto (`lockForUpdate`).
     - Devuelve la cantidad vendida al `stock_actual`.
     - Crea un movimiento de `'ENTRADA'` con motivo `"Anulación de Venta #{$venta->id_venta}"`.

---

### `IAService.php`
- **Ubicación:** `app/Services/IAService.php`
- **Propósito:** Motor de cálculo volumétrico y recomendación de productos para trabajos de pintura según superficie, estado de pared y ambiente.
- **Lógica de Cálculo:**
  1. **Estimación de Área:** Multiplica alto por ancho o toma los metros cuadrados directos ingresados.
  2. **Factor de Manos y Superficie:**
     - Aplica un rendimiento promedio según tipo de superficie (rugosa: 25-30 m²/galón, lisa: 35-40 m²/galón).
     - Calcula el total de galones requeridos considerando el número de manos (1, 2 o 3 manos recomendadas).
  3. **Selección y Filtrado de Insumos:**
     - Busca en la base de datos productos activos de tipo pintura/esmalte/vinilo.
     - Verifica disponibilidad real de stock (`stock_actual > 0`).
     - Genera una propuesta balanceada con insumos complementarios (lijas, cintas de enmascarar, rodillos, brochas, disolventes/thinner).

---

## 🗄️ Modelos Eloquent (`app/Models/`)

Todos los modelos se encuentran en `app/Models/` y mapean las tablas de la base de datos MySQL con nombres de clave primaria personalizados según el esquema relacional:

| Modelo | Tabla Asociada | Clave Primaria | Timestamps | Relaciones Clave |
| :--- | :--- | :--- | :--- | :--- |
| **`User`** | `usuarios` | `id_usuario` | `false` | `belongsTo(Rol::class, 'id_rol')`, `hasMany(Venta::class, 'id_usuario')` |
| **`Rol`** | `roles` | `id_rol` | `false` | `hasMany(User::class, 'id_rol')` |
| **`Categoria`** | `categorias` | `id_categoria` | `false` | `hasMany(Producto::class, 'id_categoria')` |
| **`Producto`** | `productos` | `id_producto` | `false` | `belongsTo(Categoria::class, 'id_categoria')`, `hasMany(DetalleVenta::class)`, `hasMany(MovimientoInventario::class)` |
| **`Venta`** | `ventas` | `id_venta` | `false` | `belongsTo(User::class, 'id_usuario')`, `hasMany(DetalleVenta::class, 'id_venta')` |
| **`DetalleVenta`** | `detalle_ventas` | `id_detalle` | `false` | `belongsTo(Venta::class, 'id_venta')`, `belongsTo(Producto::class, 'id_producto')` |
| **`Mezcla`** | `mezclas` | `id_mezcla` | `false` | `hasMany(DetalleMezcla::class, 'id_mezcla')` |
| **`DetalleMezcla`** | `detalle_mezclas` | `id_detalle_mezcla`| `false` | `belongsTo(Mezcla::class, 'id_mezcla')`, `belongsTo(Producto::class, 'id_producto')` |
| **`MovimientoInventario`**| `movimientos_inventario`| `id_movimiento` | `false` | `belongsTo(Producto::class, 'id_producto')`, `belongsTo(User::class, 'id_usuario')` |
| **`RecomendacionIA`** | `recomendaciones_ia` | `id_recomendacion` | `false` | `belongsTo(User::class, 'id_usuario')`, `hasMany(DetalleRecomendacionIA::class)` |
| **`DetalleRecomendacionIA`** | `detalle_recomendaciones_ia` | `id_detalle` | `false` | `belongsTo(RecomendacionIA::class)`, `belongsTo(Producto::class, 'id_producto')` |

### Peculiaridades de `app/Models/User.php`:
- Implementa `Authenticatable`, `Authorizable` y `CanResetPassword`.
- Reasigna el campo de email predeterminado de Laravel:
  ```php
  public function getAuthIdentifierName() { return 'correo'; }
  ```
- Campos `$fillable`: `nombre_completo`, `correo`, `password`, `id_rol`, `telefono`, `estado`.
- Métodos auxiliares: `isAdmin()` (`id_rol === 1`) y `isTrabajador()` (`id_rol === 2`).

---

## 🎮 Controladores del Sistema (`app/Http/Controllers/`)

### Controladores Principales

#### 1. `DashboardController.php`
- **Ruta asociada:** `GET /dashboard`
- **Lógica:**
  - Detecta el rol del usuario autenticado (`auth()->user()->id_rol`).
  - **Si es Administrador (`id_rol == 1`):** Retorna `admin.dashboard` calculando:
    - Total de ventas del día actual.
    - Cantidad de productos en nivel de alerta / stock bajo.
    - Productos agotados.
    - Gráfico/resumen de transacciones recientes.
  - **Si es Trabajador (`id_rol == 2`):** Retorna `trabajador.dashboard` con:
    - Ventas realizadas por el usuario hoy.
    - Atajos al terminal POS y consulta rápida de existencias.
    - Últimas fórmulas de pinturas registradas.

#### 2. `VentaController.php`
- **Rutas asociadas:**
  - `GET /ventas` (Terminal POS principal)
  - `POST /ventas` (Guardar venta transaccional)
  - `GET /ventas/{id}/ticket` (Datos de la venta o vista previa de ticket)
  - `GET /ventas/{id}/comprobante` (Vista especial optimizada para impresión en 80mm)
  - `DELETE /ventas/{id}` (Anular venta - solo Administrador)
- **Proceso Crítico en `store(Request $request)`:**
  1. Inicia `DB::beginTransaction()`.
  2. Valida la lista de productos y cantidades recibidas.
  3. Crea el registro en `ventas` (cliente, total, estado = `'COMPLETADA'`, usuario autenticado).
  4. Recorre cada artículo del carrito:
     - Llama a `InventoryService::registrarSalidaVenta()` para restar stock con bloqueo `lockForUpdate`.
     - Inserta el registro en `detalle_ventas` con precio unitario congelado y subtotal.
  5. Ejecuta `DB::commit()`.
  6. Si ocurre un fallo o stock insuficiente, ejecuta `DB::rollBack()` y responde con mensaje descriptivo de error.

#### 3. `ProductoController.php`
- **Rutas asociadas:**
  - `GET /productos` (Administrador: CRUD completo | Trabajador: catálogo de existencias)
  - `POST /productos` (Creación de producto nuevo)
  - `PUT /productos/{id}` (Actualización de datos y ajuste de stock)
  - `DELETE /productos/{id}` (Eliminación lógica o física)
- **Validaciones:** Códigos únicos, precios no negativos, carga de imágenes a `public/storage/productos/`.

#### 4. `MezclaController.php`
- **Rutas asociadas:**
  - `GET /mezclas` (Listado de fórmulas y proporciones)
  - `POST /mezclas` (Creación de fórmula con insumos dinámicos en base a unidades Galón, Litro, Cuarto)
  - `PUT /mezclas/{id}` (Edición de fórmula con reemplazo transaccional de insumos en `detalle_mezclas`)
  - `DELETE /mezclas/{id}` (Eliminación de mezcla y sus detalles)

#### 5. `CategoriaController.php`
- **Rutas asociadas:** `GET /categorias`, `POST /categorias`, `PUT /categorias/{id}`, `DELETE /categorias/{id}`
- **Regla de Negocio en `destroy($id)`:**
  - Verifica si existen productos asociados a la categoría (`$categoria->productos()->count() > 0`).
  - Si existen productos, bloquea la eliminación con una advertencia impidiendo inconsistencias relacionales.

#### 6. `UsuarioController.php`
- **Rutas asociadas:** `GET /usuarios`, `POST /usuarios`, `PUT /usuarios/{id}`, `DELETE /usuarios/{id}`
- **Reglas de Seguridad:**
  - Impide que el usuario autenticado se elimine o deshabilite a sí mismo.
  - Exige contraseña cifrada con `Hash::make()` al crear o actualizar credenciales.
  - Permite alternar el estado del usuario (`estado = 1` activo, `estado = 0` inactivo).

#### 7. `MovimientoInventarioController.php`
- **Rutas asociadas:** `GET /movimientos`
- **Funcionalidad:** Muestra el historial completo de entradas (con proveedor registrado), salidas, ventas y anulaciones con filtros por fecha, tipo de movimiento, producto y búsqueda por motivo/proveedor/documento.

#### 8. `ReporteController.php`
- **Rutas asociadas:** `GET /reportes`
- **Funcionalidad:** Filtra balances de ventas por rangos de fecha, productos con mayor rotación, rentabilidad estimada y permite la descarga directa del balance en formato PDF con maquetación limpia.

#### 9. `RecomendacionIAController.php`
- **Rutas asociadas:** `GET /ia`, `POST /ia/calcular`
- **Funcionalidad:** Procesa las dimensiones, tipo de pintura y estado de pared ingresados por el trabajador o admin, llamando a `IAService` y guardando el historial de la recomendación en `recomendaciones_ia`.

---

### Controladores de Autenticación (`Auth/`)

Laravel Breeze adaptado al modelo de usuario personalizado:
- **`AuthenticatedSessionController.php`:** Gestiona el formulario de inicio de sesión (`create`), la validación y regeneración de sesión (`store`), y la finalización de sesión (`destroy`).
- **`RegisteredUserController.php`:** Registro inicial de usuarios.
- **`PasswordResetLinkController.php` & `NewPasswordController.php`:** Envío de enlaces de restablecimiento de contraseña vía correo y actualización de credenciales.
- **`ConfirmablePasswordController.php`:** Confirmación de contraseña antes de acciones sensibles.
- **`PasswordController.php`:** Actualización de contraseña desde el perfil.
- **`EmailVerificationPromptController.php` & `VerifyEmailController.php`:** Flujo de verificación de correo electrónico.

---

## 🛡️ Seguridad y Validación (`Middleware` y `Requests`)

### `app/Http/Middleware/CheckRole.php`
Este middleware intercepta las peticiones y evalúa:
1. Si el usuario está autenticado.
2. Si el usuario se encuentra activo (`$user->estado == 1`). Si está inactivo (`estado == 0`), destruye la sesión y redirige al login con alerta de cuenta inhabilitada.
3. Comprueba el rol esperado:
   - `role:admin`: Exige estrictamente `id_rol === 1`.
   - Si no cumple el rol requerido, redirige al usuario con un error `403 No Autorizado` o a su dashboard correspondiente.

### `app/Http/Requests/Auth/LoginRequest.php`
- Valida los campos `correo` (email válido y obligatorio) y `password`.
- Implementa protección contra ataques de fuerza bruta mediante **Rate Limiting** (`RateLimiter::hit()` / `RateLimiter::ensureIsNotRateLimited()`).

### `app/Http/Requests/ProfileUpdateRequest.php`
- Valida la actualización de nombre y correo electrónico asegurando la regla `unique:usuarios,correo` ignorando el ID del usuario en sesión.

---

## 🧩 Proveedores y Componentes de Vista

### `app/Providers/AppServiceProvider.php`
- Configura paginación por defecto con estilos de Tailwind CSS (`Paginator::useTailwind()`).
- Configura directivas Blade personalizadas y esquemas de cadenas de texto para MySQL (`Schema::defaultStringLength(191)`).

### `app/View/Components/AppLayout.php` & `GuestLayout.php`
- `AppLayout`: Renderiza la vista maestra de la aplicación autenticada (`resources/views/layouts/app.blade.php`).
- `GuestLayout`: Renderiza la vista base para formularios públicos como login y recuperación de contraseña (`resources/views/layouts/guest.blade.php`).

