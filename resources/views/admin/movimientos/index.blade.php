<x-app-layout>
    <x-slot name="title">Kardex de Inventario - Administrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-amber-600 font-semibold mb-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Módulo de Administración &middot; Auditoría de Stock</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-arrows-rotate text-amber-600"></i>
                <span>Kardex & Movimientos de Inventario</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Historial cronológico de entradas por compra, salidas por ventas o mermas y ajustes manuales.</p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="openMovementModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i class="fa-solid fa-plus"></i>
                <span>Registrar Entrada / Salida Manual</span>
            </button>
            <a href="{{ route('productos.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-sm transition-colors">
                <i class="fa-solid fa-boxes-stacked text-amber-600"></i>
                <span>Ver Productos</span>
            </a>
        </div>
    </div>

    <!-- Filters Strip -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('movimientos.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="relative lg:col-span-2">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por motivo, ref o producto..." class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <select name="id_producto" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Filtrar Producto...</option>
                    @foreach($productos as $p)
                        <option value="{{ $p->id_producto }}" {{ request('id_producto') == $p->id_producto ? 'selected' : '' }}>
                            {{ $p->nombre_producto }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="tipo_movimiento" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Todos los Tipos</option>
                    <option value="entrada" {{ request('tipo_movimiento') === 'entrada' ? 'selected' : '' }}>Entradas (+)</option>
                    <option value="salida" {{ request('tipo_movimiento') === 'salida' ? 'selected' : '' }}>Salidas (-)</option>
                    <option value="ajuste" {{ request('tipo_movimiento') === 'ajuste' ? 'selected' : '' }}>Ajustes (Saldo)</option>
                </select>
            </div>

            <div>
                <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" title="Fecha Desde" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    Filtrar
                </button>
                @if(request()->hasAny(['search', 'tipo_movimiento', 'fecha_desde', 'fecha_hasta', 'id_producto']))
                    <a href="{{ route('movimientos.index') }}" class="p-2.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors" title="Limpiar">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Movements Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-3.5 px-4">Fecha y Hora</th>
                        <th class="py-3.5 px-4">Producto</th>
                        <th class="py-3.5 px-4 text-center">Tipo</th>
                        <th class="py-3.5 px-4 text-right">Cantidad</th>
                        <th class="py-3.5 px-4 text-right">Stock Anterior</th>
                        <th class="py-3.5 px-4 text-right">Stock Resultante</th>
                        <th class="py-3.5 px-4">Motivo / Referencia</th>
                        <th class="py-3.5 px-4">Responsable</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movimientos as $m)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-4 text-slate-500 font-mono text-[11px]">
                            {{ $m->fecha_movimiento ? $m->fecha_movimiento->format('d/m/Y H:i') : 'N/A' }}
                        </td>
                        <td class="py-3 px-4 font-semibold text-slate-900">
                            @if($m->producto)
                                <a href="{{ route('productos.index', ['search' => $m->producto->codigo_producto]) }}" class="hover:text-amber-600">
                                    {{ $m->producto->nombre_producto }}
                                </a>
                                <span class="block text-[10px] text-slate-400 font-mono">Cód: {{ $m->producto->codigo_producto }}</span>
                            @else
                                <span class="text-slate-400">Producto #{{ $m->id_producto }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($m->tipo_movimiento === 'entrada')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <i class="fa-solid fa-arrow-down"></i> Entrada
                                </span>
                            @elseif($m->tipo_movimiento === 'salida')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    <i class="fa-solid fa-arrow-up"></i> Salida
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                    <i class="fa-solid fa-sliders"></i> Ajuste
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right font-black text-sm {{ $m->tipo_movimiento === 'entrada' ? 'text-emerald-700' : 'text-slate-900' }}">
                            {{ $m->tipo_movimiento === 'entrada' ? '+' : '-' }}{{ $m->cantidad }}
                        </td>
                        <td class="py-3 px-4 text-right text-slate-500 font-mono">
                            {{ $m->stock_anterior }}
                        </td>
                        <td class="py-3 px-4 text-right font-bold text-slate-900 font-mono">
                            {{ $m->stock_nuevo }}
                        </td>
                        <td class="py-3 px-4 text-slate-700">
                            <span class="font-medium">{{ $m->motivo ?: 'Sin motivo' }}</span>
                            @if($m->proveedor)
                                <span class="block text-[10px] text-indigo-700 font-bold mt-0.5"><i class="fa-solid fa-truck-field mr-1 text-[9px]"></i>Proveedor: {{ $m->proveedor }}</span>
                            @endif
                            @if($m->referencia)
                                <span class="block text-[10px] text-slate-400 font-mono">Ref: {{ $m->referencia }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-slate-600 font-medium">
                            {{ $m->usuario->nombre_completo ?? 'Sistema' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-400">
                            <i class="fa-solid fa-arrows-rotate text-3xl mb-2 text-slate-300"></i>
                            <p class="font-medium">No hay movimientos de inventario que coincidan con los criterios.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movimientos->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $movimientos->links() }}
        </div>
        @endif
    </div>

    <!-- Modal: Registrar Movimiento Manual -->
    <div id="movementModal" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200 animate-scale-up">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-arrows-rotate text-amber-600"></i>
                    <span>Registrar Movimiento de Stock</span>
                </h3>
                <button type="button" onclick="closeMovementModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('movimientos.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="relative" id="productSearchWrapper">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Buscar Producto *</label>
                    <input type="hidden" name="id_producto" id="modalHiddenIdProducto" required>
                    
                    {{-- Input de búsqueda --}}
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" id="modalProductInput" autocomplete="off" oninput="searchModalProducts(this.value)" placeholder="Escribe el nombre o código del producto para buscar..." class="w-full pl-9 pr-9 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 font-medium">
                        <button type="button" id="clearSelectedProductBtn" onclick="clearSelectedProduct()" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500 text-xs">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    {{-- Dropdown de resultados flotante --}}
                    <div id="modalProductsDropdown" class="hidden absolute z-30 left-0 right-0 mt-1.5 max-h-48 overflow-y-auto bg-white border border-slate-200 rounded-xl shadow-xl divide-y divide-slate-100">
                        @foreach($productos as $p)
                            <div class="modal-product-option p-2.5 hover:bg-amber-50 cursor-pointer transition-colors flex items-center justify-between"
                                 data-id="{{ $p->id_producto }}"
                                 data-name="{{ $p->nombre_producto }}"
                                 data-code="{{ $p->codigo_producto }}"
                                 data-stock="{{ $p->stock_actual }}"
                                 data-unit="{{ $p->unidad_medida }}"
                                 onclick="selectModalProduct(this)">
                                <div>
                                    <p class="font-bold text-xs text-slate-900">{{ $p->nombre_producto }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono">Cód: {{ $p->codigo_producto }}</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $p->stock_actual > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    Stock: {{ $p->stock_actual }} {{ $p->unidad_medida }}
                                </span>
                            </div>
                        @endforeach
                        <div id="noModalProductsFound" class="hidden p-3 text-center text-xs text-slate-400">
                            No se encontraron productos coincidentes.
                        </div>
                    </div>

                    {{-- Chip de confirmación de selección --}}
                    <div id="selectedProductChip" class="hidden mt-2 p-2.5 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-amber-600 text-white flex items-center justify-center text-xs shadow-sm">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900" id="chipProductName"></p>
                                <p class="text-[10px] text-amber-800" id="chipProductMeta"></p>
                            </div>
                        </div>
                        <button type="button" onclick="clearSelectedProduct()" class="text-xs text-amber-700 hover:text-rose-600 font-bold px-2 py-1 rounded hover:bg-amber-100 transition-colors">
                            Cambiar
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipo de Movimiento *</label>
                        <select name="tipo_movimiento" id="modalSelectTipoMovimiento" onchange="toggleProveedorField(this.value)" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 font-semibold">
                            <option value="entrada">Entrada (+) - Compra / Devolución</option>
                            <option value="salida">Salida (-) - Merma / Daño</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Cantidad *</label>
                        <input type="number" name="cantidad" min="1" required placeholder="Ej: 10" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 font-bold">
                    </div>
                </div>

                {{-- Campo Proveedor (Visible en Entrada) --}}
                <div id="wrapperProveedorMovimiento">
                    <label class="block text-xs font-bold text-slate-700 mb-1 flex items-center justify-between">
                        <span>Proveedor / Distribuidor *</span>
                        <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">Requerido en Entrada</span>
                    </label>
                    <div class="relative">
                        <i class="fa-solid fa-truck-field absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text" name="proveedor" id="modalInputProveedor" placeholder="Ej: Pintuco S.A., Corona, Distribuidora Nacional..." class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Motivo / Justificación *</label>
                    <input type="text" name="motivo" required placeholder="Ej: Compra según factura #1234, producto vencido..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nº Referencia / Documento</label>
                    <input type="text" name="referencia" placeholder="Ej: FACT-9872, GUIA-456" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeMovementModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20">
                        Procesar Movimiento
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleProveedorField(tipo) {
            const wrapper = document.getElementById('wrapperProveedorMovimiento');
            const input = document.getElementById('modalInputProveedor');
            if (!wrapper) return;

            if (tipo === 'entrada') {
                wrapper.classList.remove('hidden');
            } else {
                wrapper.classList.add('hidden');
                if (input) input.value = '';
            }
        }

        function openMovementModal() {
            clearSelectedProduct();
            const selectTipo = document.getElementById('modalSelectTipoMovimiento');
            if (selectTipo) {
                selectTipo.value = 'entrada';
            }
            toggleProveedorField('entrada');
            document.getElementById('movementModal').classList.remove('hidden');
        }
        function closeMovementModal() {
            document.getElementById('movementModal').classList.add('hidden');
        }

        function searchModalProducts(val) {
            const query = (val || '').toLowerCase().trim();
            const dropdown = document.getElementById('modalProductsDropdown');
            const items = document.querySelectorAll('.modal-product-option');
            const noFound = document.getElementById('noModalProductsFound');

            if (!query) {
                dropdown.classList.add('hidden');
                return;
            }

            let foundCount = 0;
            items.forEach(item => {
                const name = (item.dataset.name || '').toLowerCase();
                const code = (item.dataset.code || '').toLowerCase();
                if (name.includes(query) || code.includes(query)) {
                    item.style.display = 'flex';
                    foundCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if (noFound) {
                noFound.classList.toggle('hidden', foundCount > 0);
            }
            dropdown.classList.remove('hidden');
        }

        function selectModalProduct(elem) {
            const id = elem.dataset.id;
            const name = elem.dataset.name;
            const code = elem.dataset.code;
            const stock = elem.dataset.stock;
            const unit = elem.dataset.unit;

            document.getElementById('modalHiddenIdProducto').value = id;
            document.getElementById('modalProductInput').value = name;
            document.getElementById('modalProductsDropdown').classList.add('hidden');
            document.getElementById('clearSelectedProductBtn').classList.remove('hidden');

            document.getElementById('chipProductName').textContent = name;
            document.getElementById('chipProductMeta').textContent = `Código: ${code} · Existencias actuales: ${stock} ${unit}`;
            document.getElementById('selectedProductChip').classList.remove('hidden');
        }

        function clearSelectedProduct() {
            const hiddenInput = document.getElementById('modalHiddenIdProducto');
            const textInput = document.getElementById('modalProductInput');
            const clearBtn = document.getElementById('clearSelectedProductBtn');
            const chip = document.getElementById('selectedProductChip');
            const dropdown = document.getElementById('modalProductsDropdown');

            if (hiddenInput) hiddenInput.value = '';
            if (textInput) {
                textInput.value = '';
                textInput.focus();
            }
            if (clearBtn) clearBtn.classList.add('hidden');
            if (chip) chip.classList.add('hidden');
            if (dropdown) dropdown.classList.add('hidden');
        }

        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('productSearchWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                const dd = document.getElementById('modalProductsDropdown');
                if (dd) dd.classList.add('hidden');
            }
        });
    </script>
</x-app-layout>
