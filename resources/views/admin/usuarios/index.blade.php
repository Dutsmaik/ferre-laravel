<x-app-layout>
    <x-slot name="title">Gestión de Usuarios - Administrador</x-slot>

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs text-amber-600 font-semibold mb-1">
                <i class="fa-solid fa-shield-halved"></i>
                <span>Módulo de Administración &middot; Seguridad & Accesos</span>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="fa-solid fa-users-gear text-amber-600"></i>
                <span>Usuarios del Sistema</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Gestión de credenciales, roles (Administrador / Trabajador) y estados de acceso.</p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="openCreateUserModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <i class="fa-solid fa-user-plus"></i>
                <span>Nuevo Usuario</span>
            </button>
        </div>
    </div>

    <!-- Filters Strip -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('usuarios.index') }}" class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            <div class="sm:col-span-2 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, correo o teléfono..." class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
            </div>

            <div>
                <select name="id_rol" class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    <option value="">Todos los Roles</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id_rol }}" {{ request('id_rol') == $r->id_rol ? 'selected' : '' }}>
                            {{ $r->nombre_rol }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow transition-colors">
                    Filtrar
                </button>
                @if(request()->hasAny(['search', 'id_rol', 'estado']))
                    <a href="{{ route('usuarios.index') }}" class="p-2.5 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors" title="Limpiar">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                        <th class="py-3.5 px-4">Usuario</th>
                        <th class="py-3.5 px-4">Correo Electrónico</th>
                        <th class="py-3.5 px-4">Rol / Permisos</th>
                        <th class="py-3.5 px-4">Teléfono</th>
                        <th class="py-3.5 px-4 text-center">Estado</th>
                        <th class="py-3.5 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($usuarios as $u)
                    @php
                        $uJson = json_encode([
                            'id_usuario' => $u->id_usuario,
                            'nombre_completo' => $u->nombre_completo,
                            'correo' => $u->correo,
                            'id_rol' => $u->id_rol,
                            'rol_nombre' => $u->rol->nombre_rol ?? 'Usuario',
                            'telefono' => $u->telefono,
                            'direccion' => $u->direccion,
                            'estado' => $u->estado,
                            'fecha_creacion' => $u->fecha_creacion ? $u->fecha_creacion->format('d/m/Y') : 'N/A',
                        ]);
                    @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-tr {{ $u->isAdmin() ? 'from-amber-600 to-orange-500' : 'from-blue-600 to-indigo-500' }} text-white flex items-center justify-center font-bold text-xs shadow-sm flex-shrink-0">
                                    {{ strtoupper(substr($u->nombre_completo, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900">{{ $u->nombre_completo }}</p>
                                    <p class="text-[10px] text-slate-400 font-mono">ID #{{ $u->id_usuario }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="py-3.5 px-4 font-mono text-slate-600">
                            {{ $u->correo }}
                        </td>

                        <td class="py-3.5 px-4">
                            @if($u->isAdmin())
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <i class="fa-solid fa-shield-halved mr-1"></i> Administrador
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    <i class="fa-solid fa-user-tie mr-1"></i> Trabajador
                                </span>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 text-slate-600 font-mono">
                            {{ $u->telefono ?: 'Sin teléfono' }}
                        </td>

                        <td class="py-3.5 px-4 text-center">
                            <form action="{{ route('usuarios.toggle', $u->id_usuario) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold transition-colors {{ $u->estado ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-rose-100 text-rose-800 hover:bg-rose-200' }}">
                                    <i class="fa-solid {{ $u->estado ? 'fa-check' : 'fa-xmark' }}"></i>
                                    <span>{{ $u->estado ? 'Activo' : 'Inactivo' }}</span>
                                </button>
                            </form>
                        </td>

                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" onclick="openShowUserModal({{ $uJson }})" class="p-1.5 rounded-lg text-slate-600 hover:text-amber-600 hover:bg-amber-50 transition-colors" title="Ver Detalles">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </button>
                                <button type="button" onclick="openEditUserModal({{ $uJson }})" class="p-1.5 rounded-lg text-slate-600 hover:text-blue-600 hover:bg-blue-50 transition-colors" title="Editar">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </button>
                                @if($u->id_usuario !== auth()->user()->id_usuario)
                                <form action="{{ route('usuarios.destroy', $u->id_usuario) }}" method="POST" class="inline" onsubmit="return showConfirmDelete(event, this, '{{ addslashes($u->nombre_completo) }}', { title: '¿Eliminar Usuario?', subtitle: 'Gestión de Personal', prompt: 'Estás a punto de eliminar al usuario:', warning: 'Esta acción removerá el acceso de este usuario.', btnText: 'Sí, Eliminar' })">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Eliminar Usuario">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400">No hay usuarios registrados.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($usuarios->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $usuarios->links() }}
        </div>
        @endif
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 1: CREAR USUARIO                                         -->
    <!-- ============================================================== -->
    <div id="modalCreateUser" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-lg w-full p-6 sm:p-8 my-8 relative">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Registrar Nuevo Usuario</h3>
                        <p class="text-xs text-slate-400">Crear credenciales de acceso para el personal</p>
                    </div>
                </div>
                <button type="button" onclick="closeCreateUserModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('usuarios.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre Completo *</label>
                    <input type="text" name="nombre_completo" required placeholder="Ej: Carlos Alberto Gómez" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Correo Electrónico *</label>
                        <input type="email" name="correo" required placeholder="carlos@gmail.com" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rol en el Sistema *</label>
                        <select name="id_rol" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                            @foreach($roles as $r)
                                <option value="{{ $r->id_rol }}">{{ $r->nombre_rol }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Contraseña de Acceso *</label>
                        <input type="password" name="password" required minlength="6" placeholder="Mínimo 6 caracteres" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Teléfono</label>
                        <input type="text" name="telefono" placeholder="300 000 0000" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Dirección (Opcional)</label>
                    <input type="text" name="direccion" placeholder="Calle / Barrio" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeCreateUserModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-md shadow-orange-600/20">
                        Guardar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 2: EDITAR USUARIO                                        -->
    <!-- ============================================================== -->
    <div id="modalEditUser" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-lg w-full p-6 sm:p-8 my-8 relative">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-user-pen"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Editar Usuario</h3>
                        <p class="text-xs text-slate-400">Actualizar datos de cuenta y rol</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditUserModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form id="formEditUser" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nombre Completo *</label>
                    <input type="text" id="eu_nombre" name="nombre_completo" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Correo Electrónico *</label>
                        <input type="email" id="eu_correo" name="correo" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Rol *</label>
                        <select id="eu_rol" name="id_rol" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach($roles as $r)
                                <option value="{{ $r->id_rol }}">{{ $r->nombre_rol }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nueva Contraseña (Opcional)</label>
                        <input type="password" name="password" minlength="6" placeholder="Dejar en blanco para no cambiar" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estado</label>
                        <select id="eu_estado" name="estado" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Teléfono</label>
                    <input type="text" id="eu_telefono" name="telefono" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-500 shadow-md shadow-blue-600/20">
                        Actualizar Usuario
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 3: VER DETALLES DE USUARIO                               -->
    <!-- ============================================================== -->
    <div id="modalShowUser" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm hidden overflow-y-auto">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-md w-full p-6 my-8 relative">
            <div class="text-center pb-4 border-b border-slate-100">
                <div class="w-16 h-16 rounded-full bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center font-bold text-xl mx-auto shadow-md mb-2">
                    <span id="su_avatar">U</span>
                </div>
                <h3 id="su_nombre" class="text-base font-extrabold text-slate-900">Nombre</h3>
                <p id="su_correo" class="text-xs text-slate-500 font-mono">correo@ejemplo.com</p>
                <div class="mt-2" id="su_rol_badge"></div>
            </div>

            <div class="mt-4 space-y-3">
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400 font-bold uppercase text-[10px]">Teléfono</span>
                    <span id="su_telefono" class="font-bold text-slate-800">---</span>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 flex items-center justify-between text-xs">
                    <span class="text-slate-400 font-bold uppercase text-[10px]">Fecha de Ingreso</span>
                    <span id="su_fecha" class="font-bold text-slate-800">---</span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end mt-5">
                <button type="button" onclick="closeShowUserModal()" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        function openCreateUserModal() {
            document.getElementById('modalCreateUser').classList.remove('hidden');
        }
        function closeCreateUserModal() {
            document.getElementById('modalCreateUser').classList.add('hidden');
        }

        function openEditUserModal(u) {
            document.getElementById('formEditUser').action = '/usuarios/' + u.id_usuario;
            document.getElementById('eu_nombre').value = u.nombre_completo || '';
            document.getElementById('eu_correo').value = u.correo || '';
            document.getElementById('eu_rol').value = u.id_rol;
            document.getElementById('eu_estado').value = u.estado ? '1' : '0';
            document.getElementById('eu_telefono').value = u.telefono || '';
            document.getElementById('modalEditUser').classList.remove('hidden');
        }
        function closeEditUserModal() {
            document.getElementById('modalEditUser').classList.add('hidden');
        }

        function openShowUserModal(u) {
            document.getElementById('su_avatar').textContent = (u.nombre_completo || 'U').charAt(0).toUpperCase();
            document.getElementById('su_nombre').textContent = u.nombre_completo;
            document.getElementById('su_correo').textContent = u.correo;
            document.getElementById('su_telefono').textContent = u.telefono || 'Sin teléfono';
            document.getElementById('su_fecha').textContent = u.fecha_creacion || 'N/A';

            const badge = document.getElementById('su_rol_badge');
            if (u.id_rol == 1) {
                badge.innerHTML = '<span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">Administrador</span>';
            } else {
                badge.innerHTML = '<span class="px-2.5 py-0.5 rounded text-[11px] font-bold bg-blue-100 text-blue-800">Trabajador de Mostrador</span>';
            }

            document.getElementById('modalShowUser').classList.remove('hidden');
        }
        function closeShowUserModal() {
            document.getElementById('modalShowUser').classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('action') === 'create') {
                openCreateUserModal();
            }
        });
    </script>
</x-app-layout>
