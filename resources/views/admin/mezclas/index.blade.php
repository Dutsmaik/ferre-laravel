<x-app-layout>
    <x-slot name="title">Fórmulas de Mezclas - Administrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-amber-600 font-semibold mb-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Módulo de Administración &middot; Colorimetría & Tintometría</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-palette text-pink-600"></i>
                <span>Fórmulas de Mezclas de Pinturas</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Catálogo de recetas maestras, colorimetría computarizada y dosificación de pigmentos.</p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="openCreateMezclaModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-500 hover:to-rose-500 shadow-md shadow-pink-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i class="fa-solid fa-plus"></i>
                <span>Nueva Fórmula</span>
            </button>
            <a href="{{ route('ia.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-purple-700 bg-purple-50 border border-purple-200 hover:bg-purple-100 shadow-sm transition-colors">
                <i class="fa-solid fa-wand-magic-sparkles text-purple-600"></i>
                <span>Asistente IA</span>
            </a>
        </div>
    </div>

    <!-- Filters Strip -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('mezclas.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="sm:col-span-2 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="mezclasSearchInput" name="search" value="{{ request('search') }}" oninput="filterMezclasLive()" placeholder="Escribe para buscar al instante (ej: Gris, Azul, Interior...)" class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500">
            </div>

            <div class="flex items-center gap-2">
                <select name="ambiente" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500">
                    <option value="">Cualquier Ambiente</option>
                    <option value="Interior" {{ request('ambiente') === 'Interior' ? 'selected' : '' }}>Interior</option>
                    <option value="Exterior" {{ request('ambiente') === 'Exterior' ? 'selected' : '' }}>Exterior</option>
                    <option value="Madera" {{ request('ambiente') === 'Madera' ? 'selected' : '' }}>Madera</option>
                    <option value="Metal" {{ request('ambiente') === 'Metal' ? 'selected' : '' }}>Metal</option>
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    Filtrar
                </button>
                @if(request()->hasAny(['search', 'ambiente']))
                    <a href="{{ route('mezclas.index') }}" class="p-2.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors" title="Limpiar">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Mezclas Grid Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        @forelse($mezclas as $m)
        @php
            $mDetailsFormatted = $m->detalles->map(function($d) {
                return [
                    'id_producto' => $d->id_producto,
                    'nombre' => $d->producto->nombre_producto ?? 'Componente #'.$d->id_producto,
                    'codigo' => $d->producto->codigo_producto ?? '',
                    'cantidad' => (float)$d->cantidad,
                    'porcentaje' => (float)$d->porcentaje,
                    'observaciones' => $d->observaciones ?? '',
                ];
            });
            $mJson = json_encode([
                'id_mezcla' => $m->id_mezcla,
                'nombre_mezcla' => $m->nombre_mezcla,
                'color_resultante' => $m->color_resultante ?: $m->nombre_mezcla,
                'codigo_color' => $m->codigo_color ?: '#475569',
                'ambiente' => $m->ambiente ?: 'General',
                'cantidad_total' => $m->cantidad_total,
                'unidad_medida' => $m->unidad_medida,
                'descripcion' => $m->descripcion,
                'usuario' => $m->usuario->nombre_completo ?? 'Sistema',
                'detalles' => $mDetailsFormatted,
            ]);
        @endphp
        <div class="mezcla-card bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col justify-between group"
             data-search="{{ strtolower($m->nombre_mezcla . ' ' . ($m->codigo_color ?? '') . ' ' . ($m->color_resultante ?? '') . ' ' . ($m->ambiente ?? '')) }}">
            <!-- Color Banner -->
            <div class="h-20 p-3 relative flex items-start justify-between" style="background-color: {{ $m->codigo_color ?: '#475569' }}">
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-black/40 text-white backdrop-blur-sm">
                    {{ $m->ambiente ?: 'General' }}
                </span>
                <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-white/90 text-slate-900 shadow">
                    {{ $m->codigo_color }}
                </span>
            </div>

            <!-- Body -->
            <div class="p-4 flex-1">
                <h3 class="text-sm font-bold text-slate-900 group-hover:text-pink-600 transition-colors">
                    {{ $m->nombre_mezcla }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Tono: {{ $m->color_resultante ?: 'Color personalizado' }}</p>

                <!-- Components Badges -->
                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">
                        <i class="fa-solid fa-vial mr-1 text-pink-500"></i> {{ $m->detalles->count() }} insumos
                    </span>
                    <span class="font-bold text-slate-900 font-mono">
                        {{ $m->cantidad_total }} {{ $m->unidad_medida }}
                    </span>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="p-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <button type="button" onclick="openShowMezclaModal({{ $mJson }})" class="text-xs font-bold text-pink-600 hover:text-pink-700 flex items-center gap-1">
                        <i class="fa-solid fa-eye"></i>
                        <span>Ver Receta</span>
                    </button>
                    <button type="button" onclick="openEditMezclaModal({{ $mJson }})" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                        <i class="fa-solid fa-pen-to-square"></i>
                        <span>Editar</span>
                    </button>
                </div>

                <form action="{{ route('mezclas.destroy', $m->id_mezcla) }}" method="POST" onsubmit="return showConfirmDelete(event, this, '{{ addslashes($m->nombre_mezcla) }}', { title: '¿Eliminar Fórmula?', subtitle: 'Catálogo de Colorimetría', prompt: 'Estás a punto de eliminar la fórmula:', warning: 'Esta receta y sus insumos serán removidos.', btnText: 'Sí, Eliminar' })">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-1 rounded-lg text-slate-400 hover:text-rose-600 transition-colors" title="Eliminar fórmula">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-3 py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
            <i class="fa-solid fa-palette text-3xl mb-2 text-slate-300"></i>
            <p class="text-xs font-semibold text-slate-600">No hay fórmulas de mezclas registradas con estos filtros.</p>
        </div>
        @endforelse
    </div>

    @if($mezclas->hasPages())
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-6">
        {{ $mezclas->links() }}
    </div>
    @endif

    <!-- ============================================================== -->
    <!-- MODAL 1: REGISTRAR NUEVA MEZCLA                                -->
    <!-- ============================================================== -->
    <div id="modalCreateMezcla" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-3xl w-full p-6 sm:p-8 my-8 relative">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-pink-100 text-pink-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-palette"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Formulador Técnico de Mezclas</h3>
                        <p class="text-xs text-slate-400">Dosificación de pintura base y pigmentos tintométricos</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateMezclaModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('mezclas.store') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nombre de la Fórmula *</label>
                        <input type="text" name="nombre_mezcla" required placeholder="Ej: Verde Esmeralda Colonial GL" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Color Resultante</label>
                        <input type="text" name="color_resultante" placeholder="Ej: Verde Selva, Crema..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Color (Hexadecimal) *</label>
                        <div class="flex items-center gap-2">
                            <input type="color" id="createColorPicker" value="#10b981" oninput="document.getElementById('createHexInput').value = this.value" class="w-10 h-9 p-0.5 rounded-lg border border-slate-300 cursor-pointer">
                            <input type="text" id="createHexInput" name="codigo_color" value="#10b981" required oninput="document.getElementById('createColorPicker').value = this.value" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ambiente</label>
                        <select name="ambiente" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500">
                            <option value="Interior">Interior (Salas, Habitaciones)</option>
                            <option value="Exterior">Exterior (Fachadas)</option>
                            <option value="Madera">Madera / Carpintería</option>
                            <option value="Metal">Estructuras Metálicas</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Volumen *</label>
                            <input type="number" step="0.01" min="0.1" name="cantidad_total" value="1.0" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Unidad *</label>
                            <select name="unidad_medida" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                                <option value="Galón">Galón</option>
                                <option value="Cuarto">Cuarto</option>
                                <option value="Litro">Litro</option>
                                <option value="Caneca">Caneca</option>
                                <option value="Mililitros">Mililitros</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Descripción / Instrucciones de Aplicación</label>
                    <textarea name="descripcion" rows="2" placeholder="Notas sobre preparación de superficie o proporción de dilución..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-pink-500"></textarea>
                </div>

                <!-- Components Table Section -->
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3 bg-slate-50 p-2.5 rounded-2xl border border-slate-200">
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-flask-vial text-pink-600"></i> Insumos y Pigmentos de la Receta
                            </h4>
                            <div class="flex items-center gap-1 mt-1 text-[11px] text-slate-500">
                                <span>Filtro de unidad:</span>
                                <div class="inline-flex rounded-lg p-0.5 bg-slate-200/80">
                                    <button type="button" onclick="setGlobalMezclaFilter('create', 'todos')" class="filter-btn-create px-2 py-0.5 rounded-md font-bold text-[10px] transition-all bg-white text-slate-900 shadow-sm" data-unit="todos">Todas</button>
                                    <button type="button" onclick="setGlobalMezclaFilter('create', 'galon')" class="filter-btn-create px-2 py-0.5 rounded-md font-bold text-[10px] transition-all text-slate-600 hover:text-slate-900" data-unit="galon">Galón</button>
                                    <button type="button" onclick="setGlobalMezclaFilter('create', 'cuarto')" class="filter-btn-create px-2 py-0.5 rounded-md font-bold text-[10px] transition-all text-slate-600 hover:text-slate-900" data-unit="cuarto">Cuarto</button>
                                    <button type="button" onclick="setGlobalMezclaFilter('create', 'litro')" class="filter-btn-create px-2 py-0.5 rounded-md font-bold text-[10px] transition-all text-slate-600 hover:text-slate-900" data-unit="litro">Litro</button>
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="addMezclaRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-white bg-pink-600 hover:bg-pink-700 shadow-sm shadow-pink-600/20 transition-all">
                            <i class="fa-solid fa-plus text-xs"></i> Agregar Insumo
                        </button>
                    </div>

                    <div id="mezclaRowsContainer" class="space-y-2"></div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeCreateMezclaModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-500 hover:to-rose-500 shadow-md shadow-pink-600/20">
                        <i class="fa-solid fa-save mr-1"></i> Guardar Fórmula
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL: EDITAR MEZCLA EXISTENTE                                 -->
    <!-- ============================================================== -->
    <div id="modalEditMezcla" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-3xl w-full p-6 sm:p-8 my-8 relative">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Editar Fórmula de Mezcla</h3>
                        <p class="text-xs text-slate-400">Actualizar proporciones, color o componentes de la receta</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditMezclaModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="formEditMezcla" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nombre de la Fórmula *</label>
                        <input type="text" id="edit_mezcla_nombre" name="nombre_mezcla" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Color Resultante</label>
                        <input type="text" id="edit_mezcla_color" name="color_resultante" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Color (Hexadecimal) *</label>
                        <div class="flex items-center gap-2">
                            <input type="color" id="editColorPicker" value="#10b981" oninput="document.getElementById('editHexInput').value = this.value" class="w-10 h-9 p-0.5 rounded-lg border border-slate-300 cursor-pointer">
                            <input type="text" id="editHexInput" name="codigo_color" value="#10b981" required oninput="document.getElementById('editColorPicker').value = this.value" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold focus:bg-white focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ambiente</label>
                        <select id="edit_mezcla_ambiente" name="ambiente" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="Interior">Interior (Salas, Habitaciones)</option>
                            <option value="Exterior">Exterior (Fachadas)</option>
                            <option value="Madera">Madera / Carpintería</option>
                            <option value="Metal">Estructuras Metálicas</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Volumen *</label>
                            <input type="number" step="0.01" min="0.1" id="edit_mezcla_cantidad" name="cantidad_total" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Unidad *</label>
                            <select id="edit_mezcla_unidad" name="unidad_medida" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs">
                                <option value="Galón">Galón</option>
                                <option value="Cuarto">Cuarto</option>
                                <option value="Litro">Litro</option>
                                <option value="Caneca">Caneca</option>
                                <option value="Mililitros">Mililitros</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Descripción / Instrucciones de Aplicación</label>
                    <textarea id="edit_mezcla_descripcion" name="descripcion" rows="2" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <!-- Components Table Section -->
                <div class="mt-4 pt-3 border-t border-slate-100">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3 bg-slate-50 p-2.5 rounded-2xl border border-slate-200">
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                                <i class="fa-solid fa-flask-vial text-blue-600"></i> Insumos y Pigmentos de la Receta
                            </h4>
                            <div class="flex items-center gap-1 mt-1 text-[11px] text-slate-500">
                                <span>Filtro de unidad:</span>
                                <div class="inline-flex rounded-lg p-0.5 bg-slate-200/80">
                                    <button type="button" onclick="setGlobalMezclaFilter('edit', 'todos')" class="filter-btn-edit px-2 py-0.5 rounded-md font-bold text-[10px] transition-all bg-white text-slate-900 shadow-sm" data-unit="todos">Todas</button>
                                    <button type="button" onclick="setGlobalMezclaFilter('edit', 'galon')" class="filter-btn-edit px-2 py-0.5 rounded-md font-bold text-[10px] transition-all text-slate-600 hover:text-slate-900" data-unit="galon">Galón</button>
                                    <button type="button" onclick="setGlobalMezclaFilter('edit', 'cuarto')" class="filter-btn-edit px-2 py-0.5 rounded-md font-bold text-[10px] transition-all text-slate-600 hover:text-slate-900" data-unit="cuarto">Cuarto</button>
                                    <button type="button" onclick="setGlobalMezclaFilter('edit', 'litro')" class="filter-btn-edit px-2 py-0.5 rounded-md font-bold text-[10px] transition-all text-slate-600 hover:text-slate-900" data-unit="litro">Litro</button>
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="addEditMezclaRow()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-sm shadow-blue-600/20 transition-all">
                            <i class="fa-solid fa-plus text-xs"></i> Agregar Insumo
                        </button>
                    </div>

                    <div id="editMezclaRowsContainer" class="space-y-2"></div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditMezclaModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 shadow-md shadow-blue-600/20">
                        <i class="fa-solid fa-check mr-1"></i> Actualizar Fórmula
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 2: VER DETALLE DE MEZCLA                                 -->
    <!-- ============================================================== -->
    <div id="modalShowMezcla" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-xl w-full p-6 my-8 relative overflow-hidden">
            <div id="showMezclaHeader" class="p-6 text-white rounded-2xl flex items-center justify-between mb-4">
                <div>
                    <span id="showMezclaAmbiente" class="px-2 py-0.5 rounded text-[10px] font-bold bg-black/40 text-white backdrop-blur-sm">Interior</span>
                    <h3 id="showMezclaNombre" class="text-lg font-black mt-1 text-white">Nombre de la Mezcla</h3>
                    <p id="showMezclaHex" class="text-xs font-mono text-white/90">#000000</p>
                </div>
                <div class="text-right">
                    <span class="text-[10px] uppercase font-bold text-white/80 block">Volumen Base</span>
                    <span id="showMezclaVolumen" class="text-xl font-black text-white">1 GL</span>
                </div>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Composición & Dosificación</h4>
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[10px] uppercase">
                            <tr>
                                <th class="p-2.5">Insumo</th>
                                <th class="p-2.5 text-right">Cantidad</th>
                                <th class="p-2.5 text-right">% Proporción</th>
                            </tr>
                        </thead>
                        <tbody id="showMezclaTbody" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between mt-5">
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                    <i class="fa-solid fa-print mr-1"></i> Imprimir Ficha
                </button>
                <button type="button" onclick="closeShowMezclaModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        let rowCount = 0;
        let editRowCount = 0;
        const productosList = @json($productos);
        let currentCreateUnitFilter = 'todos';
        let currentEditUnitFilter = 'todos';

        function buildProductOptions(unitFilter = 'todos', selectedId = '') {
            let options = '<option value="">Selecciona base / insumo...</option>';
            let filtered = productosList;
            if (unitFilter && unitFilter !== 'todos') {
                filtered = productosList.filter(p => p.unidad_key === unitFilter);
            }
            if (filtered.length === 0) {
                options += '<option value="" disabled>No hay insumos en esta unidad</option>';
            } else {
                filtered.forEach(p => {
                    const isSel = (p.id_producto == selectedId) ? 'selected' : '';
                    options += `<option value="${p.id_producto}" data-unit="${p.unidad_key}" ${isSel}>${p.nombre_producto} (${p.unidad_medida})</option>`;
                });
            }
            return options;
        }

        function updateRowProductOptions(unitSelectEl) {
            const row = unitSelectEl.closest('.mezcla-insumo-row');
            if (!row) return;
            const prodSelect = row.querySelector('.row-product-select');
            if (!prodSelect) return;
            const currentVal = prodSelect.value;
            const unit = unitSelectEl.value;
            prodSelect.innerHTML = buildProductOptions(unit, currentVal);
        }

        function syncRowUnitFromProduct(prodSelectEl) {
            const row = prodSelectEl.closest('.mezcla-insumo-row');
            if (!row) return;
            const unitSelect = row.querySelector('.row-unit-filter');
            const selectedOpt = prodSelectEl.options[prodSelectEl.selectedIndex];
            if (selectedOpt && selectedOpt.dataset.unit && unitSelect) {
                if (unitSelect.value !== 'todos' && unitSelect.value !== selectedOpt.dataset.unit) {
                    unitSelect.value = selectedOpt.dataset.unit;
                }
            }
        }

        function setGlobalMezclaFilter(scope, unit) {
            if (scope === 'create') {
                currentCreateUnitFilter = unit;
                document.querySelectorAll('.filter-btn-create').forEach(b => {
                    if (b.dataset.unit === unit) {
                        b.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                        b.classList.remove('text-slate-600');
                    } else {
                        b.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                        b.classList.add('text-slate-600');
                    }
                });
                document.querySelectorAll('#mezclaRowsContainer .mezcla-insumo-row').forEach(row => {
                    const unitSelect = row.querySelector('.row-unit-filter');
                    const prodSelect = row.querySelector('.row-product-select');
                    if (unitSelect && (!prodSelect || !prodSelect.value)) {
                        unitSelect.value = unit;
                        updateRowProductOptions(unitSelect);
                    }
                });
            } else {
                currentEditUnitFilter = unit;
                document.querySelectorAll('.filter-btn-edit').forEach(b => {
                    if (b.dataset.unit === unit) {
                        b.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                        b.classList.remove('text-slate-600');
                    } else {
                        b.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                        b.classList.add('text-slate-600');
                    }
                });
                document.querySelectorAll('#editMezclaRowsContainer .mezcla-insumo-row').forEach(row => {
                    const unitSelect = row.querySelector('.row-unit-filter');
                    const prodSelect = row.querySelector('.row-product-select');
                    if (unitSelect && (!prodSelect || !prodSelect.value)) {
                        unitSelect.value = unit;
                        updateRowProductOptions(unitSelect);
                    }
                });
            }
        }

        function addMezclaRow(unitKey = currentCreateUnitFilter, idProducto = '', cantidad = '', porcentaje = '') {
            const html = `
                <div class="mezcla-insumo-row grid grid-cols-12 gap-2 items-center bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                    <div class="col-span-12 sm:col-span-3">
                        <select onchange="updateRowProductOptions(this)" class="row-unit-filter w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-700 focus:outline-none focus:ring-1 focus:ring-pink-500">
                            <option value="todos" ${unitKey === 'todos' ? 'selected' : ''}>Todas</option>
                            <option value="galon" ${unitKey === 'galon' ? 'selected' : ''}>Galón</option>
                            <option value="cuarto" ${unitKey === 'cuarto' ? 'selected' : ''}>Cuarto</option>
                            <option value="litro" ${unitKey === 'litro' ? 'selected' : ''}>Litro</option>
                        </select>
                    </div>
                    <div class="col-span-12 sm:col-span-4">
                        <select name="componentes[${rowCount}][id_producto]" required onchange="syncRowUnitFromProduct(this)" class="row-product-select w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-800 font-medium focus:outline-none focus:ring-1 focus:ring-pink-500">
                            ${buildProductOptions(unitKey, idProducto)}
                        </select>
                    </div>
                    <div class="col-span-5 sm:col-span-2">
                        <input type="number" step="0.01" min="0.01" name="componentes[${rowCount}][cantidad]" value="${cantidad}" placeholder="Cant." required class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs">
                    </div>
                    <div class="col-span-5 sm:col-span-2">
                        <input type="number" step="0.1" min="0" max="100" name="componentes[${rowCount}][porcentaje]" value="${porcentaje}" placeholder="%" required class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs">
                    </div>
                    <div class="col-span-2 sm:col-span-1 text-center">
                        <button type="button" onclick="this.closest('.mezcla-insumo-row').remove()" class="text-slate-400 hover:text-rose-600 text-xs p-1" title="Eliminar insumo">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            `;
            document.getElementById('mezclaRowsContainer').insertAdjacentHTML('beforeend', html);
            rowCount++;
        }

        function openCreateMezclaModal() {
            const container = document.getElementById('mezclaRowsContainer');
            if (container.children.length === 0) {
                addMezclaRow();
            }
            document.getElementById('modalCreateMezcla').classList.remove('hidden');
        }

        function closeCreateMezclaModal() {
            document.getElementById('modalCreateMezcla').classList.add('hidden');
        }

        function addEditMezclaRow(idProducto = '', cantidad = '', porcentaje = '', unitKey = 'todos') {
            const html = `
                <div class="mezcla-insumo-row grid grid-cols-12 gap-2 items-center bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                    <div class="col-span-12 sm:col-span-3">
                        <select onchange="updateRowProductOptions(this)" class="row-unit-filter w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-700 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="todos" ${unitKey === 'todos' ? 'selected' : ''}>Todas</option>
                            <option value="galon" ${unitKey === 'galon' ? 'selected' : ''}>Galón</option>
                            <option value="cuarto" ${unitKey === 'cuarto' ? 'selected' : ''}>Cuarto</option>
                            <option value="litro" ${unitKey === 'litro' ? 'selected' : ''}>Litro</option>
                        </select>
                    </div>
                    <div class="col-span-12 sm:col-span-4">
                        <select name="componentes[${editRowCount}][id_producto]" required onchange="syncRowUnitFromProduct(this)" class="row-product-select w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-800 font-medium focus:outline-none focus:ring-1 focus:ring-blue-500">
                            ${buildProductOptions(unitKey, idProducto)}
                        </select>
                    </div>
                    <div class="col-span-5 sm:col-span-2">
                        <input type="number" step="0.01" min="0.01" name="componentes[${editRowCount}][cantidad]" value="${cantidad}" placeholder="Cant." required class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs">
                    </div>
                    <div class="col-span-5 sm:col-span-2">
                        <input type="number" step="0.1" min="0" max="100" name="componentes[${editRowCount}][porcentaje]" value="${porcentaje}" placeholder="%" required class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs">
                    </div>
                    <div class="col-span-2 sm:col-span-1 text-center">
                        <button type="button" onclick="this.closest('.mezcla-insumo-row').remove()" class="text-slate-400 hover:text-rose-600 text-xs p-1" title="Eliminar insumo">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            `;
            document.getElementById('editMezclaRowsContainer').insertAdjacentHTML('beforeend', html);
            editRowCount++;
        }

        function openEditMezclaModal(m) {
            document.getElementById('formEditMezcla').action = '/mezclas/' + m.id_mezcla;
            document.getElementById('edit_mezcla_nombre').value = m.nombre_mezcla || '';
            document.getElementById('edit_mezcla_color').value = m.color_resultante || '';
            document.getElementById('editHexInput').value = m.codigo_color || '#10b981';
            document.getElementById('editColorPicker').value = m.codigo_color || '#10b981';
            document.getElementById('edit_mezcla_cantidad').value = m.cantidad_total || 1;
            document.getElementById('edit_mezcla_descripcion').value = m.descripcion || '';

            // Seleccionar ambiente de forma flexible
            const aSelect = document.getElementById('edit_mezcla_ambiente');
            const targetAmb = (m.ambiente || 'Interior').toLowerCase().trim();
            for (let i = 0; i < aSelect.options.length; i++) {
                if (aSelect.options[i].value.toLowerCase().trim() === targetAmb) {
                    aSelect.selectedIndex = i;
                    break;
                }
            }

            // Seleccionar unidad de forma flexible (insensible a mayúsculas/tildes)
            const uSelect = document.getElementById('edit_mezcla_unidad');
            const targetUnit = (m.unidad_medida || 'Galón').toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim();
            let unitMatched = false;
            for (let i = 0; i < uSelect.options.length; i++) {
                const optVal = uSelect.options[i].value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").trim();
                if (optVal === targetUnit) {
                    uSelect.selectedIndex = i;
                    unitMatched = true;
                    break;
                }
            }
            if (!unitMatched && m.unidad_medida) {
                const customOpt = new Option(m.unidad_medida, m.unidad_medida, true, true);
                uSelect.add(customOpt);
            }

            const container = document.getElementById('editMezclaRowsContainer');
            container.innerHTML = '';
            editRowCount = 0;

            if (m.detalles && m.detalles.length > 0) {
                m.detalles.forEach(d => {
                    const prod = productosList.find(p => p.id_producto == d.id_producto);
                    const uKey = prod ? prod.unidad_key : 'todos';
                    addEditMezclaRow(d.id_producto, d.cantidad, d.porcentaje, uKey);
                });
            } else {
                addEditMezclaRow();
            }

            document.getElementById('modalEditMezcla').classList.remove('hidden');
        }

        function closeEditMezclaModal() {
            document.getElementById('modalEditMezcla').classList.add('hidden');
        }

        function openShowMezclaModal(m) {
            document.getElementById('showMezclaHeader').style.backgroundColor = m.codigo_color || '#475569';
            document.getElementById('showMezclaNombre').textContent = m.nombre_mezcla;
            document.getElementById('showMezclaHex').textContent = 'Color Hex: ' + (m.codigo_color || 'N/A');
            document.getElementById('showMezclaAmbiente').textContent = m.ambiente || 'General';
            document.getElementById('showMezclaVolumen').textContent = m.cantidad_total + ' ' + (m.unidad_medida || 'GL');

            const tbody = document.getElementById('showMezclaTbody');
            tbody.innerHTML = '';
            m.detalles.forEach(d => {
                tbody.innerHTML += `
                    <tr>
                        <td class="p-2.5 font-semibold text-slate-800">${d.nombre}</td>
                        <td class="p-2.5 text-right font-mono font-bold text-slate-900">${d.cantidad}</td>
                        <td class="p-2.5 text-right font-mono font-bold text-pink-600">${d.porcentaje}%</td>
                    </tr>
                `;
            });

            document.getElementById('modalShowMezcla').classList.remove('hidden');
        }
        function closeShowMezclaModal() {
            document.getElementById('modalShowMezcla').classList.add('hidden');
        }

        function filterMezclasLive() {
            const input = document.getElementById('mezclasSearchInput');
            if (!input) return;
            const q = input.value.toLowerCase().trim();
            document.querySelectorAll('.mezcla-card').forEach(card => {
                const text = card.getAttribute('data-search') || '';
                card.style.display = text.includes(q) ? '' : 'none';
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('action') === 'create') {
                openCreateMezclaModal();
            }
        });
    </script>
</x-app-layout>
