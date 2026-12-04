<x-app-layout>
    <x-slot name="title">Gestión de Categorías - Administrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-amber-600 font-semibold mb-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Módulo de Administración &middot; Clasificación</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-tags text-amber-600"></i>
                <span>Categorías de Productos</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Clasificación por familias de pinturas, herramientas, solventes, brochas y ferretería en general.</p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="openCreateModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i class="fa-solid fa-plus"></i>
                <span>Nueva Categoría</span>
            </button>
            <a href="{{ route('productos.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-sm transition-colors">
                <i class="fa-solid fa-boxes-stacked text-amber-600"></i>
                <span>Ver Productos</span>
            </a>
        </div>
    </div>

    <!-- Filters Strip -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('categorias.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="catSearchInput" name="search" value="{{ request('search') }}" oninput="filterCategoriesLive()" placeholder="Escribe para buscar al instante (ej: Pinturas, Brochas...)" class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div class="flex items-center gap-2">
                <select name="estado" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Todos los Estados</option>
                    <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activas</option>
                    <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivas</option>
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    Filtrar
                </button>
                @if(request()->hasAny(['search', 'estado']))
                    <a href="{{ route('categorias.index') }}" class="p-2.5 rounded-xl text-slate-400 hover:text-slate-600" title="Limpiar filtros">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Grid de Categorías --}}
    @php
        $catColors = ['#c17834','#3b82f6','#10b981','#8b5cf6','#ef4444','#f59e0b','#06b6d4','#ec4899'];
        $catIcons  = ['fa-tag','fa-paint-roller','fa-wrench','fa-flask','fa-cubes','fa-palette','fa-screwdriver-wrench','fa-layer-group'];
    @endphp
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 mb-6">
        @forelse($categorias as $idx => $cat)
        @php
            $color  = $catColors[$idx % count($catColors)];
            $icon   = $catIcons[$idx % count($catIcons)];
        @endphp
        <div class="category-card bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group flex flex-col"
             data-search="{{ strtolower($cat->nombre_categoria . ' ' . ($cat->descripcion ?? '')) }}">
            {{-- Card Top Band --}}
            <div class="h-2 w-full" style="background: {{ $color }};"></div>

            {{-- Card Body --}}
            <div class="p-5 flex-1">
                <div class="flex items-start justify-between mb-3">
                    <div class="w-11 h-11 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-sm" style="background: {{ $color }}1a; border: 1.5px solid {{ $color }}30;">
                        <i class="fa-solid {{ $icon }} text-base" style="color: {{ $color }};"></i>
                    </div>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $cat->estado ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $cat->estado ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                        {{ $cat->estado ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>
                <h3 class="text-sm font-extrabold text-slate-900 mb-1 leading-snug">{{ $cat->nombre_categoria }}</h3>
                <p class="text-[11px] text-slate-500 leading-relaxed line-clamp-2 mb-4">{{ $cat->descripcion ?: 'Sin descripción registrada.' }}</p>

                <div class="flex items-center gap-2">
                    <div class="flex-1 p-2.5 rounded-xl text-center border" style="background: {{ $color }}0d; border-color: {{ $color }}25;">
                        <span class="block text-lg font-black" style="color: {{ $color }};">{{ $cat->productos_count }}</span>
                        <span class="text-[10px] text-slate-500 font-medium">Productos</span>
                    </div>
                    <div class="flex-1 p-2.5 rounded-xl text-center bg-slate-50 border border-slate-100">
                        <span class="block text-[10px] font-mono text-slate-400">ID</span>
                        <span class="block text-sm font-black text-slate-700">#{{ $cat->id_categoria }}</span>
                    </div>
                </div>
            </div>

            {{-- Card Actions --}}
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/60 flex items-center justify-between gap-2">
                <button type="button" onclick="openEditModal({{ json_encode($cat) }})" class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:border-amber-300 hover:text-amber-700 transition-all shadow-sm">
                    <i class="fa-solid fa-pen-to-square"></i> Editar
                </button>

                @if($cat->productos_count === 0)
                <form action="{{ route('categorias.destroy', $cat->id_categoria) }}" method="POST" onsubmit="return showConfirmDelete(event, this, '{{ addslashes($cat->nombre_categoria) }}', { title: '¿Eliminar Categoría?', subtitle: 'Clasificación sin artículos', prompt: 'Estás a punto de eliminar la categoría vacía:', warning: 'Esta categoría no tiene productos registrados.', btnText: 'Sí, Eliminar' })">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 hover:border-rose-200 transition-all" title="Eliminar Categoría sin productos">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center text-slate-400">
            <i class="fa-solid fa-tag text-5xl mb-3 text-slate-200"></i>
            <p class="font-semibold text-slate-500">No se encontraron categorías.</p>
            <button type="button" onclick="openCreateModal()" class="mt-4 px-4 py-2 rounded-xl text-xs font-bold text-white" style="background:#c17834;">
                <i class="fa-solid fa-plus mr-1"></i> Crear primera categoría
            </button>
        </div>
        @endforelse
    </div>

    @if($categorias->hasPages())
    <div class="mb-6">{{ $categorias->links() }}</div>
    @endif

    <!-- Modal: Crear Categoría -->
    <div id="createModal" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 animate-scale-up">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-tag text-amber-600"></i>
                    <span>Nueva Categoría</span>
                </h3>
                <button type="button" onclick="closeCreateModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('categorias.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre de la Categoría *</label>
                    <input type="text" name="nombre_categoria" required placeholder="Ej: Pinturas de Vinilo, Brochas, etc." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Descripción</label>
                    <textarea name="descripcion" rows="3" placeholder="Breve descripción de los artículos que agrupa..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeCreateModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20">
                        Guardar Categoría
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Editar Categoría -->
    <div id="editModal" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 animate-scale-up">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-amber-600"></i>
                    <span>Modificar Categoría</span>
                </h3>
                <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="editForm" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre de la Categoría *</label>
                    <input type="text" id="edit_nombre" name="nombre_categoria" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Descripción</label>
                    <textarea id="edit_descripcion" name="descripcion" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 shadow-md shadow-blue-600/20">
                        Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
        }
        function closeCreateModal() {
            document.getElementById('createModal').classList.add('hidden');
        }

        function openEditModal(cat) {
            document.getElementById('editForm').action = '/categorias/' + cat.id_categoria;
            document.getElementById('edit_nombre').value = cat.nombre_categoria;
            document.getElementById('edit_descripcion').value = cat.descripcion || '';
            document.getElementById('editModal').classList.remove('hidden');
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function filterCategoriesLive() {
            const input = document.getElementById('catSearchInput');
            if (!input) return;
            const q = input.value.toLowerCase().trim();
            document.querySelectorAll('.category-card').forEach(card => {
                const text = card.getAttribute('data-search') || '';
                card.style.display = text.includes(q) ? '' : 'none';
            });
        }
    </script>
</x-app-layout>
