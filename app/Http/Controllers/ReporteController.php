<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Mezcla;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        // 1. Datos para Reporte de Ventas
        $fechaInicio = $request->get('fecha_desde', Carbon::now()->startOfMonth()->toDateString());
        $fechaFin = $request->get('fecha_hasta', Carbon::now()->toDateString());

        $queryVentas = Venta::where('estado', 'completada')
            ->whereDate('fecha_venta', '>=', $fechaInicio)
            ->whereDate('fecha_venta', '<=', $fechaFin);

        $totalRecaudado = (float) $queryVentas->sum('total');
        $numVentas = $queryVentas->count();
        $ticketPromedio = $numVentas > 0 ? ($totalRecaudado / $numVentas) : 0;

        $ventasPorDia = Venta::where('estado', 'completada')
            ->whereDate('fecha_venta', '>=', $fechaInicio)
            ->whereDate('fecha_venta', '<=', $fechaFin)
            ->selectRaw('DATE(fecha_venta) as fecha, COUNT(*) as cantidad, SUM(total) as total')
            ->groupBy(DB::raw('DATE(fecha_venta)'))
            ->orderBy('fecha')
            ->get();

        $ventasPorUsuario = Venta::join('usuarios', 'ventas.id_usuario', '=', 'usuarios.id_usuario')
            ->where('ventas.estado', 'completada')
            ->whereDate('ventas.fecha_venta', '>=', $fechaInicio)
            ->whereDate('ventas.fecha_venta', '<=', $fechaFin)
            ->select(
                'usuarios.nombre_completo',
                DB::raw('COUNT(ventas.id_venta) as total_ventas'),
                DB::raw('SUM(ventas.total) as total_monto')
            )
            ->groupBy('usuarios.id_usuario', 'usuarios.nombre_completo')
            ->orderByDesc('total_monto')
            ->get();

        $topProductos = DB::table('detalle_venta')
            ->join('ventas', 'detalle_venta.id_venta', '=', 'ventas.id_venta')
            ->join('productos', 'detalle_venta.id_producto', '=', 'productos.id_producto')
            ->where('ventas.estado', 'completada')
            ->whereDate('ventas.fecha_venta', '>=', $fechaInicio)
            ->whereDate('ventas.fecha_venta', '<=', $fechaFin)
            ->select(
                'productos.codigo_producto',
                'productos.nombre_producto',
                DB::raw('SUM(detalle_venta.cantidad) as total_unidades'),
                DB::raw('SUM(detalle_venta.subtotal) as total_ingresos')
            )
            ->groupBy('productos.id_producto', 'productos.codigo_producto', 'productos.nombre_producto')
            ->orderByDesc('total_unidades')
            ->take(10)
            ->get();

        // 2. Datos para Reporte de Inventario
        $totalProductos = Producto::where('estado', 1)->count();
        $productosAgotados = Producto::where('estado', 1)->where('stock_actual', '<=', 0)->count();
        $productosBajoStock = Producto::where('estado', 1)->whereColumn('stock_actual', '<=', 'stock_minimo')->where('stock_actual', '>', 0)->count();

        $valorTotalVenta = Producto::where('estado', 1)->sum(DB::raw('stock_actual * precio_venta'));
        $valorTotalCompra = Producto::where('estado', 1)->sum(DB::raw('stock_actual * precio_compra'));
        $gananciaProyectada = $valorTotalVenta - $valorTotalCompra;

        $categoriasReporte = Categoria::withCount(['productos' => function ($q) {
            $q->where('estado', 1);
        }])->get();

        $criticos = Producto::with('categoria')
            ->where('estado', 1)
            ->whereColumn('stock_actual', '<=', 'stock_minimo')
            ->orderBy('stock_actual')
            ->get();

        // 3. Datos para Reporte de Mezclas
        $totalMezclas = Mezcla::where('estado', 1)->count();
        $mezclasPorAmbiente = Mezcla::where('estado', 1)
            ->select('ambiente', DB::raw('COUNT(*) as total'))
            ->groupBy('ambiente')
            ->get();

        $mezclasRecientes = Mezcla::with(['usuario', 'detalles.producto'])
            ->where('estado', 1)
            ->orderByDesc('fecha_creacion')
            ->get();

        return view('admin.reportes.index', compact(
            'fechaInicio',
            'fechaFin',
            'totalRecaudado',
            'numVentas',
            'ticketPromedio',
            'ventasPorDia',
            'ventasPorUsuario',
            'topProductos',
            'totalProductos',
            'productosAgotados',
            'productosBajoStock',
            'valorTotalVenta',
            'valorTotalCompra',
            'gananciaProyectada',
            'categoriasReporte',
            'criticos',
            'totalMezclas',
            'mezclasPorAmbiente',
            'mezclasRecientes'
        ));
    }

    public function ventas(Request $request)
    {
        return redirect()->route('reportes.index', ['tab' => 'ventas']);
    }

    public function inventario(Request $request)
    {
        return redirect()->route('reportes.index', ['tab' => 'inventario']);
    }

    public function mezclas()
    {
        return redirect()->route('reportes.index', ['tab' => 'mezclas']);
    }
}
