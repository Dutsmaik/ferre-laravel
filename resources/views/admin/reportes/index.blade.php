<x-app-layout>
    <x-slot name="title">Centro de Reportes & Analítica - Administrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-amber-600 font-semibold mb-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Módulo de Administración &middot; Inteligencia de Negocios</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-amber-600"></i>
                <span>Centro de Reportes Gerenciales</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Informes consolidados de facturación, valorización de inventario en bodega y mezclas de pintura.</p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="openReportModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i class="fa-solid fa-file-invoice text-sm"></i>
                <span>Ver Reporte Formal</span>
            </button>
        </div>
    </div>

    <!-- Navigation Tabs Strip -->
    <div class="flex items-center gap-2 bg-slate-200/80 p-1.5 rounded-2xl mb-6 max-w-xl">
        <button type="button" id="tabBtnVentas" onclick="switchReportTab('ventas')" class="flex-1 py-2.5 px-3 rounded-xl text-xs font-bold transition-all {{ !request()->has('tab') || request('tab') === 'ventas' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            <i class="fa-solid fa-receipt mr-1.5 text-orange-600"></i> Ventas & Facturación
        </button>
        <button type="button" id="tabBtnInventario" onclick="switchReportTab('inventario')" class="flex-1 py-2.5 px-3 rounded-xl text-xs font-bold transition-all {{ request('tab') === 'inventario' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            <i class="fa-solid fa-boxes-stacked mr-1.5 text-amber-600"></i> Valorización Inventario
        </button>
        <button type="button" id="tabBtnMezclas" onclick="switchReportTab('mezclas')" class="flex-1 py-2.5 px-3 rounded-xl text-xs font-bold transition-all {{ request('tab') === 'mezclas' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            <i class="fa-solid fa-palette mr-1.5 text-pink-600"></i> Tintometría
        </button>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 1: REPORTE DE VENTAS                                       -->
    <!-- ============================================================== -->
    <div id="reportVentasSection" class="{{ request('tab') && request('tab') !== 'ventas' ? 'hidden' : '' }} space-y-6">
        <!-- Date Filter Form -->
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <form method="GET" action="{{ route('reportes.index') }}" class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <input type="hidden" name="tab" value="ventas">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase">Desde</label>
                        <input type="date" name="fecha_desde" value="{{ $fechaInicio }}" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase">Hasta</label>
                        <input type="date" name="fecha_hasta" value="{{ $fechaFin }}" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900">
                    </div>
                    <div class="pt-4">
                        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-slate-900 hover:bg-slate-800">
                            Actualizar Rango
                        </button>
                    </div>
                </div>
                <span class="text-xs text-slate-400">Periodo analizado: {{ $fechaInicio }} al {{ $fechaFin }}</span>
            </form>
        </div>

        <!-- Ventas Metrics Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Recaudado</span>
                <div class="text-2xl font-black text-slate-900 mt-1">$ {{ number_format($totalRecaudado, 0, ',', '.') }}</div>
                <p class="text-xs text-emerald-600 mt-1 font-semibold">Ventas netas completadas</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Transacciones</span>
                <div class="text-2xl font-black text-blue-600 mt-1">{{ $numVentas }}</div>
                <p class="text-xs text-slate-500 mt-1">Facturas emitidas</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ticket Promedio</span>
                <div class="text-2xl font-black text-amber-600 mt-1">$ {{ number_format($ticketPromedio, 0, ',', '.') }}</div>
                <p class="text-xs text-slate-500 mt-1">Valor medio por compra</p>
            </div>
        </div>

        <!-- Top Products & Sellers Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Top Selling Products -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-trophy text-amber-500"></i> Top 10 Productos Más Vendidos
                </h3>
                <div class="space-y-2.5">
                    @forelse($topProductos as $idx => $tp)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-5 h-5 rounded-full bg-slate-900 text-white font-bold text-[10px] flex items-center justify-center flex-shrink-0">
                                {{ $idx + 1 }}
                            </span>
                            <div class="truncate">
                                <p class="font-bold text-slate-900 truncate">{{ $tp->nombre_producto }}</p>
                                <p class="text-[10px] text-slate-400 font-mono">{{ $tp->codigo_producto }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="font-bold text-slate-900">{{ $tp->total_unidades }} unid.</span>
                            <p class="text-[10px] text-slate-500">$ {{ number_format($tp->total_ingresos, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-center py-6 text-slate-400 text-xs">Sin registros de ventas en este rango.</p>
                    @endforelse
                </div>
            </div>

            <!-- Sellers Ranking -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-users text-blue-500"></i> Rendimiento por Cajero / Vendedor
                </h3>
                <div class="space-y-2.5">
                    @forelse($ventasPorUsuario as $vu)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                        <span class="font-bold text-slate-900">{{ $vu->nombre_completo }}</span>
                        <div class="text-right">
                            <span class="font-black text-slate-900">$ {{ number_format($vu->total_monto, 0, ',', '.') }}</span>
                            <p class="text-[10px] text-slate-500">{{ $vu->total_ventas }} ventas</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-center py-6 text-slate-400 text-xs">Sin registros de cajeros.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 2: REPORTE DE INVENTARIO                                   -->
    <!-- ============================================================== -->
    <div id="reportInventarioSection" class="{{ request('tab') === 'inventario' ? '' : 'hidden' }} space-y-6">
        <!-- Valuation Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total SKUs</span>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ $totalProductos }}</div>
                <p class="text-xs text-slate-500 mt-1">Artículos registrados</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Valor al Costo</span>
                <div class="text-2xl font-black text-slate-700 mt-1">$ {{ number_format($valorTotalCompra, 0, ',', '.') }}</div>
                <p class="text-xs text-slate-400 mt-1">Capital invertido en stock</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Valor al Público</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">$ {{ number_format($valorTotalVenta, 0, ',', '.') }}</div>
                <p class="text-xs text-emerald-600 mt-1 font-semibold">Recaudo potencial</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Margen Bruto Proyectado</span>
                <div class="text-2xl font-black text-amber-600 mt-1">$ {{ number_format($gananciaProyectada, 0, ',', '.') }}</div>
                <p class="text-xs text-slate-500 mt-1">Ganancia estimada</p>
            </div>
        </div>

        <!-- Critical Stock List -->
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i> Alerta: Productos con Existencia Crítica ({{ $criticos->count() }})
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[10px] uppercase">
                            <th class="p-2.5">Código</th>
                            <th class="p-2.5">Producto</th>
                            <th class="p-2.5">Categoría</th>
                            <th class="p-2.5 text-center">Stock Actual</th>
                            <th class="p-2.5 text-center">Stock Mínimo</th>
                            <th class="p-2.5 text-right">Precio Venta</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($criticos as $c)
                        <tr class="hover:bg-slate-50">
                            <td class="p-2.5 font-mono text-slate-600">{{ $c->codigo_producto }}</td>
                            <td class="p-2.5 font-bold text-slate-900">{{ $c->nombre_producto }}</td>
                            <td class="p-2.5 text-slate-600">{{ $c->categoria->nombre_categoria ?? 'Sin categoría' }}</td>
                            <td class="p-2.5 text-center font-bold text-rose-600">{{ $c->stock_actual }} {{ $c->unidad_medida }}</td>
                            <td class="p-2.5 text-center font-semibold text-slate-500">{{ $c->stock_minimo }} {{ $c->unidad_medida }}</td>
                            <td class="p-2.5 text-right font-black text-slate-900">$ {{ number_format($c->precio_venta, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-400">No hay productos en estado crítico.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 3: REPORTE DE MEZCLAS & COLORIMETRÍA                       -->
    <!-- ============================================================== -->
    <div id="reportMezclasSection" class="{{ request('tab') === 'mezclas' ? '' : 'hidden' }} space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Fórmulas</span>
                <div class="text-2xl font-black text-pink-600 mt-1">{{ $totalMezclas }}</div>
                <p class="text-xs text-slate-500 mt-1">Recetas registradas</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-palette text-pink-500"></i> Fórmulas de Color Registradas
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @forelse($mezclasRecientes as $mr)
                <div class="p-3 rounded-xl border border-slate-200 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg shadow-inner flex-shrink-0 border border-slate-200" style="background-color: {{ $mr->codigo_color ?: '#475569' }}"></div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ $mr->nombre_mezcla }}</p>
                        <p class="text-[10px] text-slate-400">{{ $mr->ambiente ?: 'General' }} &middot; {{ $mr->detalles->count() }} componentes</p>
                    </div>
                </div>
                @empty
                <p class="text-slate-400 text-xs">Sin mezclas registradas.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL: VISTA PREVIA FORMAL DE REPORTE                          -->
    <!-- ============================================================== -->
    <div id="modalReportPreview" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-4xl w-full p-6 sm:p-8 my-8 relative animate-scale-up">
            <!-- Modal Header Bar -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-200 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-lg">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Vista Previa de Reporte</h3>
                        <p class="text-xs text-slate-400">Documento corporativo oficial de FerrePinturas</p>
                    </div>
                </div>
                <button type="button" onclick="closeReportModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Printable Sheet Area -->
            <div id="modalPrintSheet" class="p-6 sm:p-8 bg-slate-50/50 rounded-2xl border border-slate-200">
                <!-- Company Header -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-5 border-b-2 border-slate-900">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('img/logo.png') }}" class="h-14 w-14 object-contain rounded-xl shadow-sm" alt="FerrePinturas Logo">
                        <div>
                            <h2 class="text-lg font-black text-slate-900 uppercase tracking-tight">FerrePinturas &middot; Sistema de Gestión</h2>
                            <p class="text-xs font-bold text-amber-700 mt-0.5" id="modalPreviewSubtitle">Reporte Gerencial &middot; Ventas & Facturación</p>
                            <p class="text-[10px] text-slate-400">NIT: 900.123.456-7 &middot; Ferretería y Tintometría Computarizada</p>
                        </div>
                    </div>
                    <div class="text-left sm:text-right text-xs text-slate-600 font-mono">
                        <p><span class="font-bold text-slate-700">Emisión:</span> {{ now()->format('d/m/Y H:i') }}</p>
                        <p><span class="font-bold text-slate-700">Responsable:</span> {{ auth()->user()->nombre_completo ?? 'Administrador General' }}</p>
                        <p><span class="font-bold text-slate-700">Estado:</span> <span class="text-emerald-700 font-bold">● Oficial</span></p>
                    </div>
                </div>

                <!-- Preview Content Body -->
                <div class="mt-6" id="modalDynamicBody">
                    {{-- Contenido dinámico inyectado por JS --}}
                </div>

                <!-- Footer of Document -->
                <div class="mt-8 pt-4 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between text-[11px] text-slate-400">
                    <p>FerrePinturas Yogurt &copy; {{ date('Y') }} &middot; Documento para uso administrativo interno.</p>
                    <p class="font-mono">Página 1 de 1</p>
                </div>
            </div>

            <!-- Modal Action Buttons -->
            <div class="flex items-center justify-between pt-5 mt-4 border-t border-slate-100">
                <button type="button" onclick="closeReportModal()" class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                    <i class="fa-solid fa-xmark mr-1.5"></i> Cerrar Vista Previa
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" id="btnDownloadReport" onclick="downloadReportPdf()" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98] flex items-center gap-2">
                        <i class="fa-solid fa-file-arrow-down text-sm"></i>
                        <span id="btnDownloadReportText">Descargar Reporte (PDF)</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Librería local para exportación directa a PDF sin diálogos de impresión --}}
    <script src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>

    <script>
        let currentActiveTab = '{{ request('tab') ?: 'ventas' }}';

        function switchReportTab(tab) {
            currentActiveTab = tab;
            const vSec = document.getElementById('reportVentasSection');
            const iSec = document.getElementById('reportInventarioSection');
            const mSec = document.getElementById('reportMezclasSection');

            const btnV = document.getElementById('tabBtnVentas');
            const btnI = document.getElementById('tabBtnInventario');
            const btnM = document.getElementById('tabBtnMezclas');

            [vSec, iSec, mSec].forEach(el => el.classList.add('hidden'));
            [btnV, btnI, btnM].forEach(el => {
                el.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                el.classList.add('text-slate-600');
            });

            if (tab === 'ventas') {
                vSec.classList.remove('hidden');
                btnV.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnV.classList.remove('text-slate-600');
            } else if (tab === 'inventario') {
                iSec.classList.remove('hidden');
                btnI.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnI.classList.remove('text-slate-600');
            } else if (tab === 'mezclas') {
                mSec.classList.remove('hidden');
                btnM.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnM.classList.remove('text-slate-600');
            }
        }

        function openReportModal() {
            const body = document.getElementById('modalDynamicBody');
            const subtitle = document.getElementById('modalPreviewSubtitle');

            if (currentActiveTab === 'ventas') {
                subtitle.textContent = 'Reporte Gerencial · Facturación & Ventas (Periodo: {{ $fechaInicio }} al {{ $fechaFin }})';
                body.innerHTML = `
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Total Recaudado</span>
                            <p class="text-xl font-black text-slate-900 mt-0.5">$ {{ number_format($totalRecaudado, 0, ',', '.') }}</p>
                            <span class="text-[10px] text-emerald-600 font-semibold">Neto recibido</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Transacciones</span>
                            <p class="text-xl font-black text-blue-600 mt-0.5">{{ $numVentas }}</p>
                            <span class="text-[10px] text-slate-500">Facturas generadas</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Ticket Promedio</span>
                            <p class="text-xl font-black text-amber-600 mt-0.5">$ {{ number_format($ticketPromedio, 0, ',', '.') }}</p>
                            <span class="text-[10px] text-slate-500">Promedio por venta</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <h4 class="text-xs font-bold text-slate-800 mb-3 flex items-center gap-1.5">
                                <i class="fa-solid fa-trophy text-amber-500"></i> Artículos Más Vendidos
                            </h4>
                            <div class="space-y-2">
                                @forelse($topProductos as $idx => $tp)
                                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-100 text-xs">
                                    <span class="font-semibold text-slate-800">{{ $idx + 1 }}. {{ $tp->nombre_producto }}</span>
                                    <span class="font-bold text-slate-900">{{ $tp->total_unidades }} un. ($ {{ number_format($tp->total_ingresos, 0, ',', '.') }})</span>
                                </div>
                                @empty
                                <p class="text-xs text-slate-400">Sin datos de ventas en este periodo.</p>
                                @endforelse
                            </div>
                        </div>

                        <div class="bg-white p-4 rounded-xl border border-slate-200">
                            <h4 class="text-xs font-bold text-slate-800 mb-3 flex items-center gap-1.5">
                                <i class="fa-solid fa-users text-blue-500"></i> Rendimiento por Cajero
                            </h4>
                            <div class="space-y-2">
                                @forelse($ventasPorUsuario as $vu)
                                <div class="flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-100 text-xs">
                                    <span class="font-semibold text-slate-800">{{ $vu->nombre_completo }}</span>
                                    <span class="font-black text-slate-900">$ {{ number_format($vu->total_monto, 0, ',', '.') }} ({{ $vu->total_ventas }} vts)</span>
                                </div>
                                @empty
                                <p class="text-xs text-slate-400">Sin registros de cajeros.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                `;
            } else if (currentActiveTab === 'inventario') {
                subtitle.textContent = 'Reporte Gerencial · Valorización de Inventario & Existencias Críticas';
                body.innerHTML = `
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Total SKUs</span>
                            <p class="text-lg font-black text-slate-900 mt-0.5">{{ $totalProductos }}</p>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Valor al Costo</span>
                            <p class="text-lg font-black text-slate-700 mt-0.5">$ {{ number_format($valorTotalCompra, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Valor al Público</span>
                            <p class="text-lg font-black text-emerald-600 mt-0.5">$ {{ number_format($valorTotalVenta, 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-slate-200">
                            <span class="text-[10px] font-bold uppercase text-slate-400">Margen Bruto</span>
                            <p class="text-lg font-black text-amber-600 mt-0.5">$ {{ number_format($gananciaProyectada, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-xl border border-slate-200">
                        <h4 class="text-xs font-bold text-slate-800 mb-3 flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation text-rose-500"></i> Artículos con Existencia Crítica ({{ $criticos->count() }})
                        </h4>
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[10px] uppercase font-bold">
                                <tr>
                                    <th class="p-2">Cód</th>
                                    <th class="p-2">Producto</th>
                                    <th class="p-2 text-center">Stock</th>
                                    <th class="p-2 text-center">Mínimo</th>
                                    <th class="p-2 text-right">P. Venta</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($criticos as $c)
                                <tr>
                                    <td class="p-2 font-mono text-slate-500">{{ $c->codigo_producto }}</td>
                                    <td class="p-2 font-bold text-slate-800">{{ $c->nombre_producto }}</td>
                                    <td class="p-2 text-center font-bold text-rose-600">{{ $c->stock_actual }} {{ $c->unidad_medida }}</td>
                                    <td class="p-2 text-center text-slate-500">{{ $c->stock_minimo }}</td>
                                    <td class="p-2 text-right font-black text-slate-800">$ {{ number_format($c->precio_venta, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="p-4 text-center text-slate-400">Inventario en niveles óptimos.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                `;
            } else {
                subtitle.textContent = 'Reporte Gerencial · Catálogo de Tintometría & Fórmulas Maestras';
                body.innerHTML = `
                    <div class="bg-white p-4 rounded-xl border border-slate-200 mb-4">
                        <span class="text-[10px] font-bold uppercase text-slate-400">Total Recetas Tintométricas</span>
                        <p class="text-2xl font-black text-pink-600 mt-1">{{ $totalMezclas }} fórmulas</p>
                    </div>

                    <div class="bg-white p-4 rounded-xl border border-slate-200">
                        <h4 class="text-xs font-bold text-slate-800 mb-3 flex items-center gap-1.5">
                            <i class="fa-solid fa-palette text-pink-500"></i> Fórmulas Registradas en el Sistema
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @forelse($mezclasRecientes as $mr)
                            <div class="p-2.5 rounded-lg border border-slate-200 flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-md shadow-inner border border-slate-300 flex-shrink-0" style="background-color: {{ $mr->codigo_color ?: '#475569' }}"></div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-800 truncate">{{ $mr->nombre_mezcla }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono">{{ $mr->codigo_color }} &middot; {{ $mr->ambiente }} &middot; {{ $mr->detalles->count() }} insumos</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-xs text-slate-400">Sin mezclas registradas.</p>
                            @endforelse
                        </div>
                    </div>
                `;
            }

            document.getElementById('modalReportPreview').classList.remove('hidden');
        }

        function closeReportModal() {
            document.getElementById('modalReportPreview').classList.add('hidden');
        }

        function downloadReportPdf() {
            const sheet = document.getElementById('modalPrintSheet');
            if (!sheet) return;

            const btn = document.getElementById('btnDownloadReport');
            const originalContent = btn.innerHTML;

            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-sm"></i> <span>Generando PDF...</span>';

            const cleanCategory = (currentActiveTab || 'general').toUpperCase();
            const dateStr = new Date().toISOString().slice(0, 10);
            const fileName = 'Reporte_' + cleanCategory + '_FerrePinturas_' + dateStr + '.pdf';

            if (typeof html2pdf !== 'undefined') {
                const opt = {
                    margin:       [8, 8, 8, 8],
                    filename:     fileName,
                    image:        { type: 'jpeg', quality: 0.98 },
                    html2canvas:  { scale: 2, useCORS: true, logging: false },
                    jsPDF:        { unit: 'mm', format: 'letter', orientation: 'portrait' }
                };

                html2pdf().set(opt).from(sheet).save().then(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalContent;
                    if (window.showToast) {
                        window.showToast('¡Reporte ' + fileName + ' descargado con éxito!', 'success');
                    }
                }).catch(err => {
                    console.error('Error generando PDF:', err);
                    btn.disabled = false;
                    btn.innerHTML = originalContent;
                    if (window.showToast) {
                        window.showToast('No se pudo exportar el PDF. Reintentando...', 'warning');
                    }
                });
            } else {
                btn.disabled = false;
                btn.innerHTML = originalContent;
                if (window.showToast) {
                    window.showToast('Librería de exportación no cargada. Actualiza la página.', 'error');
                }
            }
        }
    </script>
</x-app-layout>
