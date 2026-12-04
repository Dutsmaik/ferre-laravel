<x-app-layout>
    <x-slot name="title">Gestión de Ventas & Facturación - Administrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-amber-600 font-semibold mb-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Módulo de Administración &middot; Facturación & Caja</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-cash-register text-orange-600"></i>
                <span>Ventas & Punto de Venta</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Historial de tickets, facturación en tiempo real, anulación de comprobantes y terminal POS.</p>
        </div>

        <div class="flex items-center gap-2.5">
            <button type="button" onclick="openPosModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i class="fa-solid fa-plus-circle text-sm"></i>
                <span>Abrir Terminal POS (Nueva Venta)</span>
            </button>
            <a href="{{ route('reportes.index', ['tab' => 'ventas']) }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-sm transition-colors">
                <i class="fa-solid fa-chart-pie text-slate-400"></i>
                <span>Reportes de Ventas</span>
            </a>
        </div>
    </div>

    <!-- Metrics Cards Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Transacciones Listadas</span>
            <div class="text-xl font-black text-slate-900 mt-1">{{ $ventas->total() }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Productos Disponibles</span>
            <div class="text-xl font-black text-emerald-600 mt-1">{{ $productosEnStock->count() }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Vendedores Activos</span>
            <div class="text-xl font-black text-blue-600 mt-1">{{ $usuarios->count() }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Estado de Caja</span>
            <div class="text-xs font-bold text-emerald-700 mt-2 flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Operando Normalmente</span>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('ventas.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por # ticket, cliente o notas..." class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <select name="id_usuario" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Todos los Cajeros</option>
                    @foreach($usuarios as $u)
                        <option value="{{ $u->id_usuario }}" {{ request('id_usuario') == $u->id_usuario ? 'selected' : '' }}>
                            {{ $u->nombre_completo }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="estado" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Todos los Estados</option>
                    <option value="completada" {{ request('estado') === 'completada' ? 'selected' : '' }}>Completadas</option>
                    <option value="anulada" {{ request('estado') === 'anulada' ? 'selected' : '' }}>Anuladas</option>
                </select>
            </div>

            <div>
                <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500" title="Fecha Desde">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    Filtrar
                </button>
                @if(request()->hasAny(['search', 'id_usuario', 'estado', 'fecha_desde', 'fecha_hasta']))
                    <a href="{{ route('ventas.index') }}" class="p-2.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors" title="Limpiar filtros">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Sales History Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                        <th class="py-3.5 px-4"># Ticket</th>
                        <th class="py-3.5 px-4">Fecha y Hora</th>
                        <th class="py-3.5 px-4">Cajero / Vendedor</th>
                        <th class="py-3.5 px-4">Cliente / Notas</th>
                        <th class="py-3.5 px-4 text-center">Items</th>
                        <th class="py-3.5 px-4 text-right">Total</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($ventas as $v)
                    @php
                        $detallesFormatted = $v->detalles->map(function($d) {
                            return [
                                'id_producto' => $d->id_producto,
                                'nombre' => $d->producto->nombre_producto ?? 'Producto #'.$d->id_producto,
                                'codigo' => $d->producto->codigo_producto ?? 'N/A',
                                'cantidad' => $d->cantidad,
                                'precio_unitario' => (float)$d->precio_unitario,
                                'subtotal' => (float)$d->subtotal,
                            ];
                        });
                        $vJson = json_encode([
                            'id_venta' => $v->id_venta,
                            'fecha' => $v->fecha_venta ? $v->fecha_venta->format('d/m/Y H:i:s') : 'N/A',
                            'usuario' => $v->usuario->nombre_completo ?? 'N/A',
                            'total' => (float)$v->total,
                            'estado' => $v->estado,
                            'metodo_pago' => $v->metodo_pago ?: 'efectivo',
                            'referencia_pago' => $v->referencia_pago ?: '',
                            'observaciones' => $v->observaciones,
                            'detalles' => $detallesFormatted,
                            'comprobante_url' => route('ventas.comprobante', $v->id_venta),
                        ]);
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4">
                            <span class="font-black text-slate-900 font-mono text-xs">#{{ str_pad($v->id_venta, 6, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-500">
                            {{ $v->fecha_venta ? $v->fecha_venta->format('d/m/Y H:i') : 'N/A' }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-slate-800">{{ $v->usuario->nombre_completo ?? 'General' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 max-w-xs truncate">
                            {{ $v->observaciones ?: 'Consumidor Final' }}
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">
                                {{ $v->detalles->count() }} prod.
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <span class="font-black text-slate-900 text-sm block">$ {{ number_format($v->total, 0, ',', '.') }}</span>
                            <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase mt-0.5
                                {{ $v->metodo_pago === 'tarjeta' ? 'text-indigo-600' : ($v->metodo_pago === 'nequi' ? 'text-purple-600' : ($v->metodo_pago === 'pse' ? 'text-sky-600' : 'text-emerald-700')) }}">
                                <i class="fa-solid {{ $v->metodo_pago === 'tarjeta' ? 'fa-credit-card' : ($v->metodo_pago === 'nequi' ? 'fa-mobile-screen-button' : ($v->metodo_pago === 'pse' ? 'fa-building-columns' : 'fa-money-bill-wave')) }} text-[9px]"></i>
                                {{ $v->metodo_pago ?: 'efectivo' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($v->isCompletada())
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Completada
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                    Anulada
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="flex items-center justify-end gap-1.5">
                                <!-- Ver Detalle Modal -->
                                <button type="button" onclick="openVentaDetailModal({{ $vJson }})" class="p-1.5 rounded-lg text-slate-600 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Ver Detalle">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </button>

                                <!-- Descargar Comprobante PDF -->
                                <button type="button" onclick="downloadDirectTicketPdf({{ $v->id_venta }})" class="p-1.5 rounded-lg text-slate-600 hover:text-orange-600 hover:bg-orange-50 transition-colors" title="Descargar Ticket (PDF)">
                                    <i class="fa-solid fa-file-pdf text-xs"></i>
                                </button>

                                <!-- Anular Venta (Admin) -->
                                @if($v->isCompletada())
                                <form action="{{ route('ventas.anular', $v->id_venta) }}" method="POST" class="inline-block" onsubmit="return showConfirmDelete(event, this, 'Venta #{{ $v->id_venta }} por $ {{ number_format($v->total, 0, ',', '.') }}', { title: '¿Anular Factura / Venta?', subtitle: 'Caja & Facturación', prompt: 'Estás a punto de anular:', warning: 'El stock de todos los artículos incluidos será reintegrado de inmediato al inventario.', btnText: 'Sí, Anular Venta' })">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Anular Venta">
                                        <i class="fa-solid fa-ban text-xs"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-slate-400">
                            <i class="fa-solid fa-receipt text-3xl mb-2 text-slate-300"></i>
                            <p class="text-xs font-semibold text-slate-600">No se encontraron ventas registradas con estos filtros.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($ventas->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $ventas->links() }}
        </div>
        @endif
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 1: TERMINAL POS (PUNTO DE VENTA INTEGRADO)               -->
    <!-- ============================================================== -->
    <div id="modalPos" class="fixed inset-0 z-50 flex items-center justify-center p-2 sm:p-4 bg-slate-950/75 backdrop-blur-md hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-6xl w-full p-4 sm:p-6 my-4 relative max-h-[95vh] flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-600 text-white flex items-center justify-center text-base shadow-md shadow-orange-600/30">
                        <i class="fa-solid fa-cash-register"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Terminal POS - Nueva Venta</h3>
                        <p class="text-xs text-slate-400">Atendido por: {{ Auth::user()->nombre_completo }}</p>
                    </div>
                </div>
                <button type="button" onclick="closePosModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mt-4 overflow-y-auto flex-1 p-1">
                <!-- Left: Catalog & Search (7 Cols) -->
                <div class="lg:col-span-7 space-y-3">
                    <div class="relative">
                        <i class="fa-solid fa-barcode absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
                        <input type="text" id="adminPosSearch" oninput="filterAdminPosProducts()" placeholder="Buscar producto por SKU, nombre o marca..." class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 font-medium">
                    </div>

                    <div id="adminPosProductsGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-[460px] overflow-y-auto custom-scrollbar p-1">
                        @foreach($productosEnStock as $prod)
                        <div class="admin-pos-card border border-slate-200 rounded-xl p-3 hover:border-orange-500 hover:shadow-md transition-all cursor-pointer bg-slate-50/60 hover:bg-white flex flex-col justify-between"
                             data-nombre="{{ strtolower($prod->nombre_producto) }}"
                             data-codigo="{{ strtolower($prod->codigo_producto) }}"
                             data-marca="{{ strtolower($prod->marca ?? '') }}"
                             onclick="posAddToCartById({{ $prod->id_producto }})">
                            <div class="flex items-start gap-2.5">
                                <div class="w-11 h-11 rounded-lg bg-white border border-slate-200 flex-shrink-0 flex items-center justify-center overflow-hidden">
                                    @if($prod->imagen_url)
                                        <img src="{{ $prod->imagen_url }}" alt="{{ $prod->nombre_producto }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-paint-roller text-xs text-slate-400"></i>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $prod->nombre_producto }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono">{{ $prod->codigo_producto }}</p>
                                </div>
                            </div>
                            <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900">$ {{ number_format($prod->precio_venta, 0, ',', '.') }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    Stock: {{ $prod->stock_actual }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right: Cart & Form (5 Cols) -->
                <div class="lg:col-span-5 bg-slate-50/80 rounded-2xl border border-slate-200 p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-2 border-b border-slate-200 mb-3">
                            <span class="text-xs font-bold text-slate-900">Carrito de Venta</span>
                            <button type="button" onclick="posClearCart()" class="text-[11px] text-rose-600 hover:underline">Vaciar</button>
                        </div>

                        <!-- Cart Items List -->
                        <div id="adminPosCartItems" class="space-y-2 max-h-[220px] overflow-y-auto custom-scrollbar mb-3">
                            <p id="adminPosCartEmpty" class="text-center py-8 text-xs text-slate-400">El carrito está vacío. Haz clic en productos para agregarlos.</p>
                        </div>
                    </div>

                    <!-- Cart Summary & Submit Form -->
                    <form action="{{ route('ventas.store') }}" method="POST" id="formAdminPos" onsubmit="return validatePosCheckout(event)">
                        @csrf
                        <div id="hiddenCartInputs"></div>

                        <div class="space-y-2.5 pt-3 border-t border-slate-200">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-0.5">Cliente / Observaciones</label>
                                <input type="text" name="observaciones" placeholder="Nombre de cliente o notas de factura..." class="w-full px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs">
                            </div>

                            <!-- Selector de Método de Pago -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Método de Pago</label>
                                <input type="hidden" name="metodo_pago" id="adminPosMetodoPago" value="efectivo">
                                <input type="hidden" name="referencia_pago" id="adminPosReferenciaPago" value="">

                                <div class="grid grid-cols-4 gap-1 p-1 bg-slate-200/60 rounded-xl">
                                    <button type="button" onclick="setAdminPaymentMethod('efectivo')" id="adminPayBtn_efectivo" class="admin-pay-tab py-1.5 px-1 rounded-lg text-[10px] font-bold transition-all bg-white text-slate-900 shadow-sm flex flex-col items-center gap-0.5">
                                        <i class="fa-solid fa-money-bill-wave text-emerald-600"></i>
                                        <span>Efectivo</span>
                                    </button>
                                    <button type="button" onclick="setAdminPaymentMethod('tarjeta')" id="adminPayBtn_tarjeta" class="admin-pay-tab py-1.5 px-1 rounded-lg text-[10px] font-bold transition-all text-slate-600 hover:text-slate-900 flex flex-col items-center gap-0.5">
                                        <i class="fa-solid fa-credit-card text-indigo-600"></i>
                                        <span>Tarjeta</span>
                                    </button>
                                    <button type="button" onclick="setAdminPaymentMethod('nequi')" id="adminPayBtn_nequi" class="admin-pay-tab py-1.5 px-1 rounded-lg text-[10px] font-bold transition-all text-slate-600 hover:text-slate-900 flex flex-col items-center gap-0.5">
                                        <i class="fa-solid fa-mobile-screen-button text-purple-600"></i>
                                        <span>Nequi/QR</span>
                                    </button>
                                    <button type="button" onclick="setAdminPaymentMethod('pse')" id="adminPayBtn_pse" class="admin-pay-tab py-1.5 px-1 rounded-lg text-[10px] font-bold transition-all text-slate-600 hover:text-slate-900 flex flex-col items-center gap-0.5">
                                        <i class="fa-solid fa-building-columns text-sky-600"></i>
                                        <span>PSE</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Panel Efectivo: Devuelta / Cambio -->
                            <div id="adminPanelCash" class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-500 font-medium">¿Con cuánto paga?</span>
                                    <input type="number" id="adminCashReceived" oninput="calcAdminCashChange()" placeholder="Ej: 50000" class="w-28 px-2 py-1 text-right text-xs font-bold bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:outline-none focus:ring-1 focus:ring-orange-500">
                                </div>
                                <div class="flex items-center justify-between text-[11px] pt-1 border-t border-slate-100">
                                    <span class="text-slate-500 font-medium">Cambio / Devuelta:</span>
                                    <span id="adminCashChangeText" class="font-bold text-slate-500">$ 0</span>
                                </div>
                            </div>

                            <!-- Panel Pasarela info -->
                            <div id="adminPanelGatewayInfo" class="hidden p-2.5 rounded-xl bg-indigo-50/70 border border-indigo-100 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <i id="adminGatewayIndicatorIcon" class="fa-solid fa-credit-card text-indigo-600 text-sm"></i>
                                    <div>
                                        <p id="adminGatewayIndicatorTitle" class="text-[11px] font-bold text-indigo-950">Pasarela Wompi (Tarjeta)</p>
                                        <p class="text-[9px] text-indigo-600" id="adminGatewayIndicatorSub">Se abrirá el procesador seguro de pruebas</p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[9px] font-black bg-indigo-200/80 text-indigo-900">SANDBOX</span>
                            </div>

                            <div class="p-3 rounded-xl bg-white border border-slate-200 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-500">TOTAL A COBRAR:</span>
                                <span id="adminPosTotalText" class="text-xl font-black text-slate-900">$ 0</span>
                            </div>

                            <button type="submit" id="adminPosBtnSubmit" disabled class="w-full py-3 rounded-xl text-xs font-bold text-white bg-orange-600 hover:bg-orange-500 disabled:opacity-50 disabled:cursor-not-allowed shadow-md shadow-orange-600/30 transition-all flex items-center justify-center gap-2">
                                <i class="fa-solid fa-check-circle mr-1"></i>
                                <span id="adminPosBtnSubmitText">FINALIZAR & EMITIR COMPROBANTE</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 2: VER DETALLE DE VENTA                                  -->
    <!-- ============================================================== -->
    <div id="modalVentaDetail" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-xl w-full p-6 my-8 relative">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <h3 id="vd_title" class="text-base font-extrabold text-slate-900">Venta #0000</h3>
                        <p id="vd_date" class="text-xs text-slate-400">Fecha: ---</p>
                    </div>
                </div>
                <button type="button" onclick="closeVentaDetailModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="mt-4 space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Cajero</span>
                        <p id="vd_cajero" class="text-xs font-bold text-slate-800 truncate">---</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Método de Pago</span>
                        <p id="vd_metodo" class="text-xs font-bold text-slate-800 uppercase">EFECTIVO</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Estado</span>
                        <p id="vd_estado" class="text-xs font-bold text-emerald-600">COMPLETADA</p>
                    </div>
                </div>
                <div id="vd_referencia_box" class="hidden p-2.5 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-between text-xs">
                    <span class="text-[10px] font-bold text-indigo-900 flex items-center gap-1.5"><i class="fa-solid fa-receipt text-indigo-500"></i> Código de Aprobación:</span>
                    <span id="vd_referencia" class="font-mono font-bold text-indigo-700">---</span>
                </div>

                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[10px] uppercase">
                            <tr>
                                <th class="p-2.5">Producto</th>
                                <th class="p-2.5 text-center">Cant.</th>
                                <th class="p-2.5 text-right">Unitario</th>
                                <th class="p-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="vd_items_body" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>

                <div class="p-3 rounded-xl bg-slate-900 text-white flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Liquidado:</span>
                    <span id="vd_total" class="text-lg font-black text-white">$ 0</span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between mt-4">
                <button type="button" onclick="downloadAdminModalTicketPdf()" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all flex items-center gap-1.5">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Descargar Ticket (PDF)</span>
                </button>
                <button type="button" onclick="closeVentaDetailModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <!-- PDF Export Library -->
    <script src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>

    <!-- POS JavaScript Logic -->
    <script>
        let posCart = [];
        let currentAdminViewingTicketId = null;
        const adminStockProducts = @json($productosEnStock);
        const ventasData = @json($ventasData);

        function openPosModal() {
            document.getElementById('modalPos').classList.remove('hidden');
        }
        function closePosModal() {
            document.getElementById('modalPos').classList.add('hidden');
        }

        function filterAdminPosProducts() {
            const input = document.getElementById('adminPosSearch');
            if (!input) return;
            const query = input.value.toLowerCase().trim();
            const cards = document.querySelectorAll('.admin-pos-card');
            cards.forEach(card => {
                const nombre = card.getAttribute('data-nombre') || '';
                const codigo = card.getAttribute('data-codigo') || '';
                const marca = card.getAttribute('data-marca') || '';
                card.style.display = (nombre.includes(query) || codigo.includes(query) || marca.includes(query)) ? '' : 'none';
            });
        }

        function posAddToCartById(id) {
            const p = adminStockProducts.find(item => item.id_producto == id);
            if (!p) return;
            posAddToCart(p);
        }

        function posAddToCart(p) {
            const existing = posCart.find(i => i.id_producto === p.id_producto);
            if (existing) {
                if (existing.cantidad < p.stock_actual) {
                    existing.cantidad++;
                } else {
                    showStockModal(p.nombre_producto, p.stock_actual);
                    return;
                }
            } else {
                posCart.push({
                    id_producto: p.id_producto,
                    nombre: p.nombre_producto,
                    codigo: p.codigo_producto,
                    precio: Number(p.precio_venta),
                    stock: p.stock_actual,
                    cantidad: 1
                });
            }
            renderPosCart();
        }

        function posChangeQty(index, delta) {
            const item = posCart[index];
            const newQty = item.cantidad + delta;
            if (newQty <= 0) {
                posCart.splice(index, 1);
            } else if (newQty > item.stock) {
                showStockModal(item.nombre, item.stock);
            } else {
                item.cantidad = newQty;
            }
            renderPosCart();
        }

        function showStockModal(nombre, stockDisponible) {
            document.getElementById('stockModalProductName').textContent = nombre;
            document.getElementById('stockModalQty').textContent = stockDisponible;
            document.getElementById('stockLimitModal').classList.remove('hidden');
        }
        function closeStockModal() {
            document.getElementById('stockLimitModal').classList.add('hidden');
        }

        function posRemoveItem(index) {
            posCart.splice(index, 1);
            renderPosCart();
        }

        function posClearCart() {
            posCart = [];
            renderPosCart();
        }

        function renderPosCart() {
            const container = document.getElementById('adminPosCartItems');
            const hiddenInputs = document.getElementById('hiddenCartInputs');
            const totalText = document.getElementById('adminPosTotalText');
            const submitBtn = document.getElementById('adminPosBtnSubmit');

            hiddenInputs.innerHTML = '';

            if (posCart.length === 0) {
                container.innerHTML = '<p class="text-center py-8 text-xs text-slate-400">El carrito está vacío.</p>';
                totalText.textContent = '$ 0';
                submitBtn.disabled = true;
                return;
            }

            let total = 0;
            let html = '';

            posCart.forEach((item, idx) => {
                const subtotal = item.cantidad * item.precio;
                total += subtotal;

                hiddenInputs.innerHTML += `
                    <input type="hidden" name="productos[${idx}][id_producto]" value="${item.id_producto}">
                    <input type="hidden" name="productos[${idx}][cantidad]" value="${item.cantidad}">
                    <input type="hidden" name="productos[${idx}][precio]" value="${item.precio}">
                `;

                html += `
                    <div class="flex items-center justify-between p-2 rounded-xl bg-white border border-slate-200">
                        <div class="min-w-0 flex-1 mr-2">
                            <p class="text-xs font-bold text-slate-900 truncate">${item.nombre}</p>
                            <p class="text-[10px] text-slate-400 font-mono">$ ${item.precio.toLocaleString('es-CO')} c/u</p>
                        </div>
                        <div class="flex items-center gap-1.5 mr-3">
                            <button type="button" onclick="posChangeQty(${idx}, -1)" class="w-6 h-6 rounded bg-slate-100 hover:bg-slate-200 text-xs font-bold flex items-center justify-center">-</button>
                            <span class="text-xs font-black w-6 text-center">${item.cantidad}</span>
                            <button type="button" onclick="posChangeQty(${idx}, 1)" class="w-6 h-6 rounded bg-slate-100 hover:bg-slate-200 text-xs font-bold flex items-center justify-center">+</button>
                        </div>
                        <div class="text-right flex items-center gap-2">
                            <span class="text-xs font-black text-slate-900">$ ${subtotal.toLocaleString('es-CO')}</span>
                            <button type="button" onclick="posRemoveItem(${idx})" class="text-slate-400 hover:text-rose-600 text-xs p-1">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            totalText.textContent = '$ ' + total.toLocaleString('es-CO');
            submitBtn.disabled = false;
            calcAdminCashChange();
        }

        let adminCurrentPaymentMethod = 'efectivo';

        function setAdminPaymentMethod(method) {
            adminCurrentPaymentMethod = method;
            document.getElementById('adminPosMetodoPago').value = method;
            document.getElementById('adminPosReferenciaPago').value = '';

            document.querySelectorAll('.admin-pay-tab').forEach(btn => {
                btn.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btn.classList.add('text-slate-600');
            });
            const activeBtn = document.getElementById('adminPayBtn_' + method);
            if (activeBtn) {
                activeBtn.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                activeBtn.classList.remove('text-slate-600');
            }

            const panelCash = document.getElementById('adminPanelCash');
            const panelGateway = document.getElementById('adminPanelGatewayInfo');
            const submitText = document.getElementById('adminPosBtnSubmitText');

            if (method === 'efectivo') {
                panelCash.classList.remove('hidden');
                panelGateway.classList.add('hidden');
                submitText.textContent = 'FINALIZAR & EMITIR COMPROBANTE';
                calcAdminCashChange();
            } else {
                panelCash.classList.add('hidden');
                panelGateway.classList.remove('hidden');

                const title = document.getElementById('adminGatewayIndicatorTitle');
                const icon = document.getElementById('adminGatewayIndicatorIcon');
                const sub = document.getElementById('adminGatewayIndicatorSub');

                if (method === 'tarjeta') {
                    title.textContent = 'Pasarela de Pago Wompi (Tarjeta)';
                    sub.textContent = 'Cobro con tarjeta de crédito/débito en entorno seguro';
                    icon.className = 'fa-solid fa-credit-card text-indigo-600 text-sm';
                    submitText.textContent = 'PAGAR CON PASARELA WOMPI';
                } else if (method === 'nequi') {
                    title.textContent = 'Pago Móvil Nequi / QR';
                    sub.textContent = 'Generará el código QR y validará la transferencia';
                    icon.className = 'fa-solid fa-mobile-screen-button text-purple-600 text-sm';
                    submitText.textContent = 'PAGAR CON NEQUI / QR';
                } else if (method === 'pse') {
                    title.textContent = 'Débito Bancario PSE';
                    sub.textContent = 'Conexión simulada con ACH Colombia';
                    icon.className = 'fa-solid fa-building-columns text-sky-600 text-sm';
                    submitText.textContent = 'PAGAR CON PSE';
                }
            }
        }

        function calcAdminCashChange() {
            const total = posCart.reduce((sum, item) => sum + (item.cantidad * item.precio), 0);
            const inputEl = document.getElementById('adminCashReceived');
            if (!inputEl) return;
            const received = parseFloat(inputEl.value) || 0;
            const changeEl = document.getElementById('adminCashChangeText');
            if (!changeEl) return;

            if (received <= 0) {
                changeEl.textContent = '$ 0';
                changeEl.className = 'font-bold text-slate-500';
            } else if (received >= total) {
                const change = received - total;
                changeEl.textContent = '$ ' + change.toLocaleString('es-CO');
                changeEl.className = 'font-black text-emerald-700';
            } else {
                const diff = total - received;
                changeEl.textContent = 'Faltan $ ' + diff.toLocaleString('es-CO');
                changeEl.className = 'font-bold text-rose-600';
            }
        }

        function validatePosCheckout(e) {
            if (posCart.length === 0) {
                showStockModal('carrito vacío', 0);
                e.preventDefault();
                return false;
            }

            const method = document.getElementById('adminPosMetodoPago').value;
            const refInput = document.getElementById('adminPosReferenciaPago');

            if (method !== 'efectivo' && (!refInput.value || refInput.value.trim() === '')) {
                e.preventDefault();
                const total = posCart.reduce((sum, item) => sum + (item.cantidad * item.precio), 0);
                openPaymentGatewayModal(method, total, function(approvedMethod, authRef) {
                    refInput.value = authRef;
                    document.getElementById('formAdminPos').submit();
                });
                return false;
            }

            return true;
        }

        function openVentaDetailModal(v) {
            currentAdminViewingTicketId = v.id_venta;
            document.getElementById('vd_title').textContent = 'Comprobante #' + String(v.id_venta).padStart(6, '0');
            document.getElementById('vd_date').textContent = 'Fecha de Emisión: ' + v.fecha;
            document.getElementById('vd_cajero').textContent = v.usuario;
            document.getElementById('vd_estado').textContent = (v.estado || 'completada').toUpperCase();
            document.getElementById('vd_metodo').textContent = (v.metodo_pago || 'efectivo').toUpperCase();

            const refBox = document.getElementById('vd_referencia_box');
            if (v.referencia_pago) {
                refBox.classList.remove('hidden');
                document.getElementById('vd_referencia').textContent = v.referencia_pago;
            } else {
                refBox.classList.add('hidden');
            }

            document.getElementById('vd_total').textContent = '$ ' + Number(v.total).toLocaleString('es-CO');

            const tbody = document.getElementById('vd_items_body');
            tbody.innerHTML = '';
            v.detalles.forEach(d => {
                tbody.innerHTML += `
                    <tr>
                        <td class="p-2.5">
                            <p class="font-bold text-slate-900">${d.nombre}</p>
                            <p class="text-[10px] text-slate-400 font-mono">${d.codigo}</p>
                        </td>
                        <td class="p-2.5 text-center font-bold">${d.cantidad}</td>
                        <td class="p-2.5 text-right text-slate-500">$ ${Number(d.precio_unitario).toLocaleString('es-CO')}</td>
                        <td class="p-2.5 text-right font-black text-slate-900">$ ${Number(d.subtotal).toLocaleString('es-CO')}</td>
                    </tr>
                `;
            });

            document.getElementById('modalVentaDetail').classList.remove('hidden');
        }

        function closeVentaDetailModal() {
            document.getElementById('modalVentaDetail').classList.add('hidden');
        }

        function downloadAdminModalTicketPdf() {
            if (currentAdminViewingTicketId) {
                downloadDirectTicketPdf(currentAdminViewingTicketId);
            }
        }

        function downloadDirectTicketPdf(idVenta) {
            const v = ventasData[idVenta];
            if (!v) return;

            document.getElementById('t_p_ticket').textContent = '#' + String(v.id_venta).padStart(6, '0');
            document.getElementById('t_p_fecha').textContent = v.fecha;
            document.getElementById('t_p_cajero').textContent = v.cajero;
            document.getElementById('t_p_estado').textContent = (v.estado || 'completada').toUpperCase();
            document.getElementById('t_p_cliente').textContent = v.observaciones || 'Consumidor Final';
            document.getElementById('t_p_metodo').textContent = (v.metodo_pago || 'efectivo').toUpperCase();
            const refRow = document.getElementById('t_p_ref_row');
            if (v.referencia_pago) {
                refRow.style.display = 'flex';
                document.getElementById('t_p_ref').textContent = v.referencia_pago;
            } else {
                refRow.style.display = 'none';
            }
            document.getElementById('t_p_total').textContent = '$ ' + Number(v.total).toLocaleString('es-CO');

            const tbody = document.getElementById('t_p_items_body');
            tbody.innerHTML = '';
            (v.detalles || []).forEach(d => {
                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px dashed #ccc';
                tr.innerHTML = '<td style="padding: 3px 0; vertical-align: top; word-break: break-word; line-height: 1.2;">' +
                                   '<span style="font-weight: bold;">' + d.nombre + '</span><br>' +
                                   '<span style="font-size: 8px; color: #555;">' + d.codigo + '</span>' +
                               '</td>' +
                               '<td style="text-align: center; padding: 3px 0; vertical-align: top; font-weight: bold;">' + d.cantidad + '</td>' +
                               '<td style="text-align: right; padding: 3px 0; vertical-align: top; font-weight: bold; white-space: nowrap;">$ ' + Number(d.subtotal).toLocaleString('es-CO') + '</td>';
                tbody.appendChild(tr);
            });

            const ticketEl = document.getElementById('ticketPrintTemplate');
            const fileName = 'Ticket_Venta_' + String(v.id_venta).padStart(6, '0') + '.pdf';
            const itemLen = (v.detalles || []).length;
            const calcHeight = Math.max(140, 115 + (itemLen * 13));

            const opt = {
                margin:       [2, 2, 2, 2],
                filename:     fileName,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2, useCORS: true, logging: false, scrollX: 0, scrollY: 0 },
                jsPDF:        { unit: 'mm', format: [80, calcHeight], orientation: 'portrait' }
            };

            if (typeof html2pdf !== 'undefined') {
                html2pdf().set(opt).from(ticketEl).save().then(() => {
                    if (window.showToast) {
                        window.showToast('¡Ticket #' + String(v.id_venta).padStart(6, '0') + ' descargado con éxito!', 'success');
                    }
                }).catch(err => {
                    console.error('Error al generar PDF:', err);
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('action') === 'create' || urlParams.get('action') === 'pos') {
                openPosModal();
            }
            if (urlParams.get('action') === 'show' && urlParams.get('id')) {
                const saleId = parseInt(urlParams.get('id'));
                if (ventasData && ventasData[saleId]) {
                    showVentaDetailModal(saleId);
                }
            }
        });
    </script>

    {{-- MODAL: Stock insuficiente --}}
    <div id="stockLimitModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-4" style="background:rgba(0,0,0,0.7); backdrop-filter:blur(6px);">
        <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full overflow-hidden" style="animation: bounceIn 0.35s ease-out;">
            <div class="p-6 text-center" style="background: linear-gradient(135deg, #92400e, #b45309);">
                <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-box-open text-3xl text-white"></i>
                </div>
                <h3 class="text-lg font-black text-white">Stock Insuficiente</h3>
            </div>
            <div class="p-6 text-center">
                <p class="text-sm text-slate-700 mb-1">No hay más unidades disponibles de</p>
                <p id="stockModalProductName" class="text-base font-black text-slate-900 mb-3">&mdash;</p>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-50 border border-amber-200">
                    <i class="fa-solid fa-warehouse text-amber-600"></i>
                    <span class="text-sm font-bold text-amber-800">Disponible: <span id="stockModalQty" class="text-lg">0</span> unidades</span>
                </div>
                <p class="text-xs text-slate-400 mt-3">Ajusta la cantidad o elimina el producto del carrito.</p>
            </div>
            <div class="pb-5 px-5">
                <button type="button" onclick="closeStockModal()" class="w-full py-3 rounded-xl text-sm font-bold text-white transition-colors" style="background:#1e293b;">
                    <i class="fa-solid fa-check mr-2"></i>Entendido
                </button>
            </div>
        </div>
    </div>
    <style>
    @keyframes bounceIn {
        0% { transform: scale(0.7); opacity:0; }
        60% { transform: scale(1.06); opacity:1; }
        100% { transform: scale(1); }
    }
    </style>
    <!-- Hidden Ticket Template for Direct PDF Download without Opening Window -->
    <div id="hiddenTicketPrintWrapper" style="position: absolute; left: 0; top: 0; z-index: -9999; opacity: 0; pointer-events: none;">
        <div id="ticketPrintTemplate" style="width: 76mm; max-width: 76mm; box-sizing: border-box; background: #ffffff; padding: 4mm 2.5mm; font-family: 'Courier New', Courier, monospace; font-size: 9.5px; color: #000000; line-height: 1.35; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 5px;">
                <h2 style="font-size: 13px; font-weight: bold; margin: 0; color: #000; letter-spacing: -0.5px;">FERREPINTURAS YOGURT</h2>
                <p style="font-size: 8px; margin: 1px 0; color: #333;">NIT: 900.123.456-7</p>
                <p style="font-size: 8px; margin: 1px 0; color: #333;">Calle 28 #10-03 &middot; Tel: 300 000 0000</p>
                <p style="font-size: 8px; margin: 1px 0; color: #333;">Ferretería &middot; Pinturas &middot; Colorimetría</p>
            </div>
            <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>
            <div style="display: flex; justify-content: space-between; font-size: 9px; margin-bottom: 2px;">
                <span style="color: #444;">FACTURA / TICKET:</span>
                <strong id="t_p_ticket">#000000</strong>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 9px; margin-bottom: 2px;">
                <span style="color: #444;">FECHA:</span>
                <span id="t_p_fecha" style="font-weight: bold;">---</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 9px; margin-bottom: 2px;">
                <span style="color: #444;">CAJERO:</span>
                <span id="t_p_cajero" style="font-weight: bold; max-width: 130px; text-align: right; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">---</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 9px; margin-bottom: 2px;">
                <span style="color: #444;">ESTADO:</span>
                <strong id="t_p_estado">COMPLETADA</strong>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 9px; margin-bottom: 2px;">
                <span style="color: #444;">CLIENTE:</span>
                <span id="t_p_cliente" style="font-weight: bold; max-width: 130px; text-align: right; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">Consumidor Final</span>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 8.5px; margin-bottom: 2px;">
                <span style="color: #444;">FORMA DE PAGO:</span>
                <strong id="t_p_metodo" style="text-transform: uppercase;">EFECTIVO</strong>
            </div>
            <div id="t_p_ref_row" style="display: flex; justify-content: space-between; font-size: 8px; margin-bottom: 2px;">
                <span style="color: #444;">REF / AUT:</span>
                <span id="t_p_ref" style="font-family: monospace;">---</span>
            </div>
            <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>
            <table style="width: 100%; border-collapse: collapse; font-size: 8.5px; margin: 4px 0; table-layout: fixed;">
                <colgroup>
                    <col style="width: 48%;">
                    <col style="width: 16%;">
                    <col style="width: 36%;">
                </colgroup>
                <thead>
                    <tr style="border-bottom: 1px solid #000;">
                        <th style="text-align: left; padding: 2px 0;">DESCRIPCIÓN</th>
                        <th style="text-align: center; padding: 2px 0;">CANT</th>
                        <th style="text-align: right; padding: 2px 0;">TOTAL</th>
                    </tr>
                </thead>
                <tbody id="t_p_items_body"></tbody>
            </table>
            <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>
            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 10.5px; font-weight: bold; margin-top: 2px; padding: 2px 0;">
                <span>TOTAL PAGADO:</span>
                <span id="t_p_total" style="font-size: 12px; font-weight: 900; white-space: nowrap;">$ 0</span>
            </div>
            <div style="border-top: 1px dashed #000; margin: 4px 0;"></div>
            <div style="text-align: center; margin-top: 6px; font-size: 7.5px; line-height: 1.35; color: #444;">
                <p style="font-weight: bold; margin: 1px 0;">¡GRACIAS POR SU COMPRA!</p>
                <p style="margin: 1px 0;">Conserve este tiquete para cualquier reclamo o garantía.</p>
                <p style="margin: 1px 0; color: #666;">Venta emitida por FerrePinturas Yogurt POS</p>
            </div>
        </div>
    </div>

    @include('components.payment-gateway-modal')
</x-app-layout>
