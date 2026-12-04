<x-app-layout>
    <x-slot name="title">Asistente IA de Colorimetría - Administrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-purple-600 font-semibold mb-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Módulo de Administración &middot; Inteligencia Artificial</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-wand-magic-sparkles text-purple-600"></i>
                <span>Asistente IA de Pinturas & Espacios</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Diagnóstico automatizado de superficies, formulación sugerida y asesoría experta en mostrador.</p>
        </div>

        <!-- Tab Switcher -->
        <div class="flex items-center gap-2 bg-slate-200/80 p-1.5 rounded-2xl">
            <button type="button" id="iaTabBtnForm" onclick="switchIaTab('form')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ !request()->has('tab') || request('tab') === 'form' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <i class="fa-solid fa-robot mr-1 text-purple-600"></i> Nueva Consulta IA
            </button>
            <button type="button" id="iaTabBtnHistory" onclick="switchIaTab('history')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('tab') === 'historial' ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                <i class="fa-solid fa-clock-rotate-left mr-1 text-slate-600"></i> Historial ({{ $historial->count() }})
            </button>
        </div>
    </div>

    <!-- Active Diagnosis / Result Banner if Available -->
    @if(isset($resultadoActivo) && $resultadoActivo)
    @php
        $data = $resultadoActivo->resultado_decoded;
        $disponible = $data['disponible'] ?? true;
    @endphp
    <div class="mb-8 p-6 sm:p-8 rounded-3xl bg-gradient-to-br from-purple-900 via-indigo-900 to-slate-900 text-white shadow-xl relative overflow-hidden">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-purple-800">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-purple-500/30 text-purple-300 border border-purple-400/30 mb-2">
                    <i class="fa-solid fa-sparkles"></i> Diagnóstico IA Completado
                </span>
                <h2 class="text-2xl font-black text-white">
                    Recomendación para: {{ $resultadoActivo->ambiente }}
                </h2>
                <p class="text-xs text-purple-200 mt-0.5">
                    Consultado por: {{ $resultadoActivo->usuario->nombre_completo ?? 'Administrador' }} &middot; {{ $resultadoActivo->fecha_recomendacion ? $resultadoActivo->fecha_recomendacion->format('d/m/Y H:i') : '' }}
                </p>
            </div>
            <a href="{{ route('ia.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white backdrop-blur-sm transition-colors">
                <i class="fa-solid fa-rotate-left mr-1"></i> Cerrar Diagnóstico
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <!-- Recommendation Details -->
            <div class="md:col-span-2 space-y-4">
                <div class="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                    <h4 class="text-xs uppercase font-bold tracking-wider text-purple-300 mb-2">Justificación Técnica</h4>
                    <p class="text-xs text-white leading-relaxed">
                        {{ $data['justificacion'] ?? 'Recomendación formulada con base en los parámetros del espacio e inventario disponible.' }}
                    </p>
                </div>

                @if(!empty($data['consejos_aplicacion']))
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                    <h4 class="text-xs uppercase font-bold tracking-wider text-purple-300 mb-2">Consejos de Preparación & Aplicación</h4>
                    <ul class="text-xs text-purple-100 space-y-1.5 list-disc list-inside">
                        @foreach($data['consejos_aplicacion'] as $tip)
                            <li>{{ $tip }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>

            <!-- Suggested Product & Color -->
            <div class="p-4 rounded-2xl bg-black/40 backdrop-blur-md border border-white/20 flex flex-col justify-between">
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-purple-300 block">Tono Recomendado</span>
                    <div class="mt-2 flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl border border-white/30 shadow-inner flex-shrink-0" style="background-color: {{ $data['color_sugerido_hex'] ?? '#3b82f6' }}"></div>
                        <div>
                            <p class="text-sm font-bold text-white">{{ $data['color_sugerido_nombre'] ?? 'Tono Sugerido' }}</p>
                            <p class="text-xs font-mono text-purple-300">{{ $data['color_sugerido_hex'] ?? '#3b82f6' }}</p>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-white/10">
                        <span class="text-[10px] uppercase font-bold text-purple-300 block">Producto en Inventario</span>
                        <p class="text-xs font-bold text-white mt-1">{{ $data['producto_principal_nombre'] ?? 'Pintura Vinilo Tipo 1' }}</p>
                        <p class="text-[11px] text-emerald-400 font-semibold mt-0.5">
                            <i class="fa-solid fa-circle-check"></i> Disponible en bodega
                        </p>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-t border-white/10 flex items-center gap-2">
                    <a href="{{ route('ventas.index', ['action' => 'pos']) }}" class="w-full py-2.5 rounded-xl text-center text-xs font-bold bg-gradient-to-r from-amber-400 to-orange-400 text-slate-950 shadow hover:brightness-105 transition-all">
                        <i class="fa-solid fa-cash-register mr-1"></i> Facturar en POS
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ============================================================== -->
    <!-- TAB 1: FORMULARIO DE CONSULTA IA                               -->
    <!-- ============================================================== -->
    <div id="iaFormSection" class="{{ request('tab') === 'historial' ? 'hidden' : '' }}">
        <div class="max-w-3xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                <div class="w-10 h-10 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Motor de Asesoría Técnica & Colorimetría</h3>
                    <p class="text-xs text-slate-400">Ingresa las características de la pared o proyecto a pintar</p>
                </div>
            </div>

            <form action="{{ route('ia.generar') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Ambiente / Habitación *</label>
                        <input type="text" name="ambiente" required placeholder="Ej: Sala principal, Fachada exterior, Cocina..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipo de Superficie *</label>
                        <select name="tipo_superficie" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="Pared estucada lisa">Pared estucada lisa (Interior)</option>
                            <option value="Revoque o pañete rústico">Revoque o pañete rústico</option>
                            <option value="Fachada en ladrillo o concreto">Fachada en ladrillo o concreto exterior</option>
                            <option value="Madera">Madera / Tableros</option>
                            <option value="Metal o rejas">Metal / Estructura metálica</option>
                            <option value="Drywall o yeso">Drywall / Yeso cartón</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Gama o Tono Deseado</label>
                        <input type="text" name="color_deseado" placeholder="Ej: Tonos tierra, Blanco marfil, Gris grafito..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Foto del Espacio / Pared (Opcional)</label>
                        <input type="file" name="foto_ambiente" accept="image/*" class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Detalles Adicionales del Proyecto</label>
                    <textarea name="descripcion_necesidad" rows="3" placeholder="Ej: La pared tiene humedad moderada, buscamos acabado mate lavable, mide aproximadamente 25 metros cuadrados..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">
                        <i class="fa-solid fa-bolt text-amber-500 mr-1"></i> Análisis instantáneo cruzado con el stock en bodega
                    </span>
                    <button type="submit" class="px-6 py-3 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 shadow-lg shadow-purple-600/25 transition-all hover:scale-[1.02]">
                        <i class="fa-solid fa-wand-magic-sparkles mr-1.5"></i> Generar Recomendación IA
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAB 2: HISTORIAL DE CONSULTAS IA                               -->
    <!-- ============================================================== -->
    <div id="iaHistorySection" class="{{ request('tab') === 'historial' ? '' : 'hidden' }}">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
            <div class="p-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Historial de Diagnósticos</h3>
                <p class="text-xs text-slate-400">Consultas técnicas ejecutadas por el equipo</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase tracking-wider text-[10px]">
                            <th class="py-3 px-4">Fecha</th>
                            <th class="py-3 px-4">Ambiente</th>
                            <th class="py-3 px-4">Tono Deseado</th>
                            <th class="py-3 px-4">Consultor</th>
                            <th class="py-3 px-4 text-right">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($historial as $h)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 font-mono text-slate-500 text-[11px]">
                                {{ $h->fecha_recomendacion ? $h->fecha_recomendacion->format('d/m/Y H:i') : 'N/A' }}
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $h->ambiente }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $h->color_deseado ?: 'Automático' }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $h->usuario->nombre_completo ?? 'Sistema' }}</td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('ia.index', ['resultado_id' => $h->id_recomendacion]) }}" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-semibold bg-purple-50 text-purple-700 hover:bg-purple-100 transition-colors">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>Ver Ficha</span>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400">No hay consultas de IA registradas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function switchIaTab(tab) {
            const formSec = document.getElementById('iaFormSection');
            const historySec = document.getElementById('iaHistorySection');
            const btnForm = document.getElementById('iaTabBtnForm');
            const btnHistory = document.getElementById('iaTabBtnHistory');

            if (tab === 'form') {
                formSec.classList.remove('hidden');
                historySec.classList.add('hidden');
                btnForm.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnForm.classList.remove('text-slate-600');
                btnHistory.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btnHistory.classList.add('text-slate-600');
            } else {
                formSec.classList.add('hidden');
                historySec.classList.remove('hidden');
                btnHistory.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnHistory.classList.remove('text-slate-600');
                btnForm.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btnForm.classList.add('text-slate-600');
            }
        }
    </script>
</x-app-layout>
