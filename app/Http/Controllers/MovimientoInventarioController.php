<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class MovimientoInventarioController extends Controller
{
    public function index(Request $request)
    {
        $query = MovimientoInventario::with(['producto', 'usuario']);

        if ($request->filled('tipo_movimiento')) {
            $query->where('tipo_movimiento', $request->tipo_movimiento);
        }

        if ($request->filled('id_producto')) {
            $query->where('id_producto', $request->id_producto);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_movimiento', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_movimiento', '<=', $request->fecha_hasta);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('producto', function ($q) use ($search) {
                $q->where('nombre_producto', 'like', "%{$search}%")
                    ->orWhere('codigo_producto', 'like', "%{$search}%");
            })->orWhere('motivo', 'like', "%{$search}%")
                ->orWhere('proveedor', 'like', "%{$search}%")
                ->orWhere('referencia', 'like', "%{$search}%");
        }

        $movimientos = $query->orderByDesc('fecha_movimiento')->paginate(15)->withQueryString();
        $productos = Producto::where('estado', 1)->orderBy('nombre_producto')->get(['id_producto', 'nombre_producto', 'codigo_producto', 'stock_actual']);

        $view = $request->user()?->isAdmin() ? 'admin.movimientos.index' : 'trabajador.movimientos.index';

        return view($view, compact('movimientos', 'productos'));
    }

    public function store(Request $request, InventoryService $inventoryService)
    {
        $validated = $request->validate([
            'id_producto' => 'required|exists:productos,id_producto',
            'tipo_movimiento' => 'required|in:entrada,salida,ajuste',
            'cantidad' => 'required|integer|min:1',
            'proveedor' => 'nullable|string|max:150',
            'motivo' => 'required|string|max:255',
            'referencia' => 'nullable|string|max:100',
        ]);

        try {
            $inventoryService->registrarMovimiento([
                'id_producto' => $validated['id_producto'],
                'id_usuario' => $request->user()->id_usuario,
                'tipo_movimiento' => $validated['tipo_movimiento'],
                'cantidad' => $validated['cantidad'],
                'proveedor' => $request->filled('proveedor') ? trim($request->proveedor) : null,
                'motivo' => trim($validated['motivo']),
                'referencia' => trim($validated['referencia'] ?? 'MANUAL-'.time()),
            ]);

            return back()->with('success', 'Movimiento de inventario registrado y stock actualizado correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al procesar movimiento: '.$e->getMessage());
        }
    }
}
