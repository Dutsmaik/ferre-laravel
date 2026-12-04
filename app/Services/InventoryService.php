<?php

namespace App\Services;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use Exception;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Registrar movimiento y actualizar stock del producto de forma atómica.
     */
    public function registrarMovimiento(array $data): MovimientoInventario
    {
        return DB::transaction(function () use ($data) {
            $producto = Producto::lockForUpdate()->findOrFail($data['id_producto']);
            $tipo = $data['tipo_movimiento']; // entrada, salida, ajuste
            $cantidad = (int) $data['cantidad'];
            $stockAnterior = $producto->stock_actual;

            if ($tipo === 'salida' && $stockAnterior < $cantidad) {
                throw new Exception("Stock insuficiente para '{$producto->nombre_producto}'. Disponible: {$stockAnterior}, Solicitado: {$cantidad}");
            }

            $stockNuevo = match ($tipo) {
                'entrada' => $stockAnterior + $cantidad,
                'salida' => $stockAnterior - $cantidad,
                'ajuste' => $cantidad, // en ajuste, la cantidad representa el nuevo stock deseado
                default => throw new Exception("Tipo de movimiento inválido: {$tipo}"),
            };

            // En caso de ajuste, calculamos la variación real para guardar en cantidad
            $cantidadMov = ($tipo === 'ajuste') ? abs($stockNuevo - $stockAnterior) : $cantidad;

            $producto->stock_actual = $stockNuevo;
            $producto->save();

            return MovimientoInventario::create([
                'id_producto' => $producto->id_producto,
                'id_usuario' => $data['id_usuario'],
                'tipo_movimiento' => $tipo,
                'cantidad' => $cantidadMov,
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => $data['motivo'] ?? null,
                'proveedor' => $data['proveedor'] ?? null,
                'referencia' => $data['referencia'] ?? null,
                'fecha_movimiento' => now(),
            ]);
        });
    }
}
