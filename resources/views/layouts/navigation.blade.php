<header class="h-16 bg-white border-b border-slate-200 sticky top-0 z-20 flex items-center justify-between px-4 sm:px-6 shadow-sm">
    <!-- Left: Hamburger button for mobile & Breadcrumbs -->
    <div class="flex items-center gap-3">
        <button type="button" onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none">
            <i class="fa-solid fa-bars text-lg"></i>
        </button>

        <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500">
            <span class="font-medium text-slate-700">FerrePinturas</span>
            <i class="fa-solid fa-chevron-right text-[10px] text-slate-400"></i>
            <span class="text-amber-600 font-semibold">Sistema de Gestión</span>
        </div>
    </div>

    <!-- Right: Quick Action & User Profile Dropdown -->
    <div class="flex items-center gap-3">
        <!-- Quick POS Button -->
        <a href="{{ route('ventas.create') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-500 hover:to-amber-500 shadow-sm shadow-orange-600/20 transition-all hover:scale-[1.02] active:scale-[0.98]">
            <i class="fa-solid fa-cart-shopping"></i>
            <span class="hidden sm:inline">Punto de Venta</span>
        </a>

        <!-- AI Assistant Shortcut -->
        <a href="{{ route('ia.index') }}" title="Asistente de Colorimetría IA" class="p-2 rounded-lg text-purple-600 hover:bg-purple-50 transition-colors">
            <i class="fa-solid fa-wand-magic-sparkles text-sm"></i>
        </a>

        <!-- User Dropdown Trigger -->
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2.5 p-1.5 rounded-lg hover:bg-slate-100 transition-colors focus:outline-none">
                <div class="w-8 h-8 rounded-full bg-slate-900 text-amber-400 font-bold text-xs flex items-center justify-center border border-slate-700">
                    {{ strtoupper(substr(Auth::user()->nombre_completo ?? 'U', 0, 1)) }}
                </div>
                <div class="hidden md:block text-left text-xs leading-tight">
                    <p class="font-semibold text-slate-800">{{ Auth::user()->nombre_completo }}</p>
                    <p class="text-[10px] text-slate-500">{{ Auth::user()->role_name }}</p>
                </div>
                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
            </button>

            <!-- Dropdown Menu -->
            <div x-show="open" @click.outside="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="absolute right-0 mt-2 w-56 rounded-xl bg-white shadow-xl border border-slate-200 py-1.5 text-xs text-slate-700 z-50" style="display: none;">
                <div class="px-4 py-2 border-b border-slate-100">
                    <p class="font-semibold text-slate-900">{{ Auth::user()->nombre_completo }}</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ Auth::user()->correo }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 hover:bg-slate-50 text-slate-700">
                    <i class="fa-solid fa-user-pen text-slate-400 w-4 text-center"></i>
                    <span>Mi Perfil</span>
                </a>
                <div class="border-t border-slate-100 my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 hover:bg-rose-50 text-rose-600 font-medium text-left">
                        <i class="fa-solid fa-arrow-right-from-bracket text-rose-500 w-4 text-center"></i>
                        <span>Cerrar Sesión</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
