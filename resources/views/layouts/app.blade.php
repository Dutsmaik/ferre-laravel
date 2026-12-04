<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'FerrePinturas Yogurt' }} - Ferretería & Pinturas</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- FontAwesome 6 Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Alpine.js is included via Vite / Breeze or we ensure it works -->
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
            .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.2); border-radius: 9999px; }
            .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 0.4); }
        </style>
    </head>
    <body class="h-full antialiased text-slate-800 bg-slate-50">
        <div class="min-h-full">
            <!-- Sidebar (Admin or Trabajador) -->
            @if(Auth::check() && Auth::user()->isAdmin())
                @include('layouts.sidebar_admin')
            @else
                @include('layouts.sidebar_trabajador')
            @endif

            <!-- Main Content Container (offset by sidebar width on desktop) -->
            <div class="md:pl-64 flex flex-col min-h-screen">
                <!-- Navigation / Topbar -->
                @include('layouts.navigation')

                <!-- Floating Notification Toasts -->
                <div id="toastContainer" class="fixed top-5 right-5 z-[999999] flex flex-col gap-3 pointer-events-none max-w-sm w-full px-4 sm:px-0">
                    @if(session('success'))
                        <div class="toast-item pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-white border border-emerald-200 shadow-xl shadow-emerald-900/10 transition-all duration-300 transform translate-y-0 animate-fade-in" role="alert">
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0 shadow-sm">
                                <i class="fa-solid fa-circle-check text-lg"></i>
                            </div>
                            <div class="flex-1 pt-0.5">
                                <h4 class="text-xs font-bold text-slate-900">¡Acción Exitosa!</h4>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ session('success') }}</p>
                            </div>
                            <button type="button" onclick="this.closest('.toast-item').remove()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="toast-item pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-white border border-rose-200 shadow-xl shadow-rose-900/10 transition-all duration-300 transform translate-y-0 animate-fade-in" role="alert">
                            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 shadow-sm">
                                <i class="fa-solid fa-circle-xmark text-lg"></i>
                            </div>
                            <div class="flex-1 pt-0.5">
                                <h4 class="text-xs font-bold text-slate-900">Atención</h4>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ session('error') }}</p>
                            </div>
                            <button type="button" onclick="this.closest('.toast-item').remove()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="toast-item pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-white border border-amber-200 shadow-xl shadow-amber-900/10 transition-all duration-300 transform translate-y-0 animate-fade-in" role="alert">
                            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0 shadow-sm">
                                <i class="fa-solid fa-triangle-exclamation text-base"></i>
                            </div>
                            <div class="flex-1 pt-0.5">
                                <h4 class="text-xs font-bold text-slate-900">Aviso</h4>
                                <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ session('warning') }}</p>
                            </div>
                            <button type="button" onclick="this.closest('.toast-item').remove()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="toast-item pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-white border border-rose-200 shadow-xl shadow-rose-900/10 transition-all duration-300 transform translate-y-0" role="alert">
                            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center flex-shrink-0 shadow-sm">
                                <i class="fa-solid fa-triangle-exclamation text-base"></i>
                            </div>
                            <div class="flex-1 pt-0.5">
                                <h4 class="text-xs font-bold text-slate-900">Corrige los campos:</h4>
                                <ul class="text-[11px] text-slate-600 mt-1 list-disc list-inside space-y-0.5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" onclick="this.closest('.toast-item').remove()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Page Header (Optional) -->
                @isset($header)
                    <div class="bg-white border-b border-slate-200 py-5 px-4 sm:px-6 lg:px-8">
                        <div class="max-w-7xl mx-auto">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                <!-- Main Slot -->
                <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    {{ $slot }}
                </main>

                <!-- Footer -->
                <footer class="mt-auto border-t border-slate-200 bg-white py-4 px-4 sm:px-6 text-center text-xs text-slate-500">
                    <p>FerrePinturas Yogurt &copy; {{ date('Y') }} &middot; Desarrollado con Laravel y TailwindCSS</p>
                </footer>
            </div>
        </div>

        <!-- Global Custom Confirmation Modal -->
        <div id="globalConfirmModal" class="fixed inset-0 z-[99999] hidden flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm transition-all duration-300">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-sm w-full overflow-hidden" style="animation: bounceIn 0.35s ease-out;">
                <div id="globalConfirmHeader" class="p-6 text-center" style="background: linear-gradient(135deg, #991b1b, #dc2626);">
                    <div class="w-16 h-16 rounded-2xl bg-white/20 flex items-center justify-center mx-auto mb-3 shadow-inner">
                        <i id="globalConfirmIcon" class="fa-solid fa-trash-can text-3xl text-white"></i>
                    </div>
                    <h3 id="globalConfirmTitle" class="text-xl font-black text-white">¿Confirmar Acción?</h3>
                    <p id="globalConfirmSubtitle" class="text-xs text-red-100 mt-1">Por favor verifica antes de continuar</p>
                </div>
                <div class="p-6 text-center">
                    <p class="text-xs text-slate-500 mb-1" id="globalConfirmPrompt">Estás a punto de eliminar:</p>
                    <p id="globalConfirmItemName" class="text-sm font-extrabold text-slate-900 mb-3 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 line-clamp-2">&mdash;</p>
                    <p id="globalConfirmWarning" class="text-[11px] text-slate-400">Esta acción no se puede deshacer.</p>
                </div>
                <div class="p-4 border-t border-slate-100 bg-slate-50/70 flex items-center gap-2">
                    <button type="button" onclick="closeGlobalConfirmModal()" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 transition-all">
                        Cancelar
                    </button>
                    <button type="button" id="globalConfirmBtnOk" class="flex-1 py-2.5 px-4 rounded-xl text-xs font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 shadow-md shadow-red-600/30 transition-all flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-check text-xs"></i>
                        <span id="globalConfirmBtnOkText">Sí, Eliminar</span>
                    </button>
                </div>
            </div>
        </div>

        <script>
            let pendingFormToSubmit = null;
            let pendingConfirmCallback = null;

            function closeGlobalConfirmModal() {
                const modal = document.getElementById('globalConfirmModal');
                if (modal) modal.classList.add('hidden');
                pendingFormToSubmit = null;
                pendingConfirmCallback = null;
            }

            function showConfirmDelete(event, form, itemName, options = {}) {
                if (event) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                pendingFormToSubmit = form;
                
                document.getElementById('globalConfirmTitle').textContent = options.title || '¿Eliminar Elemento?';
                document.getElementById('globalConfirmSubtitle').textContent = options.subtitle || 'Esta acción modificará la base de datos';
                document.getElementById('globalConfirmPrompt').textContent = options.prompt || 'Estás a punto de eliminar:';
                document.getElementById('globalConfirmItemName').textContent = itemName || 'Este elemento';
                document.getElementById('globalConfirmWarning').textContent = options.warning || 'Si el elemento tiene transacciones asociadas, se protegerá el historial.';
                document.getElementById('globalConfirmBtnOkText').textContent = options.btnText || 'Sí, Eliminar';
                
                const icon = document.getElementById('globalConfirmIcon');
                icon.className = options.icon || 'fa-solid fa-trash-can text-3xl text-white';

                const header = document.getElementById('globalConfirmHeader');
                header.style.background = options.headerGradient || 'linear-gradient(135deg, #991b1b, #dc2626)';

                const btnOk = document.getElementById('globalConfirmBtnOk');
                btnOk.onclick = function() {
                    if (pendingFormToSubmit) {
                        pendingFormToSubmit.submit();
                    } else if (pendingConfirmCallback) {
                        pendingConfirmCallback();
                    }
                    closeGlobalConfirmModal();
                };

                document.getElementById('globalConfirmModal').classList.remove('hidden');
                return false;
            }

            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar');
                const backdrop = document.getElementById('sidebar-backdrop');
                if (sidebar) {
                    sidebar.classList.toggle('-translate-x-full');
                }
                if (backdrop) {
                    backdrop.classList.toggle('hidden');
                }
            }

            // Función global para mostrar Toasts dinámicamente
            window.showToast = function(message, type = 'success') {
                const container = document.getElementById('toastContainer');
                if (!container) return;

                const isSuccess = type === 'success';
                const isWarning = type === 'warning';
                const borderColor = isSuccess ? 'border-emerald-200' : (isWarning ? 'border-amber-200' : 'border-rose-200');
                const bgColor = isSuccess ? 'bg-emerald-100 text-emerald-600' : (isWarning ? 'bg-amber-100 text-amber-600' : 'bg-rose-100 text-rose-600');
                const icon = isSuccess ? 'fa-circle-check text-lg' : (isWarning ? 'fa-triangle-exclamation text-base' : 'fa-circle-xmark text-lg');
                const title = isSuccess ? '¡Acción Exitosa!' : (isWarning ? 'Aviso' : 'Atención');

                const toast = document.createElement('div');
                toast.className = `toast-item pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-white ${borderColor} border shadow-xl transition-all duration-300 transform translate-y-0`;
                toast.setAttribute('role', 'alert');
                toast.innerHTML = `
                    <div class="w-9 h-9 rounded-xl ${bgColor} flex items-center justify-center flex-shrink-0 shadow-sm">
                        <i class="fa-solid ${icon}"></i>
                    </div>
                    <div class="flex-1 pt-0.5">
                        <h4 class="text-xs font-bold text-slate-900">${title}</h4>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">${message}</p>
                    </div>
                    <button type="button" onclick="this.closest('.toast-item').remove()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                `;
                container.appendChild(toast);

                setTimeout(() => {
                    toast.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-10px)';
                    setTimeout(() => toast.remove(), 500);
                }, 4500);
            };

            // Auto-dismiss alert banners after 4.5 seconds
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    const alerts = document.querySelectorAll('.toast-item');
                    alerts.forEach(al => {
                        al.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                        al.style.opacity = '0';
                        al.style.transform = 'translateY(-10px)';
                        setTimeout(() => al.remove(), 500);
                    });
                }, 4500);
            });
        </script>
    </body>
</html>
