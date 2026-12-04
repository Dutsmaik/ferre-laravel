<x-app-layout>
    <x-slot name="title">Gestión de Productos - Administrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-amber-600 font-semibold mb-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Módulo de Administración &middot; Inventario</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-amber-600"></i>
                <span>Catálogo de Productos</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Control maestro de catálogo, precios de compra/venta, existencias y alertas de stock.</p>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <button type="button" onclick="openCreateProductModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i class="fa-solid fa-plus text-sm"></i>
                <span>Registrar Producto</span>
            </button>
            <a href="{{ route('categorias.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-sm transition-colors">
                <i class="fa-solid fa-tags text-slate-400"></i>
                <span>Categorías</span>
            </a>
            <a href="{{ route('ventas.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-800 bg-amber-50 border border-amber-200 hover:bg-amber-100 transition-colors">
                <i class="fa-solid fa-cash-register text-orange-600"></i>
                <span>Abrir POS</span>
            </a>
        </div>
    </div>

    <!-- Quick Stats Strip -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Productos</span>
            <div class="text-xl font-black text-slate-900 mt-1">{{ $productos->total() }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Categorías</span>
            <div class="text-xl font-black text-amber-600 mt-1">{{ $categorias->count() }}</div>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Filtro Stock Bajo</span>
            <a href="{{ route('productos.index', ['stock_status' => 'bajo']) }}" class="text-xl font-black text-rose-600 mt-1 block hover:underline">
                Bajo Stock &rarr;
            </a>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kardex Rápido</span>
            <a href="{{ route('movimientos.index') }}" class="text-xs font-bold text-blue-600 mt-2 block hover:underline">
                <i class="fa-solid fa-arrows-rotate mr-1"></i> Ver Movimientos
            </a>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('productos.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="liveSearchProductInput" name="search" value="{{ request('search') }}" oninput="filterAdminProductsLive()" placeholder="Escribe para buscar al instante (ej: Pintura, Clavo, Brocha...)" class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <select name="id_categoria" onchange="this.form.submit()" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Todas las Categorías</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat->id_categoria }}" {{ request('id_categoria') == $cat->id_categoria ? 'selected' : '' }}>
                            {{ $cat->nombre_categoria }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="stock_status" onchange="this.form.submit()" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Cualquier Stock</option>
                    <option value="disponible" {{ request('stock_status') === 'disponible' ? 'selected' : '' }}>Stock Saludable</option>
                    <option value="bajo" {{ request('stock_status') === 'bajo' ? 'selected' : '' }}>Stock Bajo / Crítico</option>
                    <option value="agotado" {{ request('stock_status') === 'agotado' ? 'selected' : '' }}>Agotado (0)</option>
                </select>
            </div>

            <div>
                <select name="estado" onchange="this.form.submit()" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Todos los Estados</option>
                    <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activos</option>
                    <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivos</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    <i class="fa-solid fa-filter mr-1"></i> Filtrar
                </button>
                @if(request()->hasAny(['search', 'id_categoria', 'stock_status', 'estado']))
                    <a href="{{ route('productos.index') }}" class="p-2.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors" title="Restablecer filtros">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Products Card Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mb-6">
        @forelse($productos as $prod)
        @php
            $prodJson = json_encode([
                'id_producto'      => $prod->id_producto,
                'codigo_producto'  => $prod->codigo_producto,
                'nombre_producto'  => $prod->nombre_producto,
                'id_categoria'     => $prod->id_categoria,
                'categoria_nombre' => $prod->categoria->nombre_categoria ?? 'Sin categoría',
                'marca'            => $prod->marca,
                'unidad_medida'    => $prod->unidad_medida,
                'precio_compra'    => (float)$prod->precio_compra,
                'precio_venta'     => (float)$prod->precio_venta,
                'stock_actual'     => $prod->stock_actual,
                'stock_minimo'     => $prod->stock_minimo,
                'ubicacion'        => $prod->ubicacion,
                'descripcion'      => $prod->descripcion,
                'estado'           => $prod->estado,
                'imagen_url'       => $prod->imagen_url,
            ]);
            $stockClass = $prod->stock_actual <= 0
                ? 'bg-rose-100 text-rose-700 border-rose-200'
                : ($prod->stock_actual <= $prod->stock_minimo
                    ? 'bg-amber-100 text-amber-700 border-amber-200'
                    : 'bg-emerald-100 text-emerald-700 border-emerald-200');
            $stockIcon = $prod->stock_actual <= 0 ? 'fa-circle-xmark' : ($prod->stock_actual <= $prod->stock_minimo ? 'fa-triangle-exclamation' : 'fa-circle-check');
            $stockLabel = $prod->stock_actual <= 0 ? 'Agotado' : ($prod->stock_actual <= $prod->stock_minimo ? 'Stock Bajo' : 'En Stock');
        @endphp
        <div class="product-card-item bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col group"
             data-search="{{ strtolower($prod->nombre_producto . ' ' . $prod->codigo_producto . ' ' . ($prod->marca ?? '') . ' ' . ($prod->categoria->nombre_categoria ?? '') . ' ' . ($prod->descripcion ?? '')) }}">
            {{-- Product Image --}}
            <div class="relative h-40 overflow-hidden bg-slate-50 border-b border-slate-100">
                @if($prod->imagen_url)
                    <img src="{{ $prod->imagen_url }}" alt="{{ $prod->nombre_producto }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-300">
                        <i class="fa-solid fa-image text-3xl mb-1"></i>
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
                {{-- Estado --}}
                @if(!$prod->estado)
                <div class="absolute inset-0 bg-white/70 flex items-center justify-center">
                    <span class="px-3 py-1 rounded-full bg-slate-800 text-white text-[10px] font-black uppercase tracking-wider">Inactivo</span>
                </div>
                @endif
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

                {{-- Stock bar --}}
                <div class="mb-3">
                    @php
                        $pct = $prod->stock_minimo > 0 ? min(100, round(($prod->stock_actual / ($prod->stock_minimo * 3)) * 100)) : 100;
                        $barColor = $prod->stock_actual <= 0 ? '#ef4444' : ($prod->stock_actual <= $prod->stock_minimo ? '#f59e0b' : '#10b981');
                    @endphp
                    <div class="flex justify-between text-[10px] font-medium text-slate-500 mb-0.5">
                        <span>Stock: <strong class="text-slate-800">{{ $prod->stock_actual }}</strong></span>
                        <span>Mín: {{ $prod->stock_minimo }}</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full transition-all" style="width: {{ $pct }}%; background: {{ $barColor }};"></div>
                    </div>
                </div>

                {{-- Price --}}
                <div class="flex items-end justify-between mt-auto">
                    <div>
                        <p class="text-[10px] text-slate-400">P. Compra</p>
                        <p class="text-xs font-semibold text-slate-500">$ {{ number_format($prod->precio_compra, 0, ',', '.') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-slate-400">P. Venta</p>
                        <p class="text-base font-black text-slate-900">$ {{ number_format($prod->precio_venta, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            {{-- Actions Footer --}}
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/70 flex items-center gap-1.5">
                <button type="button" onclick="openShowProductModal({{ $prodJson }})" class="flex-1 py-1.5 rounded-lg text-[11px] font-bold text-slate-600 bg-white border border-slate-200 hover:border-amber-300 hover:text-amber-700 transition-all flex items-center justify-center gap-1">
                    <i class="fa-solid fa-eye text-[10px]"></i> Ver
                </button>
                <button type="button" onclick="openEditProductModal({{ $prodJson }})" class="flex-1 py-1.5 rounded-lg text-[11px] font-bold text-slate-600 bg-white border border-slate-200 hover:border-blue-300 hover:text-blue-600 transition-all flex items-center justify-center gap-1">
                    <i class="fa-solid fa-pen-to-square text-[10px]"></i> Editar
                </button>
                <form action="{{ route('productos.toggle', $prod->id_producto) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" title="{{ $prod->estado ? 'Desactivar' : 'Activar' }}" class="p-1.5 rounded-lg text-slate-400 border border-transparent {{ $prod->estado ? 'hover:text-rose-600 hover:bg-rose-50 hover:border-rose-200' : 'hover:text-emerald-600 hover:bg-emerald-50 hover:border-emerald-200' }} transition-all">
                        <i class="fa-solid {{ $prod->estado ? 'fa-eye-slash' : 'fa-eye' }} text-xs"></i>
                    </button>
                </form>
                <form action="{{ route('productos.destroy', $prod->id_producto) }}" method="POST" onsubmit="return showConfirmDelete(event, this, '{{ addslashes($prod->nombre_producto) }}', { title: '¿Eliminar Producto?', subtitle: 'Catálogo & Inventario', btnText: 'Sí, Eliminar Producto' })">
                    @csrf @method('DELETE')
                    <button type="submit" title="Eliminar Producto" class="p-1.5 rounded-lg text-slate-400 border border-transparent hover:text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition-all">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center text-slate-400">
            <i class="fa-solid fa-box-open text-5xl mb-3 text-slate-200"></i>
            <p class="text-sm font-semibold text-slate-500">No se encontraron productos.</p>
            <button type="button" onclick="openCreateProductModal()" class="mt-4 px-4 py-2 rounded-xl text-xs font-bold text-white" style="background:#c17834;">
                <i class="fa-solid fa-plus mr-1"></i> Registrar producto
            </button>
        </div>
        @endforelse
    </div>

    @if($productos->hasPages())
    <div class="mb-6">
        {{ $productos->links() }}
    </div>
    @endif

    <!-- ============================================================== -->
    <!-- MODAL 1: REGISTRAR PRODUCTO (CREATE)                           -->
    <!-- ============================================================== -->
    <div id="modalCreateProduct" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-3xl w-full p-6 sm:p-8 my-8 relative">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Registrar Nuevo Producto</h3>
                        <p class="text-xs text-slate-400">Ingreso directo al catálogo y Kardex de inventario</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateProductModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Código / SKU *</label>
                        <input type="text" name="codigo_producto" required placeholder="PIN-001" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nombre del Producto *</label>
                        <input type="text" name="nombre_producto" required placeholder="Esmalte Sintético Brillante 1GL" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Categoría</label>
                        <select name="id_categoria" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                            <option value="">Seleccionar Categoría...</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id_categoria }}">{{ $cat->nombre_categoria }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Marca</label>
                        <input type="text" name="marca" placeholder="Pintuco, Corona, Stanley..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Unidad de Medida *</label>
                        <select name="unidad_medida" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                            <option value="UNIDAD">UNIDAD</option>
                            <option value="GALON">GALON</option>
                            <option value="CUARTO">CUARTO</option>
                            <option value="LITRO">LITRO</option>
                            <option value="KILO">KILO</option>
                            <option value="METRO">METRO</option>
                            <option value="BOLSA">BOLSA</option>
                            <option value="CAJA">CAJA</option>
                            <option value="ROLLO">ROLLO</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stock Inicial *</label>
                        <input type="number" name="stock_actual" min="0" value="0" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stock Mínimo (Alerta) *</label>
                        <input type="number" name="stock_minimo" min="0" value="5" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ubicación / Estante</label>
                        <input type="text" name="ubicacion" placeholder="Estante A-2, Pasillo 1..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Precio Compra ($)</label>
                        <input type="number" step="0.01" min="0" name="precio_compra" value="0" placeholder="0.00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Precio Venta ($) *</label>
                        <input type="number" step="0.01" min="0" name="precio_venta" required placeholder="0.00" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-amber-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Foto del Producto</label>
                        <input type="file" name="imagen" accept="image/*" class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Descripción / Ficha Técnica</label>
                        <textarea name="descripcion" rows="2" placeholder="Especificaciones, rendimiento por galón, tiempo de secado..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeCreateProductModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i> Guardar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 2: EDITAR PRODUCTO (EDIT)                                -->
    <!-- ============================================================== -->
    <div id="modalEditProduct" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-3xl w-full p-6 sm:p-8 my-8 relative">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Editar Producto</h3>
                        <p class="text-xs text-slate-400">Actualizar precios, código y especificaciones</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditProductModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="formEditProduct" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Código / SKU *</label>
                        <input type="text" id="edit_codigo_producto" name="codigo_producto" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nombre del Producto *</label>
                        <input type="text" id="edit_nombre_producto" name="nombre_producto" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Categoría</label>
                        <select id="edit_id_categoria" name="id_categoria" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Seleccionar Categoría...</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->id_categoria }}">{{ $cat->nombre_categoria }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Marca</label>
                        <input type="text" id="edit_marca" name="marca" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Unidad de Medida *</label>
                        <select id="edit_unidad_medida" name="unidad_medida" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="UNIDAD">UNIDAD</option>
                            <option value="GALON">GALON</option>
                            <option value="CUARTO">CUARTO</option>
                            <option value="LITRO">LITRO</option>
                            <option value="KILO">KILO</option>
                            <option value="METRO">METRO</option>
                            <option value="BOLSA">BOLSA</option>
                            <option value="CAJA">CAJA</option>
                            <option value="ROLLO">ROLLO</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stock Actual (Existencias) *</label>
                        <input type="number" id="edit_stock_actual" name="stock_actual" min="0" required class="w-full px-3 py-2 bg-amber-50 border border-amber-300 rounded-xl text-xs font-bold text-amber-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stock Mínimo (Alerta) *</label>
                        <input type="number" id="edit_stock_minimo" name="stock_minimo" min="0" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ubicación / Estante</label>
                        <input type="text" id="edit_ubicacion" name="ubicacion" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estado</label>
                        <select id="edit_estado" name="estado" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="1">Activo en Catálogo</option>
                            <option value="0">Inactivo / Descontinuado</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Precio Compra ($)</label>
                        <input type="number" step="0.01" min="0" id="edit_precio_compra" name="precio_compra" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Precio Venta ($) *</label>
                        <input type="number" step="0.01" min="0" id="edit_precio_venta" name="precio_venta" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-blue-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Cambiar Foto</label>
                        <input type="file" name="imagen" accept="image/*" class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Descripción / Ficha Técnica</label>
                        <textarea id="edit_descripcion" name="descripcion" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditProductModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 shadow-md shadow-blue-600/20 transition-all">
                        <i class="fa-solid fa-check mr-1.5"></i> Actualizar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 3: VER DETALLE DEL PRODUCTO (SHOW)                       -->
    <!-- ============================================================== -->
    <div id="modalShowProduct" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-2xl w-full p-6 sm:p-8 my-8 relative">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <h3 id="show_nombre_producto" class="text-base font-extrabold text-slate-900">Detalles del Producto</h3>
                        <p id="show_codigo_producto" class="text-xs font-mono text-slate-400">Cód: ---</p>
                    </div>
                </div>
                <button type="button" onclick="closeShowProductModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="mt-6 space-y-6">
                <!-- Top card: Image & Pricing summary -->
                <div class="flex flex-col sm:flex-row items-center gap-6 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <div id="show_image_container" class="w-28 h-28 rounded-2xl bg-white border border-slate-200 overflow-hidden flex items-center justify-center text-slate-300 text-3xl shadow-sm flex-shrink-0">
                        <i class="fa-solid fa-paint-roller"></i>
                    </div>
                    <div class="flex-1 w-full text-center sm:text-left">
                        <div class="flex items-center justify-center sm:justify-start gap-2 mb-1">
                            <span id="show_categoria_badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                Pinturas
                            </span>
                            <span id="show_unidad_badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-700">
                                GALON
                            </span>
                        </div>
                        <div class="text-2xl font-black text-slate-900 mt-2" id="show_precio_venta">
                            $ 0
                        </div>
                        <div class="text-xs text-slate-500 mt-1" id="show_precio_compra">
                            Costo de compra: $ 0
                        </div>
                    </div>
                </div>

                <!-- Stock & Location Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3 rounded-xl border border-slate-100 bg-white shadow-sm">
                        <span class="text-[10px] font-bold uppercase text-slate-400">Stock Actual</span>
                        <p id="show_stock_actual" class="text-lg font-black text-slate-900 mt-0.5">0</p>
                    </div>
                    <div class="p-3 rounded-xl border border-slate-100 bg-white shadow-sm">
                        <span class="text-[10px] font-bold uppercase text-slate-400">Stock Mínimo</span>
                        <p id="show_stock_minimo" class="text-lg font-bold text-slate-700 mt-0.5">0</p>
                    </div>
                    <div class="p-3 rounded-xl border border-slate-100 bg-white shadow-sm">
                        <span class="text-[10px] font-bold uppercase text-slate-400">Marca</span>
                        <p id="show_marca" class="text-xs font-bold text-slate-800 mt-1 truncate">N/A</p>
                    </div>
                    <div class="p-3 rounded-xl border border-slate-100 bg-white shadow-sm">
                        <span class="text-[10px] font-bold uppercase text-slate-400">Ubicación</span>
                        <p id="show_ubicacion" class="text-xs font-bold text-slate-800 mt-1 truncate">N/A</p>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1.5">Ficha Técnica / Descripción</h4>
                    <p id="show_descripcion" class="text-xs text-slate-600 bg-slate-50 p-3.5 rounded-xl border border-slate-100 leading-relaxed">
                        Sin descripción disponible.
                    </p>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a id="show_btn_movimientos" href="{{ route('movimientos.index') }}" class="text-xs font-semibold text-amber-600 hover:text-amber-700">
                    <i class="fa-solid fa-arrows-rotate mr-1"></i> Ver historial en Kardex
                </a>
                <button type="button" onclick="closeShowProductModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <!-- Scripts for Unified Modals -->
    <script>
        function openCreateProductModal() {
            document.getElementById('modalCreateProduct').classList.remove('hidden');
        }
        function closeCreateProductModal() {
            document.getElementById('modalCreateProduct').classList.add('hidden');
        }

        function openEditProductModal(p) {
            document.getElementById('formEditProduct').action = '/productos/' + p.id_producto;
            document.getElementById('edit_codigo_producto').value = p.codigo_producto || '';
            document.getElementById('edit_nombre_producto').value = p.nombre_producto || '';
            document.getElementById('edit_id_categoria').value = p.id_categoria || '';
            document.getElementById('edit_marca').value = p.marca || '';
            document.getElementById('edit_unidad_medida').value = p.unidad_medida || 'UNIDAD';
            document.getElementById('edit_stock_actual').value = (p.stock_actual !== undefined && p.stock_actual !== null) ? p.stock_actual : 0;
            document.getElementById('edit_stock_minimo').value = p.stock_minimo || 0;
            document.getElementById('edit_ubicacion').value = p.ubicacion || '';
            document.getElementById('edit_estado').value = p.estado ? '1' : '0';
            document.getElementById('edit_precio_compra').value = p.precio_compra || 0;
            document.getElementById('edit_precio_venta').value = p.precio_venta || 0;
            document.getElementById('edit_descripcion').value = p.descripcion || '';
            document.getElementById('modalEditProduct').classList.remove('hidden');
        }
        function closeEditProductModal() {
            document.getElementById('modalEditProduct').classList.add('hidden');
        }

        function filterAdminProductsLive() {
            const input = document.getElementById('liveSearchProductInput');
            if (!input) return;
            const q = input.value.toLowerCase().trim();
            document.querySelectorAll('.product-card-item').forEach(card => {
                const text = card.getAttribute('data-search') || '';
                card.style.display = text.includes(q) ? '' : 'none';
            });
        }

        function openShowProductModal(p) {
            document.getElementById('show_nombre_producto').textContent = p.nombre_producto || 'Sin Nombre';
            document.getElementById('show_codigo_producto').textContent = 'Código SKU: ' + (p.codigo_producto || 'N/A');
            document.getElementById('show_categoria_badge').textContent = p.categoria_nombre || 'Sin categoría';
            document.getElementById('show_unidad_badge').textContent = p.unidad_medida || 'UNIDAD';
            document.getElementById('show_precio_venta').textContent = '$ ' + Number(p.precio_venta || 0).toLocaleString('es-CO');
            document.getElementById('show_precio_compra').textContent = 'Costo de Compra: $ ' + Number(p.precio_compra || 0).toLocaleString('es-CO');
            document.getElementById('show_stock_actual').textContent = p.stock_actual + ' ' + (p.unidad_medida || '');
            document.getElementById('show_stock_minimo').textContent = p.stock_minimo + ' ' + (p.unidad_medida || '');
            document.getElementById('show_marca').textContent = p.marca || 'N/A';
            document.getElementById('show_ubicacion').textContent = p.ubicacion || 'Sin asignar';
            document.getElementById('show_descripcion').textContent = p.descripcion || 'Sin descripción registrada.';

            const imgContainer = document.getElementById('show_image_container');
            if (p.imagen_url) {
                imgContainer.innerHTML = `<img src="${p.imagen_url}" alt="${p.nombre_producto}" class="w-full h-full object-cover">`;
            } else {
                imgContainer.innerHTML = '<i class="fa-solid fa-paint-roller"></i>';
            }

            document.getElementById('modalShowProduct').classList.remove('hidden');
        }
        function closeShowProductModal() {
            document.getElementById('modalShowProduct').classList.add('hidden');
        }

        // Auto-open modal if URL query parameter requested action
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('action') === 'create') {
                openCreateProductModal();
            }
        });
    </script>
</x-app-layout>
