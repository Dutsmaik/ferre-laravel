<x-app-layout>
    <x-slot name="title">Asistente IA - Mostrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-blue-600 font-semibold mb-1">
                <i class="fa-solid fa-cash-register"></i>
                <span>Terminal Mostrador &middot; Asesoría Experta al Cliente</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-wand-magic-sparkles text-purple-600"></i>
                <span>Asistente IA para Clientes</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Herramienta inteligente para calcular galones, sugerir bases y recomendar herramientas al instante.</p>
        </div>

        <div class="flex items-center gap-2 bg-slate-200/80 p-1.5 rounded-2xl">
            <button type="button" id="wIaBtnForm" onclick="wSwitchIaTab('form')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all bg-white text-slate-900 shadow-sm">
                <i class="fa-solid fa-robot mr-1 text-purple-600"></i> Consulta Rápida
            </button>
            <button type="button" id="wIaBtnHist" onclick="wSwitchIaTab('history')" class="px-4 py-2 rounded-xl text-xs font-bold transition-all text-slate-600 hover:text-slate-900">
                <i class="fa-solid fa-clock-rotate-left mr-1"></i> Historial
            </button>
        </div>
    </div>

    <!-- Active Diagnosis Result Banner if Present -->
    @if(isset($resultadoActivo) && $resultadoActivo)
    @php
        $data = $resultadoActivo->resultado_decoded;
    @endphp
    <div class="mb-8 p-6 sm:p-8 rounded-3xl bg-gradient-to-br from-purple-900 via-indigo-900 to-slate-900 text-white shadow-xl relative overflow-hidden">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-6 border-b border-purple-800">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-purple-500/30 text-purple-300 border border-purple-400/30 mb-2">
                    <i class="fa-solid fa-sparkles"></i> Asesoría Lista para Mostrador
                </span>
                <h2 class="text-2xl font-black text-white">
                    Proyecto: {{ $resultadoActivo->ambiente }}
                </h2>
            </div>
            <a href="{{ route('ia.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-white/10 hover:bg-white/20 text-white transition-colors">
                <i class="fa-solid fa-rotate-left mr-1"></i> Nueva Consulta
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div class="md:col-span-2 space-y-4">
                <div class="p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15">
                    <h4 class="text-xs uppercase font-bold tracking-wider text-purple-300 mb-2">Recomendación Técnica para el Cliente</h4>
                    <p class="text-xs text-white leading-relaxed">
                        {{ $data['justificacion'] ?? 'Recomendación generada por el motor de inteligencia artificial con productos en stock.' }}
                    </p>
                </div>

                @if(!empty($data['consejos_aplicacion']))
                <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                    <h4 class="text-xs uppercase font-bold tracking-wider text-purple-300 mb-2">Instrucciones de Uso</h4>
                    <ul class="text-xs text-purple-100 space-y-1 list-disc list-inside">
                        @foreach($data['consejos_aplicacion'] as $tip)
                            <li>{{ $tip }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>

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
                        <span class="text-[10px] uppercase font-bold text-purple-300 block">Pintura en Bodega</span>
                        <p class="text-xs font-bold text-white mt-1">{{ $data['producto_principal_nombre'] ?? 'Pintura Vinilo' }}</p>
                    </div>
                </div>

                <div class="mt-5 pt-3 border-t border-white/10">
                    <a href="{{ route('ventas.index') }}" class="w-full block py-2.5 rounded-xl text-center text-xs font-black bg-gradient-to-r from-amber-400 to-orange-400 text-slate-950 shadow hover:brightness-105 transition-all">
                        <i class="fa-solid fa-cart-shopping mr-1"></i> AGREGAR AL POS & FACTURAR
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Form -->
    <div id="wIaFormSec">
        <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                <div class="w-10 h-10 rounded-2xl bg-purple-100 text-purple-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Consulta Rápida para el Cliente</h3>
                    <p class="text-xs text-slate-400">Pregúntale al cliente los siguientes datos de su proyecto</p>
                </div>
            </div>

            <form action="{{ route('ia.generar') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">¿Qué espacio va a pintar? *</label>
                        <input type="text" name="ambiente" required placeholder="Ej: Sala, Cuarto de niños, Fachada..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Superficie actual *</label>
                        <select name="tipo_superficie" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                            <option value="Pared estucada lisa">Pared estucada lisa (Interior)</option>
                            <option value="Revoque o pañete rústico">Revoque o pañete rústico</option>
                            <option value="Fachada en ladrillo o concreto">Fachada exterior</option>
                            <option value="Madera">Madera / Carpintería</option>
                            <option value="Metal o rejas">Metal / Rejas</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Color o gama deseada</label>
                        <input type="text" name="color_deseado" placeholder="Ej: Blanco hueso, Turquesa, Gris perla..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Detalles de la pared / m² aproximados</label>
                        <textarea name="descripcion_necesidad" rows="2" placeholder="Ej: Tiene una pared de unos 20 m2, quiere acabado lavable..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end">
                    <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 shadow-md shadow-purple-600/20">
                        <i class="fa-solid fa-wand-magic-sparkles mr-1.5"></i> Obtener Recomendación al Instante
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- History Tab -->
    <div id="wIaHistSec" class="hidden">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
            <div class="p-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Historial de Consultas de Asesoría</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-[10px] uppercase">
                            <th class="py-3 px-4">Fecha</th>
                            <th class="py-3 px-4">Ambiente</th>
                            <th class="py-3 px-4">Tono</th>
                            <th class="py-3 px-4 text-right">Ver</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($historial as $h)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="py-3 px-4 text-slate-500">{{ $h->fecha_recomendacion ? $h->fecha_recomendacion->format('d/m/Y H:i') : '' }}</td>
                            <td class="py-3 px-4 font-bold text-slate-900">{{ $h->ambiente }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $h->color_deseado ?: 'General' }}</td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('ia.index', ['resultado_id' => $h->id_recomendacion]) }}" class="text-purple-600 font-bold hover:underline">
                                    Ver Resultado &rarr;
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">Sin historial registrado.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function wSwitchIaTab(tab) {
            const formSec = document.getElementById('wIaFormSec');
            const histSec = document.getElementById('wIaHistSec');
            const btnF = document.getElementById('wIaBtnForm');
            const btnH = document.getElementById('wIaBtnHist');

            if (tab === 'form') {
                formSec.classList.remove('hidden');
                histSec.classList.add('hidden');
                btnF.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnF.classList.remove('text-slate-600');
                btnH.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btnH.classList.add('text-slate-600');
            } else {
                formSec.classList.add('hidden');
                histSec.classList.remove('hidden');
                btnH.classList.add('bg-white', 'text-slate-900', 'shadow-sm');
                btnH.classList.remove('text-slate-600');
                btnF.classList.remove('bg-white', 'text-slate-900', 'shadow-sm');
                btnF.classList.add('text-slate-600');
            }
        }
    </script>
</x-app-layout>
