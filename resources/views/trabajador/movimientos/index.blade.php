<x-app-layout>
    <x-slot name="title">Consulta de Movimientos - Mostrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-blue-600 font-semibold mb-1">
                <i class="fa-solid fa-cash-register"></i>
                <span>Terminal Mostrador &middot; Consulta de Kardex</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-arrows-rotate text-blue-600"></i>
                <span>Movimientos de Stock</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Consulta los registros de ingresos, salidas y ventas recientes para validar existencias.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('productos.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-sm transition-colors">
                <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                <span>Consultar Existencias</span>
            </a>
        </div>
    </div>

    <!-- Filters Strip -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('movimientos.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por motivo o producto..." class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <select name="id_producto" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Filtrar Producto...</option>
                    @foreach($productos as $p)
                        <option value="{{ $p->id_producto }}" {{ request('id_producto') == $p->id_producto ? 'selected' : '' }}>
                            {{ $p->nombre_producto }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select name="tipo_movimiento" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Todos los Tipos</option>
                    <option value="entrada" {{ request('tipo_movimiento') === 'entrada' ? 'selected' : '' }}>Entradas (+)</option>
                    <option value="salida" {{ request('tipo_movimiento') === 'salida' ? 'selected' : '' }}>Salidas (-)</option>
                    <option value="ajuste" {{ request('tipo_movimiento') === 'ajuste' ? 'selected' : '' }}>Ajustes (=)</option>
                </select>
            </div>

            <div>
                <input type="date" name="fecha_desde" value="{{ request('fecha_desde') }}" title="Fecha Desde" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    Filtrar
                </button>
                @if(request()->hasAny(['search', 'tipo_movimiento', 'fecha_desde', 'id_producto']))
                    <a href="{{ route('movimientos.index') }}" class="p-2.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors" title="Limpiar">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-3.5 px-4">Fecha y Hora</th>
                        <th class="py-3.5 px-4">Producto</th>
                        <th class="py-3.5 px-4 text-center">Tipo</th>
                        <th class="py-3.5 px-4 text-right">Cantidad</th>
                        <th class="py-3.5 px-4 text-right">Stock Resultante</th>
                        <th class="py-3.5 px-4">Motivo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movimientos as $m)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-4 text-slate-500 font-mono text-[11px]">
                            {{ $m->fecha_movimiento ? $m->fecha_movimiento->format('d/m/Y H:i') : 'N/A' }}
                        </td>
                        <td class="py-3 px-4 font-semibold text-slate-900">
                            {{ $m->producto->nombre_producto ?? 'Producto #'.$m->id_producto }}
                            <span class="block text-[10px] text-slate-400 font-mono">{{ $m->producto->codigo_producto ?? '' }}</span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($m->tipo_movimiento === 'entrada')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-arrow-down"></i> Entrada
                                </span>
                            @elseif($m->tipo_movimiento === 'salida')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                    <i class="fa-solid fa-arrow-up"></i> Salida
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800">
                                    <i class="fa-solid fa-sliders"></i> Ajuste
                                </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right font-black text-sm {{ $m->tipo_movimiento === 'entrada' ? 'text-emerald-700' : 'text-slate-900' }}">
                            {{ $m->tipo_movimiento === 'entrada' ? '+' : '-' }}{{ $m->cantidad }}
                        </td>
                        <td class="py-3 px-4 text-right font-bold text-slate-900 font-mono">
                            {{ $m->stock_nuevo }}
                        </td>
                        <td class="py-3 px-4 text-slate-700">
                            <span class="font-medium">{{ $m->motivo ?: 'Sin motivo' }}</span>
                            @if($m->proveedor)
                                <span class="block text-[10px] text-indigo-700 font-bold mt-0.5"><i class="fa-solid fa-truck-field mr-1 text-[9px]"></i>Proveedor: {{ $m->proveedor }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400">
                            <i class="fa-solid fa-arrows-rotate text-3xl mb-2 text-slate-300"></i>
                            <p class="font-medium">No hay movimientos registrados.</p>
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
</x-app-layout>
