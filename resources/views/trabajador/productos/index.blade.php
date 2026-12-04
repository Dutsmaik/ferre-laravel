<x-app-layout>
    <x-slot name="title">Consulta de Catálogo - Mostrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-blue-600 font-semibold mb-1">
                <i class="fa-solid fa-cash-register"></i>
                <span>Terminal Mostrador &middot; Consulta de Artículos</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                <span>Catálogo de Existencias</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Consulta precios de venta, disponibilidad física en estantes y especificaciones de productos.</p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('ventas.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 shadow-md shadow-orange-500/20 transition-all hover:scale-[1.02]">
                <i class="fa-solid fa-cart-shopping"></i>
                <span>Ir al Punto de Venta (POS)</span>
            </a>
        </div>
    </div>

    <!-- Live Search & Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('productos.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="workerProductSearch" name="search" value="{{ request('search') }}" oninput="filterWorkerProductsLive()" placeholder="Escribe para buscar al instante (ej: Pintura, Brocha...)" class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <select name="id_categoria" onchange="this.form.submit()" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Todas las Categorías</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id_categoria }}" {{ request('id_categoria') == $cat->id_categoria ? 'selected' : '' }}>
                            {{ $cat->nombre_categoria }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="stock_status" onchange="this.form.submit()" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Cualquier Stock</option>
                    <option value="disponible" {{ request('stock_status') === 'disponible' ? 'selected' : '' }}>Disponible</option>
                    <option value="bajo" {{ request('stock_status') === 'bajo' ? 'selected' : '' }}>Pocas Unidades</option>
                    <option value="agotado" {{ request('stock_status') === 'agotado' ? 'selected' : '' }}>Agotado</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    <i class="fa-solid fa-search mr-1"></i> Buscar
                </button>
                @if(request()->hasAny(['search', 'id_categoria', 'stock_status']))
                    <a href="{{ route('productos.index') }}" class="p-2.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors" title="Restablecer">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Products Card Grid (Trabajador) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mb-6">
        @forelse($productos as $prod)
        @php
            $prodJson = json_encode([
                'id_producto' => $prod->id_producto,
                'codigo_producto' => $prod->codigo_producto,
                'nombre_producto' => $prod->nombre_producto,
                'categoria_nombre' => $prod->categoria->nombre_categoria ?? 'Sin categoría',
                'marca' => $prod->marca,
                'unidad_medida' => $prod->unidad_medida,
                'precio_venta' => (float)$prod->precio_venta,
                'stock_actual' => $prod->stock_actual,
                'stock_minimo' => $prod->stock_minimo,
                'ubicacion' => $prod->ubicacion,
                'descripcion' => $prod->descripcion,
                'imagen_url' => $prod->imagen_url,
            ]);
            $stockClass = $prod->stock_actual <= 0
                ? 'bg-rose-100 text-rose-700 border-rose-200'
                : ($prod->stock_actual <= $prod->stock_minimo
                    ? 'bg-amber-100 text-amber-700 border-amber-200'
                    : 'bg-emerald-100 text-emerald-700 border-emerald-200');
            $stockIcon = $prod->stock_actual <= 0 ? 'fa-circle-xmark' : ($prod->stock_actual <= $prod->stock_minimo ? 'fa-triangle-exclamation' : 'fa-circle-check');
            $stockLabel = $prod->stock_actual <= 0 ? 'Agotado' : ($prod->stock_actual <= $prod->stock_minimo ? 'Stock Bajo' : 'Disponible');
        @endphp
        <div class="worker-prod-card bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col group"
             data-search="{{ strtolower($prod->nombre_producto . ' ' . $prod->codigo_producto . ' ' . ($prod->marca ?? '') . ' ' . ($prod->categoria->nombre_categoria ?? '') . ' ' . ($prod->descripcion ?? '')) }}">
            {{-- Product Image --}}
            <div class="relative h-40 overflow-hidden bg-slate-50 border-b border-slate-100">
                @if($prod->imagen_url)
                    <img src="{{ $prod->imagen_url }}" alt="{{ $prod->nombre_producto }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-300">
                        <i class="fa-solid fa-paint-roller text-3xl mb-1"></i>
                        <span class="text-[10px] font-medium">Sin imagen</span>
                    </div>
                @endif
                {{-- Stock Badge --}}
                <div class="absolute top-2 right-2">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $stockClass }}">
                        <i class="fa-solid {{ $stockIcon }} text-[9px]"></i>
                        {{ $stockLabel }}
                    </span>
                </div>
            </div>

            {{-- Card Content --}}
            <div class="p-4 flex-1 flex flex-col">
                <div class="mb-2">
                    <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">{{ $prod->codigo_producto }}</span>
                    @if($prod->categoria)
                    <span class="text-[10px] text-slate-400 ml-1">· {{ $prod->categoria->nombre_categoria }}</span>
                    @endif
                </div>
                <h3 class="text-sm font-extrabold text-slate-900 leading-snug mb-1 line-clamp-2">{{ $prod->nombre_producto }}</h3>
                <p class="text-[11px] text-slate-400 mb-3">{{ $prod->marca ?: 'Sin marca' }} · {{ $prod->unidad_medida }}</p>

                {{-- Ubicación --}}
                @if($prod->ubicacion)
                <p class="text-[10px] text-slate-500 mb-3 flex items-center gap-1">
                    <i class="fa-solid fa-location-dot text-slate-400"></i>
                    <span>Estante: <strong>{{ $prod->ubicacion }}</strong></span>
                </p>
                @endif

                {{-- Price & Stock --}}
                <div class="flex items-end justify-between mt-auto pt-2 border-t border-slate-100">
                    <div>
                        <p class="text-[10px] text-slate-400">Existencias</p>
                        <p class="text-xs font-bold text-slate-800">{{ $prod->stock_actual }} {{ $prod->unidad_medida }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-slate-400">Precio Venta</p>
                        <p class="text-base font-black text-slate-900">$ {{ number_format($prod->precio_venta, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            {{-- Action Footer --}}
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/70 flex items-center gap-2">
                <button type="button" onclick="openWorkerProductModal({{ $prodJson }})" class="flex-1 py-1.5 rounded-lg text-xs font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 transition-all flex items-center justify-center gap-1">
                    <i class="fa-solid fa-eye text-xs"></i> Ver Ficha
                </button>
                <a href="{{ route('ventas.index') }}" class="p-1.5 rounded-lg text-orange-600 bg-orange-50 hover:bg-orange-100 transition-all text-xs font-bold" title="Ir al POS a facturar">
                    <i class="fa-solid fa-cart-plus"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center text-slate-400">
            <i class="fa-solid fa-box-open text-5xl mb-3 text-slate-200"></i>
            <p class="text-sm font-semibold text-slate-500">No se encontraron productos con estos criterios.</p>
        </div>
        @endforelse
    </div>

    @if($productos->hasPages())
    <div class="mb-6">
        {{ $productos->links() }}
    </div>
    @endif

    <!-- MODAL: FICHA DE PRODUCTO PARA MOSTRADOR -->
    <div id="modalWorkerProduct" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-xl w-full p-6 sm:p-8 my-8 relative">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-tags"></i>
                    </div>
                    <div>
                        <h3 id="w_nombre" class="text-base font-extrabold text-slate-900">Detalles de Artículo</h3>
                        <p id="w_codigo" class="text-xs font-mono text-slate-400">SKU: ---</p>
                    </div>
                </div>
                <button type="button" onclick="closeWorkerProductModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="mt-5 space-y-5">
                <div class="flex items-center gap-5 p-4 rounded-2xl bg-blue-50/60 border border-blue-100">
                    <div id="w_img" class="w-20 h-20 rounded-xl bg-white border border-blue-200 overflow-hidden flex items-center justify-center text-blue-300 text-2xl flex-shrink-0">
                        <i class="fa-solid fa-paint-roller"></i>
                    </div>
                    <div>
                        <span id="w_categoria" class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-200 text-blue-900">Categoría</span>
                        <div class="text-2xl font-black text-slate-900 mt-1" id="w_precio">$ 0</div>
                        <p class="text-xs text-slate-500" id="w_unidad">Por unidad</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Stock en Tienda</span>
                        <p id="w_stock" class="text-base font-black text-slate-900 mt-0.5">0</p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <span class="text-[10px] uppercase font-bold text-slate-400">Ubicación / Góndola</span>
                        <p id="w_ubicacion" class="text-xs font-bold text-slate-800 mt-1">N/A</p>
                    </div>
                </div>

                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Descripción & Especificaciones</span>
                    <p id="w_descripcion" class="text-xs text-slate-700 bg-slate-50 p-3 rounded-xl border border-slate-100 mt-1 leading-relaxed">
                        Sin descripción.
                    </p>
                </div>
            </div>

            <div class="pt-5 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeWorkerProductModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        function openWorkerProductModal(p) {
            document.getElementById('w_nombre').textContent = p.nombre_producto || 'Sin Nombre';
            document.getElementById('w_codigo').textContent = 'Código SKU: ' + (p.codigo_producto || 'N/A');
            document.getElementById('w_categoria').textContent = p.categoria_nombre || 'Sin categoría';
            document.getElementById('w_precio').textContent = '$ ' + Number(p.precio_venta || 0).toLocaleString('es-CO');
            document.getElementById('w_unidad').textContent = 'Unidad de despacho: ' + (p.unidad_medida || 'UNIDAD');
            document.getElementById('w_stock').textContent = p.stock_actual + ' ' + (p.unidad_medida || '');
            document.getElementById('w_ubicacion').textContent = p.ubicacion || 'Góndola principal';
            document.getElementById('w_descripcion').textContent = p.descripcion || 'Sin descripción técnica registrada.';

            const imgBox = document.getElementById('w_img');
            if (p.imagen_url) {
                imgBox.innerHTML = `<img src="${p.imagen_url}" alt="${p.nombre_producto}" class="w-full h-full object-cover">`;
            } else {
                imgBox.innerHTML = '<i class="fa-solid fa-paint-roller"></i>';
            }

            document.getElementById('modalWorkerProduct').classList.remove('hidden');
        }
        function closeWorkerProductModal() {
            document.getElementById('modalWorkerProduct').classList.add('hidden');
        }

        function filterWorkerProductsLive() {
            const input = document.getElementById('workerProductSearch');
            if (!input) return;
            const q = input.value.toLowerCase().trim();
            document.querySelectorAll('.worker-prod-card').forEach(card => {
                const text = card.getAttribute('data-search') || '';
                card.style.display = text.includes(q) ? '' : 'none';
            });
        }
    </script>
</x-app-layout>
