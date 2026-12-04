<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MezclaController;
use App\Http\Controllers\MovimientoInventarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecomendacionIAController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - FerrePinturas Yogurt
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard Router
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->middleware('role:admin')->name('dashboard.admin');
    Route::get('/dashboard/trabajador', [DashboardController::class, 'trabajador'])->middleware('role:trabajador,admin')->name('dashboard.trabajador');

    // Profile routes (Breeze standard)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Módulos compartidos (Admin & Trabajador)
    // Productos: Búsqueda AJAX y lectura
    Route::get('/productos/buscar', [ProductoController::class, 'search'])->name('productos.search');
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/{id}', [ProductoController::class, 'show'])->whereNumber('id')->name('productos.show');

    // Ventas / Punto de Venta (POS)
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/crear', [VentaController::class, 'create'])->name('ventas.create');
    Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');
    Route::get('/ventas/{id}', [VentaController::class, 'show'])->whereNumber('id')->name('ventas.show');
    Route::get('/ventas/{id}/comprobante', [VentaController::class, 'comprobante'])->whereNumber('id')->name('ventas.comprobante');

    // Mezclas de Pinturas
    Route::get('/mezclas', [MezclaController::class, 'index'])->name('mezclas.index');
    Route::get('/mezclas/crear', [MezclaController::class, 'create'])->name('mezclas.create');
    Route::post('/mezclas', [MezclaController::class, 'store'])->name('mezclas.store');
    Route::get('/mezclas/{id}', [MezclaController::class, 'show'])->whereNumber('id')->name('mezclas.show');

    // Asistente IA de Espacios & Pinturas
    Route::get('/ia', [RecomendacionIAController::class, 'index'])->name('ia.index');
    Route::post('/ia/generar', [RecomendacionIAController::class, 'generar'])->name('ia.generar');
    Route::get('/ia/resultado/{id}', [RecomendacionIAController::class, 'resultado'])->whereNumber('id')->name('ia.resultado');
    Route::get('/ia/historial', [RecomendacionIAController::class, 'historial'])->name('ia.historial');

    // Movimientos de inventario (Consulta)
    Route::get('/movimientos', [MovimientoInventarioController::class, 'index'])->name('movimientos.index');

    // ==========================================
    // Módulos Exclusivos de Administrador
    // ==========================================
    Route::middleware(['role:admin'])->group(function () {
        // Gestión completa de productos
        Route::get('/productos/crear', [ProductoController::class, 'create'])->name('productos.create');
        Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
        Route::get('/productos/{id}/editar', [ProductoController::class, 'edit'])->whereNumber('id')->name('productos.edit');
        Route::put('/productos/{id}', [ProductoController::class, 'update'])->whereNumber('id')->name('productos.update');
        Route::patch('/productos/{id}/toggle', [ProductoController::class, 'toggle'])->whereNumber('id')->name('productos.toggle');
        Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->whereNumber('id')->name('productos.destroy');

        // Categorías
        Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
        Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
        Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->whereNumber('id')->name('categorias.update');
        Route::patch('/categorias/{id}/toggle', [CategoriaController::class, 'toggle'])->whereNumber('id')->name('categorias.toggle');
        Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->whereNumber('id')->name('categorias.destroy');

        // Registro manual de movimientos de inventario
        Route::post('/movimientos', [MovimientoInventarioController::class, 'store'])->name('movimientos.store');

        // Anulación de ventas
        Route::post('/ventas/{id}/anular', [VentaController::class, 'anular'])->whereNumber('id')->name('ventas.anular');

        // Mezclas (administración)
        Route::put('/mezclas/{id}', [MezclaController::class, 'update'])->whereNumber('id')->name('mezclas.update');
        Route::delete('/mezclas/{id}', [MezclaController::class, 'destroy'])->whereNumber('id')->name('mezclas.destroy');

        // Reportes
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/ventas', [ReporteController::class, 'ventas'])->name('reportes.ventas');
        Route::get('/reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');
        Route::get('/reportes/mezclas', [ReporteController::class, 'mezclas'])->name('reportes.mezclas');

        // Usuarios del sistema
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{id}', [UsuarioController::class, 'show'])->whereNumber('id')->name('usuarios.show');
        Route::get('/usuarios/{id}/editar', [UsuarioController::class, 'edit'])->whereNumber('id')->name('usuarios.edit');
        Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->whereNumber('id')->name('usuarios.update');
        Route::patch('/usuarios/{id}/toggle', [UsuarioController::class, 'toggle'])->whereNumber('id')->name('usuarios.toggle');
        Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy'])->whereNumber('id')->name('usuarios.destroy');
    });
});

require __DIR__.'/auth.php';
