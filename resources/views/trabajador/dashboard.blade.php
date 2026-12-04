<x-app-layout>
    <x-slot name="title">Panel del Mostrador</x-slot>

    {{-- MODAL: ALERTA DE EXISTENCIAS (hasta que presione OK) --}}
    @if($productosBajoStock->count() > 0)
    <div id="stockAlertModalWorker" class="fixed inset-0 z-[9999] flex items-center justify-center p-4" style="background:rgba(0,0,0,0.75); backdrop-filter:blur(6px);">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden animate-bounce-in">
            <!-- Header -->
            <div class="p-6 text-center" style="background: linear-gradient(135deg, #7f1d1d, #991b1b);">
                <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center mx-auto mb-3">
                    <i class="fa-solid fa-triangle-exclamation text-3xl text-white"></i>
                </div>
                <h2 class="text-xl font-black text-white">¡Alerta de Existencias!</h2>
                <p class="text-red-200 text-xs mt-1">{{ $productosBajoStock->count() }} {{ $productosBajoStock->count() === 1 ? 'producto requiere' : 'productos requieren' }} reabastecimiento</p>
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
                    <i class="fa-solid fa-boxes-stacked mr-1"></i> Ver Catálogo
                </a>
                <button type="button" onclick="document.getElementById('stockAlertModalWorker').remove()" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold bg-slate-900 text-white hover:bg-slate-800 transition-colors">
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
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-slate-850 to-orange-950 p-6 sm:p-8 text-white shadow-xl mb-8 border border-slate-800">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-orange-500/20 text-orange-400 border border-orange-500/30 mb-3">
                <i class="fa-solid fa-circle-dot text-[8px] animate-pulse"></i> Terminal de Atención en Mostrador
            </span>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                ¡Bienvenido, {{ Auth::user()->nombre_completo }}!
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-2 leading-relaxed">
                Gestiona las ventas del día, consulta existencias de productos, formula mezclas de pinturas o consulta el asistente IA para asesorar a tus clientes.
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('ventas.index') }}" class="inline-flex items-center gap-2.5 px-6 py-3 rounded-xl text-sm font-bold text-slate-950 bg-gradient-to-r from-amber-400 to-orange-400 hover:from-amber-300 hover:to-orange-300 shadow-lg shadow-orange-500/30 transition-all hover:scale-[1.02] active:scale-[0.98]">
                    <i class="fa-solid fa-cash-register text-base"></i>
                    <span>ABRIR PUNTO DE VENTA (POS)</span>
                </a>

                <a href="{{ route('ia.index') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-xl text-xs font-bold text-white bg-white/10 hover:bg-white/15 backdrop-blur-sm border border-white/20 transition-all">
                    <i class="fa-solid fa-wand-magic-sparkles text-purple-300"></i>
                    <span>Consultar Asistente IA</span>
                </a>

                <a href="{{ route('mezclas.index') }}" class="inline-flex items-center gap-2 px-4 py-3 rounded-xl text-xs font-bold text-white bg-white/10 hover:bg-white/15 backdrop-blur-sm border border-white/20 transition-all">
                    <i class="fa-solid fa-palette text-pink-300"></i>
                    <span>Mezclas de Pinturas</span>
                </a>
            </div>
        </div>

        <!-- Decorative background elements -->
        <div class="absolute right-0 bottom-0 translate-x-10 translate-y-10 text-white/5 text-[180px] pointer-events-none select-none">
            <i class="fa-solid fa-paint-roller"></i>
        </div>
    </div>

    <!-- Worker Today's Performance -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        <!-- Mis Ventas Hoy -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Mis Ventas de Hoy</span>
                <div class="text-2xl font-black text-slate-900 mt-1">
                    $ {{ number_format($misVentasHoy, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-slate-500 mt-1">{{ $numMisVentasHoy }} ventas despachadas por ti hoy</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
        </div>

        <!-- Búsqueda rápida de productos -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Consultar Catálogo</span>
                <div class="text-sm font-bold text-slate-900 mt-1">
                    Precios y Existencias
                </div>
                <a href="{{ route('productos.index') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700 mt-1 inline-flex items-center gap-1">
                    <span>Buscar producto &rarr;</span>
                </a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </div>

        <!-- Formulador de Pinturas -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Catálogo de Tonos</span>
                <div class="text-sm font-bold text-slate-900 mt-1">
                    Recetas de Mezclas
                </div>
                <a href="{{ route('mezclas.index') }}" class="text-xs font-semibold text-pink-600 hover:text-pink-700 mt-1 inline-flex items-center gap-1">
                    <span>Ver fórmulas registradas &rarr;</span>
                </a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-fill-drip"></i>
            </div>
        </div>
    </div>

    <!-- Main Grid: Mis Ventas Recientes & Fórmulas Rápidas -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Mis Ventas Recientes (2 Cols) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center">
                        <i class="fa-solid fa-receipt text-sm"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Mis Ventas Recientes</h2>
                        <p class="text-[11px] text-slate-400">Historial personal de transacciones de hoy</p>
                    </div>
                </div>
                <a href="{{ route('ventas.index') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700 flex items-center gap-1">
                    <span>Ir a Ventas</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="overflow-x-auto mt-4">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 font-semibold border-b border-slate-100 uppercase tracking-wider text-[10px]">
                            <th class="py-2.5 px-3"># Ticket</th>
                            <th class="py-2.5 px-3">Hora</th>
                            <th class="py-2.5 px-3">Cliente</th>
                            <th class="py-2.5 px-3">Items</th>
                            <th class="py-2.5 px-3 text-right">Total</th>
                            <th class="py-2.5 px-3 text-right">Comprobante</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($misVentasRecientes as $v)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-3 font-bold text-slate-900">#{{ $v->id_venta }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $v->fecha_venta ? $v->fecha_venta->format('H:i A') : 'N/A' }}</td>
                            <td class="py-3 px-3 text-slate-700 font-medium">{{ $v->nombre_cliente ?: 'Cliente General' }}</td>
                            <td class="py-3 px-3 text-slate-600">
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold">
                                    {{ $v->detalles->count() }} prod.
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right font-black text-slate-900">$ {{ number_format($v->total, 0, ',', '.') }}</td>
                            <td class="py-3 px-3 text-right">
                                <button type="button" onclick="downloadDirectTicketPdf({{ $v->id_venta }})" class="p-1.5 rounded-lg text-slate-500 hover:text-orange-600 hover:bg-orange-50 transition-colors" title="Descargar Ticket (PDF)">
                                    <i class="fa-solid fa-file-pdf text-xs"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                <i class="fa-solid fa-cart-shopping text-2xl mb-1 text-slate-300"></i>
                                <p class="text-xs">No has despachado ventas el día de hoy.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Recent Paint Mixtures & AI (1 Col) -->
        <div class="space-y-6">
            <!-- Paint Formulas -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-pink-100 text-pink-600 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-palette"></i>
                        </div>
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Mezclas Populares</h3>
                    </div>
                    <a href="{{ route('mezclas.index') }}" class="text-[11px] font-semibold text-pink-600 hover:text-pink-700">Ver todas</a>
                </div>

                <div class="mt-3 space-y-2.5">
                    @forelse($ultimasMezclas as $m)
                    <div class="p-2.5 rounded-xl border border-slate-100 hover:bg-slate-50 transition-colors flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg shadow-inner border border-slate-200 flex-shrink-0" style="background-color: {{ $m->codigo_color_hex ?: '#3b82f6' }}"></div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $m->nombre_color }}</p>
                            <p class="text-[10px] text-slate-400 truncate">{{ $m->tipo_pintura }} &middot; {{ $m->detalles->count() }} componentes</p>
                        </div>
                        <a href="{{ route('mezclas.show', $m->id_mezcla) }}" class="text-slate-400 hover:text-slate-700 text-xs p-1">
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </div>
                    @empty
                    <p class="py-4 text-center text-xs text-slate-400">Sin mezclas registradas.</p>
                    @endforelse
                </div>
            </div>

            <!-- AI Quick Link -->
            <div class="bg-gradient-to-br from-purple-900 to-indigo-900 rounded-2xl p-5 text-white shadow-md">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-white/20 text-purple-200 flex items-center justify-center">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <h3 class="text-xs font-bold tracking-wider uppercase text-purple-200">Asistente Virtual IA</h3>
                </div>
                <p class="text-xs text-purple-100 leading-relaxed mb-4">
                    ¿Un cliente necesita asesoría técnica? Ingresa el ambiente y la superficie para calcular galones, tipo de base y herramientas recomendadas al instante.
                </p>
                <a href="{{ route('ia.index') }}" class="block text-center py-2 px-3 rounded-xl bg-white text-purple-900 font-bold text-xs hover:bg-purple-50 transition-colors shadow">
                    Abrir Asistente IA
                </a>
            </div>
        </div>
    </div>

    <!-- PDF Export Library -->
    <script src="{{ asset('js/html2pdf.bundle.min.js') }}"></script>
    <script>
        const ventasData = @json($ventasData ?? []);

        function downloadDirectTicketPdf(idVenta) {
            const v = ventasData[idVenta];
            if (!v) return;

            document.getElementById('t_p_ticket').textContent = '#' + String(v.id_venta).padStart(6, '0');
            document.getElementById('t_p_fecha').textContent = v.fecha;
            document.getElementById('t_p_cajero').textContent = v.cajero;
            document.getElementById('t_p_estado').textContent = (v.estado || 'completada').toUpperCase();
            document.getElementById('t_p_cliente').textContent = v.observaciones || 'Consumidor Final';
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
    </script>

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
</x-app-layout>
