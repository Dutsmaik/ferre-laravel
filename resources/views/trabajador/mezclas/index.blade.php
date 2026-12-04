<x-app-layout>
    <x-slot name="title">Fórmulas de Mezclas - Mostrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-blue-600 font-semibold mb-1">
                <i class="fa-solid fa-cash-register"></i>
                <span>Terminal Mostrador &middot; Colorimetría en Tienda</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-palette text-pink-600"></i>
                <span>Catálogo de Mezclas & Fórmulas</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Consulta recetas de tintometría para preparar tonos exactos y calcular pigmentos para los clientes.</p>
        </div>

        <div class="flex items-center gap-2">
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
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre de color o código..." class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center gap-2">
                <select name="ambiente" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Cualquier Ambiente</option>
                    <option value="Interior" {{ request('ambiente') === 'Interior' ? 'selected' : '' }}>Interior</option>
                    <option value="Exterior" {{ request('ambiente') === 'Exterior' ? 'selected' : '' }}>Exterior</option>
                    <option value="Madera" {{ request('ambiente') === 'Madera' ? 'selected' : '' }}>Madera</option>
                    <option value="Metal" {{ request('ambiente') === 'Metal' ? 'selected' : '' }}>Metal</option>
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    Buscar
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
                    'nombre' => $d->producto->nombre_producto ?? 'Componente #'.$d->id_producto,
                    'codigo' => $d->producto->codigo_producto ?? '',
                    'cantidad' => (float)$d->cantidad,
                    'porcentaje' => (float)$d->porcentaje,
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
                'detalles' => $mDetailsFormatted,
            ]);
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all overflow-hidden flex flex-col justify-between group">
            <div class="h-20 p-3 relative flex items-start justify-between" style="background-color: {{ $m->codigo_color ?: '#475569' }}">
                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-black/40 text-white backdrop-blur-sm">
                    {{ $m->ambiente ?: 'General' }}
                </span>
                <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-white/90 text-slate-900 shadow">
                    {{ $m->codigo_color }}
                </span>
            </div>

            <div class="p-4 flex-1">
                <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">
                    {{ $m->nombre_mezcla }}
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Tono: {{ $m->color_resultante ?: 'Color personalizado' }}</p>

                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-500">
                        <i class="fa-solid fa-vial mr-1 text-pink-500"></i> {{ $m->detalles->count() }} componentes
                    </span>
                    <span class="font-bold text-slate-900 font-mono">
                        {{ $m->cantidad_total }} {{ $m->unidad_medida }}
                    </span>
                </div>
            </div>

            <div class="p-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                <button type="button" onclick="openWorkerMezclaModal({{ $mJson }})" class="w-full py-2 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 shadow-sm transition-colors text-center flex items-center justify-center gap-1.5">
                    <i class="fa-solid fa-calculator"></i>
                    <span>Ver Receta & Dosificación</span>
                </button>
            </div>
        </div>
        @empty
        <div class="col-span-3 py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
            <i class="fa-solid fa-palette text-3xl mb-2 text-slate-300"></i>
            <p class="text-xs font-semibold text-slate-600">No se encontraron fórmulas de color.</p>
        </div>
        @endforelse
    </div>

    @if($mezclas->hasPages())
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm mb-6">
        {{ $mezclas->links() }}
    </div>
    @endif

    <!-- MODAL: RECETA & DOSIFICACIÓN PARA MOSTRADOR -->
    <div id="modalWorkerMezcla" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-xl w-full p-6 my-8 relative overflow-hidden">
            <div id="wmHeader" class="p-6 text-white rounded-2xl flex items-center justify-between mb-4">
                <div>
                    <span id="wmAmbiente" class="px-2 py-0.5 rounded text-[10px] font-bold bg-black/40 text-white backdrop-blur-sm">Interior</span>
                    <h3 id="wmNombre" class="text-lg font-black mt-1 text-white">Nombre de la Mezcla</h3>
                    <p id="wmHex" class="text-xs font-mono text-white/90">#000000</p>
                </div>
                <div class="text-right">
                    <span class="text-[10px] uppercase font-bold text-white/80 block">Volumen Base</span>
                    <span id="wmVolumen" class="text-xl font-black text-white">1 GL</span>
                </div>
            </div>

            <!-- Recipe Components -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Insumos & Cantidades de la Receta</h4>
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[10px] uppercase">
                            <tr>
                                <th class="p-2.5">Insumo</th>
                                <th class="p-2.5 text-right">Cantidad</th>
                                <th class="p-2.5 text-right">% Proporción</th>
                            </tr>
                        </thead>
                        <tbody id="wmTbody" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between mt-5">
                <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:bg-slate-50">
                    <i class="fa-solid fa-print mr-1"></i> Imprimir Ficha
                </button>
                <button type="button" onclick="closeWorkerMezclaModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        function openWorkerMezclaModal(m) {
            document.getElementById('wmHeader').style.backgroundColor = m.codigo_color || '#475569';
            document.getElementById('wmNombre').textContent = m.nombre_mezcla;
            document.getElementById('wmHex').textContent = 'Color Hex: ' + (m.codigo_color || 'N/A');
            document.getElementById('wmAmbiente').textContent = m.ambiente || 'General';
            document.getElementById('wmVolumen').textContent = m.cantidad_total + ' ' + (m.unidad_medida || 'GL');

            const tbody = document.getElementById('wmTbody');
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

            document.getElementById('modalWorkerMezcla').classList.remove('hidden');
        }
        function closeWorkerMezclaModal() {
            document.getElementById('modalWorkerMezcla').classList.add('hidden');
        }
    </script>
</x-app-layout>
