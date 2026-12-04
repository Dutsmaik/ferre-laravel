<?php

namespace App\Http\Controllers;

use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use App\Services\InventoryService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $query = Venta::with(['usuario', 'detalles.producto']);

        // Si es trabajador, puede ver solo sus ventas o todas según configuración
        if ($request->user()->isTrabajador()) {
            $query->where('id_usuario', $request->user()->id_usuario);
        } elseif ($request->filled('id_usuario')) {
            $query->where('id_usuario', $request->id_usuario);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_venta', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_venta', '<=', $request->fecha_hasta);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_venta', $search)
                    ->orWhere('observaciones', 'like', "%{$search}%");
            });
        }

        $productosEnStock = Producto::with('categoria')
            ->where('estado', 1)
            ->where('stock_actual', '>', 0)
            ->orderBy('nombre_producto')
            ->get();

        $user = $request->user();
        if ($user && $user->isAdmin()) {
            $ventas = $query->orderByDesc('id_venta')->paginate(15)->withQueryString();
            $usuarios = User::where('estado', 1)->orderBy('nombre_completo')->get();

            $ventasData = $ventas->map(function ($v) {
                return [
                    'id_venta' => $v->id_venta,
                    'fecha' => $v->fecha_venta ? $v->fecha_venta->format('d/m/Y H:i') : 'N/A',
                    'cajero' => $v->usuario->nombre_completo ?? 'N/A',
                    'observaciones' => $v->observaciones ?: 'Consumidor Final',
                    'estado' => $v->estado,
                    'metodo_pago' => $v->metodo_pago ?: 'efectivo',
                    'referencia_pago' => $v->referencia_pago ?: '',
                    'total' => (float) $v->total,
                    'comprobante_url' => route('ventas.comprobante', $v->id_venta),
                    'detalles' => $v->detalles->map(function ($d) {
                        return [
                            'nombre' => $d->producto->nombre_producto ?? 'Producto no disponible',
                            'codigo' => $d->producto->codigo_producto ?? 'N/A',
                            'unidad' => $d->producto->unidad_medida ?? 'unid.',
                            'cantidad' => $d->cantidad,
                            'precio_unitario' => (float) $d->precio_unitario,
                            'subtotal' => (float) $d->subtotal,
                        ];
                    })->values()->all(),
                ];
            })->keyBy('id_venta');

            return view('admin.ventas.index', compact('ventas', 'usuarios', 'productosEnStock', 'ventasData'));
        }

        // Si es trabajador, filtra sus ventas por defecto
        $ventas = $query->where('id_usuario', $user?->id_usuario)->orderByDesc('id_venta')->paginate(15)->withQueryString();

        $ventasData = $ventas->map(function ($v) {
            return [
                'id_venta' => $v->id_venta,
                'fecha' => $v->fecha_venta ? $v->fecha_venta->format('d/m/Y H:i') : 'N/A',
                'cajero' => $v->usuario->nombre_completo ?? 'N/A',
                'observaciones' => $v->observaciones ?: 'Consumidor Final',
                'estado' => $v->estado,
                'metodo_pago' => $v->metodo_pago ?: 'efectivo',
                'referencia_pago' => $v->referencia_pago ?: '',
                'total' => (float) $v->total,
                'comprobante_url' => route('ventas.comprobante', $v->id_venta),
                'detalles' => $v->detalles->map(function ($d) {
                    return [
                        'nombre' => $d->producto->nombre_producto ?? 'Producto no disponible',
                        'codigo' => $d->producto->codigo_producto ?? 'N/A',
                        'unidad' => $d->producto->unidad_medida ?? 'unid.',
                        'cantidad' => $d->cantidad,
                        'precio_unitario' => (float) $d->precio_unitario,
                        'subtotal' => (float) $d->subtotal,
                    ];
                })->values()->all(),
            ];
        })->keyBy('id_venta');

        return view('trabajador.ventas.index', compact('ventas', 'productosEnStock', 'ventasData'));
    }

    public function create()
    {
        return redirect()->route('ventas.index', ['action' => 'pos']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'observaciones' => 'nullable|string|max:500',
            'metodo_pago' => 'nullable|string|in:efectivo,tarjeta,nequi,pse',
            'referencia_pago' => 'nullable|string|max:100',
            'productos' => 'required|array|min:1',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'nullable|numeric|min:0',
            'productos.*.precio_unitario' => 'nullable|numeric|min:0',
        ], [
            'productos.required' => 'Debes agregar al menos un producto al carrito de venta.',
            'productos.min' => 'El carrito no puede estar vacío.',
        ]);

        try {
            $idVenta = DB::transaction(function () use ($validated, $request) {
                $subtotal = 0;
                $detallesValidados = [];

                foreach ($validated['productos'] as $item) {
                    $producto = Producto::lockForUpdate()->findOrFail($item['id_producto']);
                    $cantidad = (int) $item['cantidad'];
                    $precio = isset($item['precio']) ? (float) $item['precio'] : (isset($item['precio_unitario']) ? (float) $item['precio_unitario'] : (float) $producto->precio_venta);

                    if ($cantidad > $producto->stock_actual) {
                        throw new Exception("Stock insuficiente para '{$producto->nombre_producto}'. Disponible: {$producto->stock_actual}, Solicitado: {$cantidad}");
                    }

                    $lineSubtotal = $precio * $cantidad;
                    $subtotal += $lineSubtotal;

                    $detallesValidados[] = [
                        'producto' => $producto,
                        'cantidad' => $cantidad,
                        'precio' => $precio,
                        'subtotal' => $lineSubtotal,
                    ];
                }

                // Crear Venta
                $metodoPago = $validated['metodo_pago'] ?? 'efectivo';
                $referenciaPago = $validated['referencia_pago'] ?? null;

                $venta = Venta::create([
                    'id_usuario' => $request->user()->id_usuario,
                    'fecha_venta' => now(),
                    'subtotal' => $subtotal,
                    'total' => $subtotal,
                    'estado' => 'completada',
                    'metodo_pago' => $metodoPago,
                    'referencia_pago' => $referenciaPago,
                    'observaciones' => trim($validated['observaciones'] ?? ''),
                ]);

                // Registrar detalles y descontar inventario
                $invService = new InventoryService;
                foreach ($detallesValidados as $item) {
                    DetalleVenta::create([
                        'id_venta' => $venta->id_venta,
                        'id_producto' => $item['producto']->id_producto,
                        'cantidad' => $item['cantidad'],
                        'precio_unitario' => $item['precio'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $invService->registrarMovimiento([
                        'id_producto' => $item['producto']->id_producto,
                        'id_usuario' => $request->user()->id_usuario,
                        'tipo_movimiento' => 'salida',
                        'cantidad' => $item['cantidad'],
                        'motivo' => 'Venta POS #'.$venta->id_venta,
                        'referencia' => 'VENTA-'.$venta->id_venta,
                    ]);
                }

                return $venta->id_venta;
            });

            return redirect()->route('ventas.index')->with('success', "¡Venta #{$idVenta} registrada con éxito!");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al procesar la venta: '.$e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        $venta = Venta::with(['usuario', 'detalles.producto.categoria'])->findOrFail($id);
        if ($request->wantsJson()) {
            return response()->json($venta);
        }

        return redirect()->route('ventas.index', ['action' => 'show', 'id' => $id]);
    }

    public function anular(Request $request, $id)
    {
        $user = $request->user();

        // Solo admin puede anular ventas
        if (! $user->isAdmin()) {
            abort(403, 'Solo un administrador puede anular ventas.');
        }

        $venta = Venta::with('detalles.producto')->findOrFail($id);

        if ($venta->isAnulada()) {
            return back()->with('warning', 'Esta venta ya se encuentra anulada.');
        }

        try {
            DB::transaction(function () use ($venta, $user) {
                $invService = new InventoryService;

                // Reintegrar stock de cada producto
                foreach ($venta->detalles as $detalle) {
                    $invService->registrarMovimiento([
                        'id_producto' => $detalle->id_producto,
                        'id_usuario' => $user->id_usuario,
                        'tipo_movimiento' => 'entrada',
                        'cantidad' => $detalle->cantidad,
                        'motivo' => 'Anulación de Venta #'.$venta->id_venta,
                        'referencia' => 'ANULACION-VENTA-'.$venta->id_venta,
                    ]);
                }

                $venta->estado = 'anulada';
                $venta->observaciones = trim($venta->observaciones.' [ANULADA por '.$user->nombre_completo.' el '.now()->format('d/m/Y H:i').']');
                $venta->save();
            });

            return back()->with('success', "La venta #{$venta->id_venta} ha sido anulada y el stock fue restaurado al inventario.");
        } catch (Exception $e) {
            return back()->with('error', 'Error al anular venta: '.$e->getMessage());
        }
    }

    public function comprobante(Request $request, $id)
    {
        $venta = Venta::with(['usuario', 'detalles.producto'])->findOrFail($id);
        $view = $request->user()?->isAdmin() ? 'admin.ventas.comprobante' : 'trabajador.ventas.comprobante';

        return view($view, compact('venta'));
    }
}
