<x-app-layout>
    <x-slot name="title">Punto de Venta (POS) - Mostrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-blue-600 font-semibold mb-1">
                <i class="fa-solid fa-cash-register"></i>
                <span>Terminal de Mostrador &middot; Atención al Cliente</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl bg-orange-600 text-white flex items-center justify-center text-sm shadow-md shadow-orange-600/30">
                    <i class="fa-solid fa-receipt"></i>
                </div>
                <span>Punto de Venta (POS)</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Cajero: <strong class="text-slate-800">{{ Auth::user()->nombre_completo }}</strong> &middot; {{ now()->format('d/m/Y') }}</p>
        </div>

        <!-- Tab Switcher -->
        <div class="flex items-center gap-2 bg-slate-200/80 p-1.5 rounded-2xl">
            <button type="button" id="tabBtnPos" onclick="switchTab('pos')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all bg-white text-slate-900 shadow-sm">
                <i class="fa-solid fa-cart-shopping mr-1.5 text-orange-600"></i> Terminal POS
            </button>
            <button type="button" id="tabBtnHistory" onclick="switchTab('history')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-slate-900">
                <i class="fa-solid fa-clock-rotate-left mr-1.5 text-blue-600"></i> Mis Ventas del Día
            </button>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 1: TERMINAL POS (VENTA ACTIVA)                             -->
    <!-- ============================================================== -->
    <div id="tabPosContent">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left: Catalog & Search (7 Cols) -->
            <div class="lg:col-span-7 space-y-4">
                <!-- Search & Barcode -->
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                    <div class="relative">
                        <i class="fa-solid fa-barcode absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-base"></i>
                        <input type="text" id="wPosSearch" oninput="filterWorkerPos()" placeholder="Escanear código de barras o escribir nombre del producto..." class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 font-medium">
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-slate-400 mt-2 px-1">
                        <span>Haz clic en un producto para agregarlo al ticket</span>
                        <span class="font-semibold text-slate-600">{{ $productosEnStock->count() }} artículos disponibles</span>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                    <div id="wPosGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[580px] overflow-y-auto custom-scrollbar p-1">
                        @forelse($productosEnStock as $prod)
                        <div class="w-pos-card border border-slate-200 rounded-xl p-3 hover:border-orange-500 hover:shadow-md transition-all cursor-pointer bg-slate-50/60 hover:bg-white flex flex-col justify-between group"
                             data-nombre="{{ strtolower($prod->nombre_producto) }}"
                             data-codigo="{{ strtolower($prod->codigo_producto) }}"
                             data-marca="{{ strtolower($prod->marca ?? '') }}"
                             onclick="wAddToCartById({{ $prod->id_producto }})">
                            <div class="flex items-start gap-3">
                                <div class="w-12 h-12 rounded-lg bg-white border border-slate-200 overflow-hidden flex-shrink-0 flex items-center justify-center">
                                    @if($prod->imagen_url)
                                        <img src="{{ $prod->imagen_url }}" alt="{{ $prod->nombre_producto }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fa-solid fa-paint-roller text-slate-400 text-sm"></i>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h4 class="text-xs font-bold text-slate-900 truncate group-hover:text-orange-600 transition-colors">
                                        {{ $prod->nombre_producto }}
                                    </h4>
                                    <p class="text-[10px] text-slate-400 font-mono mt-0.5">
                                        Cód: <span class="text-slate-600 font-semibold">{{ $prod->codigo_producto }}</span>
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-xs font-black text-slate-900">$ {{ number_format($prod->precio_venta, 0, ',', '.') }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    Disp: {{ $prod->stock_actual }}
                                </span>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-2 py-12 text-center text-slate-400">
                            <i class="fa-solid fa-box-open text-3xl mb-2 text-slate-300"></i>
                            <p class="text-xs font-medium">No hay productos con existencias para facturar.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right: Current Sale Ticket (5 Cols) -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 shadow-xl p-5 sticky top-20">
                <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-900">Ticket de Venta Actual</h3>
                    </div>
                    <button type="button" onclick="wClearCart()" class="text-[11px] font-semibold text-rose-600 hover:text-rose-800">
                        <i class="fa-solid fa-trash-can mr-1"></i> Vaciar
                    </button>
                </div>

                <!-- Cart Items Container -->
                <div id="wCartItems" class="space-y-2.5 max-h-[300px] overflow-y-auto custom-scrollbar mb-4">
                    <div class="text-center py-10 text-slate-400">
                        <i class="fa-solid fa-cart-arrow-down text-3xl mb-2 text-slate-300"></i>
                        <p class="text-xs">El ticket está vacío.</p>
                        <p class="text-[10px] text-slate-400 mt-1">Selecciona artículos del catálogo a la izquierda.</p>
                    </div>
                </div>

                <!-- Form & Totals -->
                <form action="{{ route('ventas.store') }}" method="POST" id="formWorkerPos" onsubmit="return validateWorkerCheckout(event)">
                    @csrf
                    <div id="wHiddenInputs"></div>

                    <div class="space-y-3 pt-3 border-t border-slate-100">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nombre del Cliente / Notas (Opcional)</label>
                            <input type="text" name="observaciones" placeholder="Ej: Juan Pérez / Tel: 310..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500">
                        </div>

                        <!-- Selector de Método de Pago -->
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Método de Pago</label>
                            <input type="hidden" name="metodo_pago" id="wPosMetodoPago" value="efectivo">
                            <input type="hidden" name="referencia_pago" id="wPosReferenciaPago" value="">

                            <div class="grid grid-cols-4 gap-1 p-1 bg-slate-200/60 rounded-xl">
                                <button type="button" onclick="setWorkerPaymentMethod('efectivo')" id="wPayBtn_efectivo" class="w-pay-tab py-1.5 px-1 rounded-lg text-[10px] font-bold transition-all bg-white text-slate-900 shadow-sm flex flex-col items-center gap-0.5">
                                    <i class="fa-solid fa-money-bill-wave text-emerald-600"></i>
                                    <span>Efectivo</span>
                                </button>
                                <button type="button" onclick="setWorkerPaymentMethod('tarjeta')" id="wPayBtn_tarjeta" class="w-pay-tab py-1.5 px-1 rounded-lg text-[10px] font-bold transition-all text-slate-600 hover:text-slate-900 flex flex-col items-center gap-0.5">
                                    <i class="fa-solid fa-credit-card text-indigo-600"></i>
                                    <span>Tarjeta</span>
                                </button>
                                <button type="button" onclick="setWorkerPaymentMethod('nequi')" id="wPayBtn_nequi" class="w-pay-tab py-1.5 px-1 rounded-lg text-[10px] font-bold transition-all text-slate-600 hover:text-slate-900 flex flex-col items-center gap-0.5">
                                    <i class="fa-solid fa-mobile-screen-button text-purple-600"></i>
                                    <span>Nequi/QR</span>
                                </button>
                                <button type="button" onclick="setWorkerPaymentMethod('pse')" id="wPayBtn_pse" class="w-pay-tab py-1.5 px-1 rounded-lg text-[10px] font-bold transition-all text-slate-600 hover:text-slate-900 flex flex-col items-center gap-0.5">
                                    <i class="fa-solid fa-building-columns text-sky-600"></i>
                                    <span>PSE</span>
                                </button>
                            </div>
                        </div>

                        <!-- Panel Efectivo: Devuelta / Cambio -->
                        <div id="wPanelCash" class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-500 font-medium">¿Con cuánto paga?</span>
                                <input type="number" id="wCashReceived" oninput="calcWorkerCashChange()" placeholder="Ej: 50000" class="w-28 px-2 py-1 text-right text-xs font-bold bg-slate-50 border border-slate-200 rounded-lg focus:bg-white focus:outline-none focus:ring-1 focus:ring-orange-500">
                            </div>
                            <div class="flex items-center justify-between text-[11px] pt-1 border-t border-slate-100">
                                <span class="text-slate-500 font-medium">Cambio / Devuelta:</span>
                                <span id="wCashChangeText" class="font-bold text-slate-500">$ 0</span>
                            </div>
                        </div>

                        <!-- Panel Pasarela info -->
                        <div id="wPanelGatewayInfo" class="hidden p-2.5 rounded-xl bg-indigo-50/70 border border-indigo-100 flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <i id="wGatewayIndicatorIcon" class="fa-solid fa-credit-card text-indigo-600 text-sm"></i>
                                <div>
                                    <p id="wGatewayIndicatorTitle" class="text-[11px] font-bold text-indigo-950">Pasarela Wompi (Tarjeta)</p>
                                    <p class="text-[9px] text-indigo-600" id="wGatewayIndicatorSub">Se abrirá el procesador seguro de pruebas</p>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[9px] font-black bg-indigo-200/80 text-indigo-900">SANDBOX</span>
                        </div>

                        <!-- Total Banner -->
                        <div class="p-4 rounded-2xl bg-slate-900 text-white flex items-center justify-between shadow-inner">
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">TOTAL FACTURADO</span>
                                <p class="text-xs text-orange-400">IVA incluido</p>
                            </div>
                            <span id="wCartTotalText" class="text-2xl font-black text-white tracking-tight">$ 0</span>
                        </div>

                        <button type="submit" id="wBtnSubmit" disabled class="w-full py-3.5 rounded-xl text-xs font-black uppercase tracking-wider text-slate-950 bg-gradient-to-r from-amber-400 to-orange-400 hover:from-amber-300 hover:to-orange-300 disabled:opacity-40 disabled:cursor-not-allowed shadow-lg shadow-orange-500/25 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-check mr-1.5"></i>
                            <span id="wBtnSubmitText">COMPLETAR VENTA & IMPRIMIR TICKET</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 2: MIS VENTAS DEL DÍA (HISTORIAL TRABAJADOR)               -->
    <!-- ============================================================== -->
    <div id="tabHistoryContent" class="hidden">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Mis Ventas Despachadas</h3>
                    <p class="text-xs text-slate-400">Transacciones generadas desde tu usuario</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-4"># Ticket</th>
                            <th class="py-3 px-4">Fecha y Hora</th>
                            <th class="py-3 px-4">Cliente / Notas</th>
                            <th class="py-3 px-4 text-center">Artículos</th>
                            <th class="py-3 px-4 text-right">Total</th>
                            <th class="py-3 px-4 text-center">Estado</th>
                            <th class="py-3 px-4 text-right">Comprobante</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($ventas as $v)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-slate-900">#{{ str_pad($v->id_venta, 6, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ $v->fecha_venta ? $v->fecha_venta->format('d/m/Y H:i') : 'N/A' }}</td>
                            <td class="py-3 px-4 text-slate-700">{{ $v->observaciones ?: 'Consumidor Final' }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 font-bold text-[11px]">{{ $v->detalles->count() }} prod.</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <span class="font-black text-slate-900 block">$ {{ number_format($v->total, 0, ',', '.') }}</span>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase mt-0.5
                                    {{ $v->metodo_pago === 'tarjeta' ? 'text-indigo-600' : ($v->metodo_pago === 'nequi' ? 'text-purple-600' : ($v->metodo_pago === 'pse' ? 'text-sky-600' : 'text-emerald-700')) }}">
                                    <i class="fa-solid {{ $v->metodo_pago === 'tarjeta' ? 'fa-credit-card' : ($v->metodo_pago === 'nequi' ? 'fa-mobile-screen-button' : ($v->metodo_pago === 'pse' ? 'fa-building-columns' : 'fa-money-bill-wave')) }} text-[9px]"></i>
                                    {{ $v->metodo_pago ?: 'efectivo' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                @if($v->isCompletada())
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Completada</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Anulada</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" onclick="openWorkerVentaDetailModal({{ $v->id_venta }})" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200 shadow-sm transition-all hover:scale-105 active:scale-95" title="Ver detalle de ticket">
                                        <i class="fa-solid fa-eye text-slate-500"></i>
                                        <span>Detalle</span>
                                    </button>
                                    <button type="button" onclick="downloadDirectTicketPdf({{ $v->id_venta }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-orange-50 text-orange-700 hover:bg-orange-100 border border-orange-200/80 shadow-sm transition-all hover:scale-105 active:scale-95" title="Descargar Ticket en PDF al instante">
                                        <i class="fa-solid fa-file-pdf text-orange-600"></i>
                                        <span>Ticket PDF</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">No hay ventas registradas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($ventas->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $ventas->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- PDF Export Library -->
    <script src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>

    <!-- POS Scripts -->
    <script>
        let wCart = [];
        let currentWorkerViewingTicketId = null;
        const workerStockProducts = @json($productosEnStock);
        const ventasData = @json($ventasData);

        function switchTab(tab) {
            const posContent = document.getElementById('tabPosContent');
            const historyContent = document.getElementById('tabHistoryContent');
            const btnPos = document.getElementById('tabBtnPos');
            const btnHistory = document.getElementById('tabBtnHistory');

            if (tab === 'pos') {
                posContent.classList.remove('hidden');
                historyContent.classList.add('hidden');
                btnPos.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnPos.classList.remove('text-slate-600');
                btnHistory.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btnHistory.classList.add('text-slate-600');
            } else {
                posContent.classList.add('hidden');
                historyContent.classList.remove('hidden');
                btnHistory.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnHistory.classList.remove('text-slate-600');
                btnPos.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btnPos.classList.add('text-slate-600');
            }
        }

        function filterWorkerPos() {
            const input = document.getElementById('wPosSearch');
            if (!input) return;
            const q = input.value.toLowerCase().trim();
            document.querySelectorAll('.w-pos-card').forEach(card => {
                const nombre = card.getAttribute('data-nombre') || '';
                const codigo = card.getAttribute('data-codigo') || '';
                const marca = card.getAttribute('data-marca') || '';
                card.style.display = (nombre.includes(q) || codigo.includes(q) || marca.includes(q)) ? '' : 'none';
            });
        }

        function wAddToCartById(id) {
            const p = workerStockProducts.find(item => item.id_producto == id);
            if (!p) return;
            wAddToCart(p);
        }

        function wAddToCart(p) {
            const existing = wCart.find(i => i.id_producto === p.id_producto);
            if (existing) {
                if (existing.cantidad < p.stock_actual) {
                    existing.cantidad++;
                } else {
                    showWorkerStockModal(p.nombre_producto, p.stock_actual);
                    return;
                }
            } else {
                wCart.push({
                    id_producto: p.id_producto,
                    nombre: p.nombre_producto,
                    codigo: p.codigo_producto,
                    precio: Number(p.precio_venta),
                    stock: p.stock_actual,
                    cantidad: 1
                });
            }
            renderWorkerCart();
        }

        function wChangeQty(idx, delta) {
            const item = wCart[idx];
            const newQty = item.cantidad + delta;
            if (newQty <= 0) {
                wCart.splice(idx, 1);
            } else if (newQty > item.stock) {
                showWorkerStockModal(item.nombre, item.stock);
            } else {
                item.cantidad = newQty;
            }
            renderWorkerCart();
        }

        function showWorkerStockModal(nombre, stockDisponible) {
            document.getElementById('workerStockModalProductName').textContent = nombre;
            document.getElementById('workerStockModalQty').textContent = stockDisponible;
            document.getElementById('workerStockLimitModal').classList.remove('hidden');
        }

        function closeWorkerStockModal() {
            document.getElementById('workerStockLimitModal').classList.add('hidden');
        }

        function wRemoveItem(idx) {
            wCart.splice(idx, 1);
            renderWorkerCart();
        }

        function wClearCart() {
            wCart = [];
            renderWorkerCart();
        }

        function renderWorkerCart() {
            const container = document.getElementById('wCartItems');
            const hiddenInputs = document.getElementById('wHiddenInputs');
            const totalText = document.getElementById('wCartTotalText');
            const submitBtn = document.getElementById('wBtnSubmit');

            hiddenInputs.innerHTML = '';

            if (wCart.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-10 text-slate-400">
                        <i class="fa-solid fa-cart-arrow-down text-3xl mb-2 text-slate-300"></i>
                        <p class="text-xs">El ticket está vacío.</p>
                        <p class="text-[10px] text-slate-400 mt-1">Selecciona artículos del catálogo a la izquierda.</p>
                    </div>
                `;
                totalText.textContent = '$ 0';
                submitBtn.disabled = true;
                return;
            }

            let total = 0;
            let html = '';

            wCart.forEach((item, idx) => {
                const subtotal = item.cantidad * item.precio;
                total += subtotal;

                hiddenInputs.innerHTML += `
                    <input type="hidden" name="productos[${idx}][id_producto]" value="${item.id_producto}">
                    <input type="hidden" name="productos[${idx}][cantidad]" value="${item.cantidad}">
                    <input type="hidden" name="productos[${idx}][precio]" value="${item.precio}">
                    <input type="hidden" name="productos[${idx}][precio_unitario]" value="${item.precio}">
                `;

                html += `
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="min-w-0 flex-1 mr-2">
                            <p class="text-xs font-bold text-slate-900 truncate">${item.nombre}</p>
                            <p class="text-[10px] text-slate-500 font-mono">$ ${item.precio.toLocaleString('es-CO')} c/u</p>
                        </div>
                        <div class="flex items-center gap-1.5 mr-2">
                            <button type="button" onclick="wChangeQty(${idx}, -1)" class="w-6 h-6 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-xs font-bold flex items-center justify-center">-</button>
                            <span class="text-xs font-black w-6 text-center">${item.cantidad}</span>
                            <button type="button" onclick="wChangeQty(${idx}, 1)" class="w-6 h-6 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-xs font-bold flex items-center justify-center">+</button>
                        </div>
                        <div class="text-right flex items-center gap-2">
                            <span class="text-xs font-black text-slate-900">$ ${subtotal.toLocaleString('es-CO')}</span>
                            <button type="button" onclick="wRemoveItem(${idx})" class="text-slate-400 hover:text-rose-600 text-xs p-1">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
            totalText.textContent = '$ ' + total.toLocaleString('es-CO');
            submitBtn.disabled = false;
            calcWorkerCashChange();
        }

        let wCurrentPaymentMethod = 'efectivo';

        function setWorkerPaymentMethod(method) {
            wCurrentPaymentMethod = method;
            document.getElementById('wPosMetodoPago').value = method;
            document.getElementById('wPosReferenciaPago').value = '';

            document.querySelectorAll('.w-pay-tab').forEach(btn => {
                btn.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btn.classList.add('text-slate-600');
            });
            const activeBtn = document.getElementById('wPayBtn_' + method);
            if (activeBtn) {
                activeBtn.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                activeBtn.classList.remove('text-slate-600');
            }

            const panelCash = document.getElementById('wPanelCash');
            const panelGateway = document.getElementById('wPanelGatewayInfo');
            const submitText = document.getElementById('wBtnSubmitText');

            if (method === 'efectivo') {
                panelCash.classList.remove('hidden');
                panelGateway.classList.add('hidden');
                submitText.textContent = 'COMPLETAR VENTA & IMPRIMIR TICKET';
                calcWorkerCashChange();
            } else {
                panelCash.classList.add('hidden');
                panelGateway.classList.remove('hidden');

                const title = document.getElementById('wGatewayIndicatorTitle');
                const icon = document.getElementById('wGatewayIndicatorIcon');
                const sub = document.getElementById('wGatewayIndicatorSub');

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

        function calcWorkerCashChange() {
            const total = wCart.reduce((sum, item) => sum + (item.cantidad * item.precio), 0);
            const inputEl = document.getElementById('wCashReceived');
            if (!inputEl) return;
            const received = parseFloat(inputEl.value) || 0;
            const changeEl = document.getElementById('wCashChangeText');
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

        function validateWorkerCheckout(e) {
            if (wCart.length === 0) {
                showWorkerStockModal('El carrito está vacío', 0);
                e.preventDefault();
                return false;
            }

            const method = document.getElementById('wPosMetodoPago').value;
            const refInput = document.getElementById('wPosReferenciaPago');

            if (method !== 'efectivo' && (!refInput.value || refInput.value.trim() === '')) {
                e.preventDefault();
                const total = wCart.reduce((sum, item) => sum + (item.cantidad * item.precio), 0);
                openPaymentGatewayModal(method, total, function(approvedMethod, authRef) {
                    refInput.value = authRef;
                    document.getElementById('formWorkerPos').submit();
                });
                return false;
            }

            return true;
        }

        function openWorkerVentaDetailModal(id) {
            currentWorkerViewingTicketId = id;
            const v = ventasData[id];
            if (!v) return;

            document.getElementById('w_vd_title').textContent = 'Ticket de Venta #' + String(v.id_venta).padStart(6, '0');
            document.getElementById('w_vd_date').textContent = 'Fecha: ' + v.fecha;
            document.getElementById('w_vd_cajero').textContent = v.cajero;
            document.getElementById('w_vd_cliente').textContent = v.observaciones;
            document.getElementById('w_vd_estado').textContent = (v.estado || 'completada').toUpperCase();
            document.getElementById('w_vd_metodo').textContent = (v.metodo_pago || 'efectivo').toUpperCase();

            const refBox = document.getElementById('w_vd_referencia_box');
            if (v.referencia_pago) {
                refBox.classList.remove('hidden');
                document.getElementById('w_vd_referencia').textContent = v.referencia_pago;
            } else {
                refBox.classList.add('hidden');
            }

            document.getElementById('w_vd_total').textContent = '$ ' + Number(v.total).toLocaleString('es-CO');

            const tbody = document.getElementById('w_vd_items_body');
            tbody.innerHTML = '';
            const countEl = document.getElementById('w_vd_item_count');

            if (!v.detalles || v.detalles.length === 0) {
                tbody.innerHTML = `<tr><td colspan="4" class="p-6 text-center text-slate-400">Sin artículos registrados en este ticket.</td></tr>`;
                if (countEl) countEl.textContent = '0 artículos';
            } else {
                if (countEl) countEl.textContent = `${v.detalles.length} artículo(s)`;
                v.detalles.forEach(d => {
                    tbody.innerHTML += `
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="p-2.5">
                                <p class="font-bold text-slate-900">${d.nombre}</p>
                                <p class="text-[10px] text-slate-400 font-mono">Cód: <span class="text-slate-600 font-semibold">${d.codigo}</span> &middot; ${d.unidad}</p>
                            </td>
                            <td class="p-2.5 text-center">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-slate-100 font-black text-slate-800 text-xs">${d.cantidad}</span>
                            </td>
                            <td class="p-2.5 text-right text-slate-600 font-mono text-xs">$ ${Number(d.precio_unitario).toLocaleString('es-CO')}</td>
                            <td class="p-2.5 text-right font-black text-slate-900 font-mono text-xs">$ ${Number(d.subtotal).toLocaleString('es-CO')}</td>
                        </tr>
                    `;
                });
            }

            document.getElementById('modalWorkerVentaDetail').classList.remove('hidden');
        }

        function closeWorkerVentaDetailModal() {
            document.getElementById('modalWorkerVentaDetail').classList.add('hidden');
        }

        function downloadWorkerModalTicketPdf() {
            if (currentWorkerViewingTicketId) {
                downloadDirectTicketPdf(currentWorkerViewingTicketId);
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
            if (urlParams.get('action') === 'show' && urlParams.get('id')) {
                const saleId = parseInt(urlParams.get('id'));
                if (ventasData && ventasData[saleId]) {
                    showWorkerVentaDetailModal(saleId);
                }
            } else if (urlParams.get('action') === 'history') {
                switchTab('history');
            }
        });
    </script>

    <!-- ============================================================== -->
    <!-- MODAL: VER DETALLE DE TICKET DE VENTA (TRABAJADOR)             -->
    <!-- ============================================================== -->
    <div id="modalWorkerVentaDetail" class="fixed inset-0 z-[9990] hidden flex items-center justify-center p-3 sm:p-4 bg-slate-950/70 backdrop-blur-sm overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-xl w-full p-6 my-8 relative animate-bounce-in max-h-[92vh] flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-base shadow-sm">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <h3 id="w_vd_title" class="text-base font-extrabold text-slate-900">Ticket de Venta #000000</h3>
                        <p id="w_vd_date" class="text-xs text-slate-400">Fecha: ---</p>
                    </div>
                </div>
                <button type="button" onclick="closeWorkerVentaDetailModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="mt-4 space-y-4 overflow-y-auto flex-1 pr-1 custom-scrollbar">
                <!-- Info cards -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Atendido Por</span>
                        <p id="w_vd_cajero" class="text-xs font-bold text-slate-800 truncate mt-0.5">---</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Cliente / Notas</span>
                        <p id="w_vd_cliente" class="text-xs font-bold text-slate-800 truncate mt-0.5">---</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Método de Pago</span>
                        <p id="w_vd_metodo" class="text-xs font-bold text-slate-800 uppercase mt-0.5">EFECTIVO</p>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Estado</span>
                        <p id="w_vd_estado" class="text-xs font-bold text-emerald-600 mt-0.5">COMPLETADA</p>
                    </div>
                </div>
                <div id="w_vd_referencia_box" class="hidden p-2.5 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-between text-xs">
                    <span class="text-[10px] font-bold text-indigo-900 flex items-center gap-1.5"><i class="fa-solid fa-receipt text-indigo-500"></i> Código de Aprobación:</span>
                    <span id="w_vd_referencia" class="font-mono font-bold text-indigo-700">---</span>
                </div>

                <!-- Products Table -->
                <div class="border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
                    <div class="bg-slate-50/80 px-3.5 py-2 border-b border-slate-200 flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                            <i class="fa-solid fa-boxes-stacked text-orange-600"></i> Artículos Vendidos
                        </span>
                        <span id="w_vd_item_count" class="text-[11px] text-slate-400 font-semibold"></span>
                    </div>
                    <div class="max-h-60 overflow-y-auto custom-scrollbar">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/60 border-b border-slate-100 text-slate-500 text-[10px] uppercase sticky top-0">
                                <tr>
                                    <th class="p-2.5">Producto</th>
                                    <th class="p-2.5 text-center">Cant.</th>
                                    <th class="p-2.5 text-right">Precio Unit.</th>
                                    <th class="p-2.5 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="w_vd_items_body" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Total Banner -->
                <div class="p-4 rounded-2xl bg-slate-900 text-white flex items-center justify-between shadow-inner">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Facturado</span>
                        <p class="text-[11px] text-orange-400">Impuestos incluidos</p>
                    </div>
                    <span id="w_vd_total" class="text-2xl font-black text-white tracking-tight">$ 0</span>
                </div>
            </div>

            <!-- Footer Action Buttons -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-between mt-4 flex-shrink-0">
                <button type="button" onclick="downloadWorkerModalTicketPdf()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Descargar Ticket (PDF)</span>
                </button>
                <button type="button" onclick="closeWorkerVentaDetailModal()" class="px-4 py-2.5 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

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

    {{-- MODAL: Stock insuficiente o límite de existencia alcanzado --}}
    <div id="workerStockLimitModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-4" style="background:rgba(0,0,0,0.7); backdrop-filter:blur(6px);">
        <div class="bg-white rounded-3xl shadow-2xl max-w-sm w-full overflow-hidden animate-bounce-in">
            <div class="p-6 text-center" style="background: linear-gradient(135deg, #b45309, #d97706);">
                <div class="w-14 h-14 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-boxes-packing text-3xl text-white"></i>
                </div>
                <h3 class="text-lg font-black text-white">Límite de Existencias</h3>
            </div>
            <div class="p-6 text-center">
                <p class="text-xs text-slate-500 mb-1">No es posible agregar más unidades de</p>
                <p id="workerStockModalProductName" class="text-sm font-extrabold text-slate-900 mb-3">&mdash;</p>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-50 border border-amber-200">
                    <i class="fa-solid fa-warehouse text-amber-600"></i>
                    <span class="text-sm font-bold text-amber-800">Disponible: <span id="workerStockModalQty" class="text-base font-black">0</span> unidades</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-3">Has alcanzado el total físico disponible en el inventario.</p>
            </div>
            <div class="pb-5 px-5">
                <button type="button" onclick="closeWorkerStockModal()" class="w-full py-3 rounded-xl text-xs font-bold uppercase tracking-wider text-white transition-colors bg-slate-900 hover:bg-slate-800">
                    <i class="fa-solid fa-check mr-1.5"></i>Entendido — OK
                </button>
            </div>
        </div>
    </div>

    @include('components.payment-gateway-modal')
</x-app-layout>
