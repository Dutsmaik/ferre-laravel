<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles
        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id('id_rol');
                $table->string('nombre_rol', 100);
                $table->string('descripcion', 255)->nullable();
                $table->boolean('estado')->default(true);
            });
        }

        // 2. Usuarios
        if (! Schema::hasTable('usuarios')) {
            Schema::create('usuarios', function (Blueprint $table) {
                $table->id('id_usuario');
                $table->unsignedBigInteger('id_rol')->default(2);
                $table->string('nombre_completo', 150);
                $table->string('correo', 150)->unique();
                $table->string('email', 150)->nullable();
                $table->string('password', 255);
                $table->string('telefono', 20)->nullable();
                $table->string('direccion', 255)->nullable();
                $table->boolean('estado')->default(true);
                $table->timestamp('fecha_creacion')->useCurrent();
                $table->timestamp('ultima_sesion')->nullable();
                $table->rememberToken();
                $table->timestamp('updated_at')->nullable();
            });
        }

        // 3. Categorías
        if (! Schema::hasTable('categorias')) {
            Schema::create('categorias', function (Blueprint $table) {
                $table->id('id_categoria');
                $table->string('nombre_categoria', 100);
                $table->string('descripcion', 255)->nullable();
                $table->boolean('estado')->default(true);
                $table->timestamp('fecha_creacion')->useCurrent();
            });
        }

        // 4. Productos
        if (! Schema::hasTable('productos')) {
            Schema::create('productos', function (Blueprint $table) {
                $table->id('id_producto');
                $table->unsignedBigInteger('id_categoria')->nullable();
                $table->string('codigo_producto', 50)->unique();
                $table->string('nombre_producto', 150);
                $table->text('descripcion')->nullable();
                $table->string('imagen', 255)->nullable();
                $table->string('marca', 100)->nullable();
                $table->string('unidad_medida', 30)->default('unidad');
                $table->decimal('precio_compra', 12, 2)->default(0);
                $table->decimal('precio_venta', 12, 2)->default(0);
                $table->integer('stock_actual')->default(0);
                $table->integer('stock_minimo')->default(5);
                $table->boolean('estado')->default(true);
                $table->timestamp('fecha_creacion')->useCurrent();
            });
        }

        // 5. Movimientos Inventario
        if (! Schema::hasTable('movimientos_inventario')) {
            Schema::create('movimientos_inventario', function (Blueprint $table) {
                $table->id('id_movimiento');
                $table->unsignedBigInteger('id_producto');
                $table->unsignedBigInteger('id_usuario');
                $table->string('tipo_movimiento', 20); // entrada, salida, ajuste
                $table->integer('cantidad');
                $table->integer('stock_anterior');
                $table->integer('stock_nuevo');
                $table->string('motivo', 255)->nullable();
                $table->string('referencia', 100)->nullable();
                $table->timestamp('fecha_movimiento')->useCurrent();
            });
        }

        // 6. Ventas
        if (! Schema::hasTable('ventas')) {
            Schema::create('ventas', function (Blueprint $table) {
                $table->id('id_venta');
                $table->unsignedBigInteger('id_usuario');
                $table->timestamp('fecha_venta')->useCurrent();
                $table->decimal('subtotal', 12, 2)->default(0);
                $table->decimal('total', 12, 2)->default(0);
                $table->string('estado', 20)->default('completada'); // completada, anulada
                $table->text('observaciones')->nullable();
            });
        }

        // 7. Detalle Venta
        if (! Schema::hasTable('detalle_venta')) {
            Schema::create('detalle_venta', function (Blueprint $table) {
                $table->id('id_detalle_venta');
                $table->unsignedBigInteger('id_venta');
                $table->unsignedBigInteger('id_producto');
                $table->integer('cantidad');
                $table->decimal('precio_unitario', 12, 2);
                $table->decimal('subtotal', 12, 2);
            });
        }

        // 8. Mezclas
        if (! Schema::hasTable('mezclas')) {
            Schema::create('mezclas', function (Blueprint $table) {
                $table->id('id_mezcla');
                $table->unsignedBigInteger('id_usuario');
                $table->string('nombre_mezcla', 200);
                $table->string('color_resultante', 100)->nullable();
                $table->string('codigo_color', 50)->nullable();
                $table->text('descripcion')->nullable();
                $table->string('ambiente', 100)->nullable();
                $table->decimal('cantidad_total', 10, 2)->default(0);
                $table->string('unidad_medida', 50)->default('litro');
                $table->boolean('estado')->default(true);
                $table->timestamp('fecha_creacion')->useCurrent();
            });
        }

        // 9. Detalle Mezcla
        if (! Schema::hasTable('detalle_mezcla')) {
            Schema::create('detalle_mezcla', function (Blueprint $table) {
                $table->id('id_detalle_mezcla');
                $table->unsignedBigInteger('id_mezcla');
                $table->unsignedBigInteger('id_producto');
                $table->decimal('cantidad', 10, 2)->default(0);
                $table->decimal('porcentaje', 5, 2)->default(0);
                $table->string('observaciones', 255)->nullable();
            });
        }

        // 10. Recomendaciones IA
        if (! Schema::hasTable('recomendaciones_ia')) {
            Schema::create('recomendaciones_ia', function (Blueprint $table) {
                $table->id('id_recomendacion');
                $table->unsignedBigInteger('id_usuario');
                $table->string('ambiente', 100)->nullable();
                $table->string('color_deseado', 100)->nullable();
                $table->text('descripcion_necesidad')->nullable();
                $table->string('foto_ambiente', 255)->nullable();
                $table->longText('resultado_ia')->nullable();
                $table->timestamp('fecha_recomendacion')->useCurrent();
            });
        }

        // 11. Detalle Recomendacion IA
        if (! Schema::hasTable('detalle_recomendacion_ia')) {
            Schema::create('detalle_recomendacion_ia', function (Blueprint $table) {
                $table->id('id_detalle_recomendacion');
                $table->unsignedBigInteger('id_recomendacion');
                $table->unsignedBigInteger('id_mezcla')->nullable();
                $table->unsignedBigInteger('id_producto')->nullable();
                $table->decimal('porcentaje_confianza', 5, 2)->nullable();
                $table->text('justificacion')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_recomendacion_ia');
        Schema::dropIfExists('recomendaciones_ia');
        Schema::dropIfExists('detalle_mezcla');
        Schema::dropIfExists('mezclas');
        Schema::dropIfExists('detalle_venta');
        Schema::dropIfExists('ventas');
        Schema::dropIfExists('movimientos_inventario');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorias');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('roles');
    }
};
