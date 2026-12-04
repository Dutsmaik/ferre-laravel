<?php

namespace App\Http\Controllers;

use App\Models\Mezcla;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\RecomendacionIA;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Entry point for dashboard - redirects or shows dashboard based on user role.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->admin($request);
        }

        return $this->trabajador($request);
    }

    /**
     * Dashboard for Administrator.
     */
    public function admin(Request $request)
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        // Key Metrics
        $ventasHoy = Venta::where('estado', 'completada')
            ->whereDate('fecha_venta', $today)
            ->sum('total');

        $ventasMes = Venta::where('estado', 'completada')
            ->where('fecha_venta', '>=', $thisMonth)
            ->sum('total');

        $numVentasHoy = Venta::where('estado', 'completada')
            ->whereDate('fecha_venta', $today)
            ->count();

        $totalProductos = Producto::where('estado', 1)->count();

        $productosBajoStock = Producto::where('estado', 1)
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->orderBy('stock_actual', 'asc')
            ->take(8)
            ->get();

        $countBajoStock = Producto::where('estado', 1)
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->count();

        // Inventory valuation
        $valorInventario = Producto::where('estado', 1)
            ->selectRaw('SUM(stock_actual * precio_venta) as total_venta, SUM(stock_actual * precio_compra) as total_compra')
            ->first();

        // Recent sales
        $ventasRecientes = Venta::with(['usuario', 'detalles.producto'])
            ->orderByDesc('fecha_venta')
            ->take(7)
            ->get();

        // Recent inventory movements
        $movimientosRecientes = MovimientoInventario::with(['producto', 'usuario'])
            ->orderByDesc('fecha_movimiento')
            ->take(6)
            ->get();

        // Top selling products
        $topProductos = DB::table('detalle_venta')
            ->join('ventas', 'detalle_venta.id_venta', '=', 'ventas.id_venta')
            ->join('productos', 'detalle_venta.id_producto', '=', 'productos.id_producto')
            ->where('ventas.estado', 'completada')
            ->select(
                'productos.id_producto',
                'productos.nombre_producto',
                'productos.codigo_producto',
                DB::raw('SUM(detalle_venta.cantidad) as total_vendido'),
                DB::raw('SUM(detalle_venta.subtotal) as total_recaudado')
            )
            ->groupBy('productos.id_producto', 'productos.nombre_producto', 'productos.codigo_producto')
            ->orderByDesc('total_vendido')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'ventasHoy',
            'ventasMes',
            'numVentasHoy',
            'totalProductos',
            'productosBajoStock',
            'countBajoStock',
            'valorInventario',
            'ventasRecientes',
            'movimientosRecientes',
            'topProductos'
        ));
    }

    /**
     * Dashboard for Worker (Trabajador).
     */
    public function trabajador(Request $request)
    {
        $user = $request->user();
        $today = Carbon::today();

        // Metrics for worker
        $misVentasHoy = Venta::where('id_usuario', $user->id_usuario)
            ->where('estado', 'completada')
            ->whereDate('fecha_venta', $today)
            ->sum('total');

        $numMisVentasHoy = Venta::where('id_usuario', $user->id_usuario)
            ->where('estado', 'completada')
            ->whereDate('fecha_venta', $today)
            ->count();

        // Low stock alerts
        $productosBajoStock = Producto::where('estado', 1)
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->orderBy('stock_actual', 'asc')
            ->take(6)
            ->get();

        // Worker's recent sales
        $misVentasRecientes = Venta::with(['detalles.producto'])
            ->where('id_usuario', $user->id_usuario)
            ->orderByDesc('fecha_venta')
            ->take(6)
            ->get();

        $ventasData = $misVentasRecientes->map(function ($v) use ($user) {
            return [
                'id_venta' => $v->id_venta,
                'fecha' => $v->fecha_venta ? $v->fecha_venta->format('d/m/Y H:i') : 'N/A',
                'cajero' => $user->nombre_completo ?? 'N/A',
                'observaciones' => $v->observaciones ?: 'Consumidor Final',
                'estado' => $v->estado,
                'total' => (float) $v->total,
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

        // Quick mixture recipes available
        $ultimasMezclas = Mezcla::with(['usuario', 'detalles.producto'])
            ->where('estado', 1)
            ->orderByDesc('fecha_creacion')
            ->take(4)
            ->get();

        // Recent AI recommendations
        $ultimasRecomendaciones = RecomendacionIA::orderByDesc('fecha_recomendacion')
            ->take(3)
            ->get();

        return view('trabajador.dashboard', compact(
            'misVentasHoy',
            'numMisVentasHoy',
            'productosBajoStock',
            'misVentasRecientes',
            'ventasData',
            'ultimasMezclas',
            'ultimasRecomendaciones'
        ));
    }
}
