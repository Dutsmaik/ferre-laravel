<x-app-layout>
    <x-slot name="title">Dashboard Administrador</x-slot>

    {{-- =====================================================
         MODAL: ALERTA DE EXISTENCIAS (se muestra al entrar)
         ===================================================== --}}
    @if($countBajoStock > 0)
    <div id="stockAlertModal" class="fixed inset-0 z-[9999] flex items-center justify-center p-4" style="background:rgba(0,0,0,0.75); backdrop-filter:blur(6px);">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden animate-bounce-in">
            <!-- Header -->
            <div class="p-6 text-center" style="background: linear-gradient(135deg, #7f1d1d, #991b1b);">
                <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-triangle-exclamation text-3xl text-white"></i>
                </div>
                <h2 class="text-xl font-black text-white">¡Alerta de Existencias!</h2>
                <p class="text-red-200 text-xs mt-1">{{ $countBajoStock }} {{ $countBajoStock === 1 ? 'producto requiere' : 'productos requieren' }} reabastecimiento urgente</p>
            </div>
            <!-- Body -->
            <div class="p-5 max-h-64 overflow-y-auto space-y-2">
                @foreach($productosBajoStock as $prod)
                <div class="flex items-center justify-between p-3 rounded-xl border {{ $prod->stock_actual <= 0 ? 'border-red-200 bg-red-50' : 'border-amber-200 bg-amber-50' }}">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ $prod->nombre_producto }}</p>
                        <p class="text-[10px] text-slate-500 font-mono">Cód: {{ $prod->codigo_producto }}</p>
                    </div>
                    <div class="ml-3 flex-shrink-0">
                        @if($prod->stock_actual <= 0)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-black bg-red-600 text-white">
                                <i class="fa-solid fa-circle-xmark text-[10px]"></i> AGOTADO
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-500 text-white">
                                <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                                {{ $prod->stock_actual }}/{{ $prod->stock_minimo }} {{ $prod->unidad_medida }}
                            </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            <!-- Footer -->
            <div class="p-5 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('productos.index', ['stock_status' => 'bajo']) }}" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold text-white text-center transition-all hover:scale-[1.02]" style="background: linear-gradient(135deg, #c17834, #7a4010);">
                    <i class="fa-solid fa-boxes-stacked mr-1"></i> Ver Inventario
                </a>
                <button type="button" onclick="document.getElementById('stockAlertModal').remove()" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 transition-colors">
                    <i class="fa-solid fa-check mr-1"></i> Entendido — OK
                </button>
            </div>
        </div>
    </div>
    <style>
    @keyframes bounceIn {
        0% { transform: scale(0.7); opacity: 0; }
        60% { transform: scale(1.05); opacity: 1; }
        100% { transform: scale(1); }
    }
    .animate-bounce-in { animation: bounceIn 0.4s ease-out; }
    </style>
    @endif

    <!-- Page Title & Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-amber-600"></i>
                <span>Panel de Control Administrativo</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Resumen en tiempo real de operaciones, inventario y rendimiento comercial.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('ventas.index', ['action' => 'pos']) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-lg shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i class="fa-solid fa-cash-register"></i>
                <span>Nueva Venta (POS)</span>
            </a>
            <a href="{{ route('productos.index', ['action' => 'create']) }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-sm transition-colors">
                <i class="fa-solid fa-plus text-amber-600"></i>
                <span>Agregar Producto</span>
            </a>
            <a href="{{ route('ia.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold text-purple-700 bg-purple-50 border border-purple-200 hover:bg-purple-100 shadow-sm transition-colors">
                <i class="fa-solid fa-wand-magic-sparkles text-purple-600"></i>
                <span>Asistente IA</span>
            </a>
        </div>
    </div>

    <!-- Metrics Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Metric 1: Ventas Hoy -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute right-0 top-0 h-full w-1.5 bg-gradient-to-b from-emerald-500 to-teal-600"></div>
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Ventas de Hoy</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-dollar-sign"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">
                $ {{ number_format($ventasHoy, 0, ',', '.') }}
            </div>
            <p class="text-xs text-slate-500 mt-2 flex items-center gap-1.5">
                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                    {{ $numVentasHoy }} transacciones
                </span>
                <span>registradas hoy</span>
            </p>
        </div>

        <!-- Metric 2: Ventas del Mes -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute right-0 top-0 h-full w-1.5 bg-gradient-to-b from-blue-500 to-indigo-600"></div>
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Este Mes</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">
                $ {{ number_format($ventasMes, 0, ',', '.') }}
            </div>
            <p class="text-xs text-slate-500 mt-2">
                <span>Ingresos brutos acumulados</span>
            </p>
        </div>

        <!-- Metric 3: Catálogo de Productos -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute right-0 top-0 h-full w-1.5 bg-gradient-to-b from-amber-500 to-orange-600"></div>
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Productos Activos</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-slate-900 tracking-tight">
                {{ $totalProductos }}
            </div>
            <p class="text-xs text-slate-500 mt-2">
                <span>SKUs disponibles en inventario</span>
            </p>
        </div>

        <!-- Metric 4: Alertas de Stock Bajo -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
            <div class="absolute right-0 top-0 h-full w-1.5 bg-gradient-to-b from-rose-500 to-red-600"></div>
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Alerta de Stock</span>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="text-2xl font-black text-rose-600 tracking-tight">
                {{ $countBajoStock }}
            </div>
            <p class="text-xs text-rose-600 mt-2 font-medium">
                <span>Productos bajo stock mínimo</span>
            </p>
        </div>
    </div>

    <!-- Middle Section: Recent Sales & Stock Alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Left: Recent Sales (2 Columns) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                        <i class="fa-solid fa-receipt text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Ventas Recientes</h2>
                        <p class="text-[11px] text-slate-400">Últimas transacciones registradas</p>
                    </div>
                </div>
                <a href="{{ route('ventas.index') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700 flex items-center gap-1">
                    <span>Ver todas</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="overflow-x-auto mt-4">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 font-semibold border-b border-slate-100 uppercase tracking-wider text-[10px]">
                            <th class="py-2.5 px-3">Venta #</th>
                            <th class="py-2.5 px-3">Vendedor</th>
                            <th class="py-2.5 px-3">Fecha y Hora</th>
                            <th class="py-2.5 px-3">Artículos</th>
                            <th class="py-2.5 px-3 text-right">Total</th>
                            <th class="py-2.5 px-3 text-center">Estado</th>
                            <th class="py-2.5 px-3 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($ventasRecientes as $v)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-3 font-bold text-slate-900">#{{ $v->id_venta }}</td>
                            <td class="py-3 px-3 text-slate-700 font-medium">{{ $v->usuario->nombre_completo ?? 'N/A' }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $v->fecha_venta ? $v->fecha_venta->format('d/m/Y H:i') : 'N/A' }}</td>
                            <td class="py-3 px-3 text-slate-600">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold">
                                    {{ $v->detalles->count() }} prod.
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right font-black text-slate-900">$ {{ number_format($v->total, 0, ',', '.') }}</td>
                            <td class="py-3 px-3 text-center">
                                @if($v->isCompletada())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Completada
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                        Anulada
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                <a href="{{ route('ventas.show', $v->id_venta) }}" class="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Ver Detalle">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-400">No hay ventas registradas recientemente.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Low Stock Alert Card (1 Column) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center">
                        <i class="fa-solid fa-bell text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Alerta de Existencias</h2>
                        <p class="text-[11px] text-slate-400">Productos por reabastecer</p>
                    </div>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                    {{ $countBajoStock }}
                </span>
            </div>

            <div class="mt-4 space-y-3">
                @forelse($productosBajoStock as $prod)
                <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/60 flex items-center justify-between gap-3 hover:bg-slate-50 transition-colors">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-slate-900 truncate">{{ $prod->nombre_producto }}</p>
                        <p class="text-[11px] text-slate-500">Cód: <span class="font-mono text-slate-700">{{ $prod->codigo_producto }}</span></p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold {{ $prod->stock_actual <= 0 ? 'bg-red-500 text-white' : 'bg-amber-100 text-amber-800' }}">
                            {{ $prod->stock_actual }} / {{ $prod->stock_minimo }} {{ $prod->unidad_medida }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-slate-400">
                    <i class="fa-solid fa-circle-check text-2xl text-emerald-500 mb-2"></i>
                    <p class="text-xs font-medium">Todos los productos tienen stock saludable.</p>
                </div>
                @endforelse
            </div>

            @if($countBajoStock > 0)
            <div class="mt-4 pt-3 border-t border-slate-100">
                <a href="{{ route('productos.index', ['stock_status' => 'bajo']) }}" class="block text-center text-xs font-semibold text-amber-600 hover:text-amber-700">
                    Ver todos los productos con stock bajo &rarr;
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Bottom Section: Top Products & Recent Movements -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Selling Products -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                        <i class="fa-solid fa-trophy text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Productos Más Vendidos</h2>
                        <p class="text-[11px] text-slate-400">Ranking por unidades despachadas</p>
                    </div>
                </div>
                <a href="{{ route('reportes.index', ['tab' => 'ventas']) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">Reporte</a>
            </div>

            <div class="mt-4 space-y-3">
                @forelse($topProductos as $idx => $item)
                <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-6 h-6 rounded-full bg-indigo-600 text-white font-bold text-xs flex items-center justify-center flex-shrink-0">
                            {{ $idx + 1 }}
                        </span>
                        <div class="truncate">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $item->nombre_producto }}</p>
                            <p class="text-[10px] text-slate-500 font-mono">{{ $item->codigo_producto }}</p>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <span class="text-xs font-bold text-slate-900">{{ $item->total_vendido }} unid.</span>
                        <p class="text-[10px] text-slate-500">$ {{ number_format($item->total_recaudado, 0, ',', '.') }}</p>
                    </div>
                </div>
                @empty
                <p class="py-6 text-center text-xs text-slate-400">Sin datos de ventas suficientes.</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Stock Movements -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-600 flex items-center justify-center">
                        <i class="fa-solid fa-arrow-right-arrow-left text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Últimos Movimientos de Stock</h2>
                        <p class="text-[11px] text-slate-400">Auditoría en tiempo real</p>
                    </div>
                </div>
                <a href="{{ route('movimientos.index') }}" class="text-xs font-semibold text-teal-600 hover:text-teal-700">Ver kardex</a>
            </div>

            <div class="mt-4 space-y-2.5">
                @forelse($movimientosRecientes as $mov)
                <div class="flex items-center justify-between p-2.5 rounded-xl border border-slate-100 hover:bg-slate-50 transition-colors">
                    <div class="flex items-center gap-2.5 min-w-0">
                        @if($mov->tipo_movimiento === 'entrada')
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                <i class="fa-solid fa-arrow-down"></i>
                            </span>
                        @elseif($mov->tipo_movimiento === 'salida')
                            <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                <i class="fa-solid fa-arrow-up"></i>
                            </span>
                        @else
                            <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold flex-shrink-0">
                                <i class="fa-solid fa-sliders"></i>
                            </span>
                        @endif

                        <div class="truncate">
                            <p class="text-xs font-semibold text-slate-900 truncate">{{ $mov->producto->nombre_producto ?? 'Producto #'.$mov->id_producto }}</p>
                            <p class="text-[10px] text-slate-400">{{ $mov->motivo ?? 'Sin motivo' }} &middot; por {{ $mov->usuario->nombre_completo ?? 'Sistema' }}</p>
                        </div>
                    </div>

                    <div class="text-right flex-shrink-0">
                        <span class="text-xs font-bold {{ $mov->tipo_movimiento === 'entrada' ? 'text-emerald-700' : 'text-slate-800' }}">
                            {{ $mov->tipo_movimiento === 'entrada' ? '+' : '-' }}{{ $mov->cantidad }}
                        </span>
                        <p class="text-[10px] text-slate-400">Saldo: {{ $mov->stock_nuevo }}</p>
                    </div>
                </div>
                @empty
                <p class="py-6 text-center text-xs text-slate-400">Sin movimientos recientes.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
