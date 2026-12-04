<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col shadow-2xl" style="background: #14100c; border-right: 1px solid #2e231c;">
    <!-- Brand Header -->
    <div class="h-20 flex items-center px-4 gap-3 border-b" style="background: #0d0a08; border-color: #2e231c;">
        <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0 overflow-hidden shadow-md" style="background: #1f1712; border: 1.5px solid #d97706;">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
        </div>
        <div class="leading-tight overflow-hidden">
            <span class="block text-base font-extrabold tracking-wide text-white truncate">FerrePinturas</span>
            <span class="block text-[11px] font-bold tracking-wider uppercase text-amber-400">Panel Administrador</span>
        </div>
    </div>

    <!-- Navigation Menu for Admin -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 custom-scrollbar text-xs font-medium">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all group {{ request()->routeIs('dashboard*') || request()->routeIs('admin.dashboard*') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-gauge-high text-sm w-5 text-center text-sky-400"></i>
            <span>Dashboard</span>
        </a>

        <!-- Ventas y POS -->
        <div class="pt-4 pb-1 px-3 text-[10px] uppercase font-extrabold tracking-widest text-amber-400/90">Ventas & Caja</div>
        <a href="{{ route('ventas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('ventas.*') || request()->routeIs('ventas') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-cash-register text-sm w-5 text-center text-orange-400"></i>
            <span>Ventas & POS</span>
        </a>

        <!-- Inventario -->
        <div class="pt-4 pb-1 px-3 text-[10px] uppercase font-extrabold tracking-widest text-amber-400/90">Inventario</div>
        <a href="{{ route('productos.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('productos.*') || request()->routeIs('productos') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-boxes-stacked text-sm w-5 text-center text-amber-400"></i>
            <span>Productos</span>
        </a>
        <a href="{{ route('categorias.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('categorias.*') || request()->routeIs('categorias') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-tags text-sm w-5 text-center text-emerald-400"></i>
            <span>Categorías</span>
        </a>
        <a href="{{ route('movimientos.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('movimientos.*') || request()->routeIs('movimientos') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-arrows-rotate text-sm w-5 text-center text-cyan-400"></i>
            <span>Movimientos Stock</span>
        </a>

        <!-- Colorimetría & Asistente -->
        <div class="pt-4 pb-1 px-3 text-[10px] uppercase font-extrabold tracking-widest text-amber-400/90">Colorimetría & IA</div>
        <a href="{{ route('mezclas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('mezclas.*') || request()->routeIs('mezclas') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-palette text-sm w-5 text-center text-pink-400"></i>
            <span>Fórmulas de Mezclas</span>
        </a>
        <a href="{{ route('ia.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('ia.*') || request()->routeIs('ia') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-wand-magic-sparkles text-sm w-5 text-center text-purple-400"></i>
            <span>Asistente IA Espacios</span>
        </a>

        <!-- Administración -->
        <div class="pt-4 pb-1 px-3 text-[10px] uppercase font-extrabold tracking-widest text-amber-400/90">Administración</div>
        <a href="{{ route('reportes.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('reportes.*') || request()->routeIs('reportes') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-chart-pie text-sm w-5 text-center text-teal-400"></i>
            <span>Reportes & Métricas</span>
        </a>
        <a href="{{ route('usuarios.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all {{ request()->routeIs('usuarios.*') || request()->routeIs('usuarios') ? 'active-nav-item' : 'inactive-nav-item' }}">
            <i class="fa-solid fa-users-gear text-sm w-5 text-center text-indigo-400"></i>
            <span>Usuarios & Personal</span>
        </a>
    </nav>

    <!-- Footer Logout -->
    <div class="p-3 border-t" style="background: #0d0a08; border-color: #2e231c;">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-bold transition-all text-red-300 hover:text-white hover:bg-red-950/50 border border-red-900/40">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </div>
</aside>

<!-- Mobile Overlay Backdrop -->
<div id="sidebar-backdrop" class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm z-30 hidden md:hidden" onclick="toggleSidebar()"></div>

<style>
.active-nav-item {
    background: linear-gradient(135deg, #ea580c 0%, #d97706 100%) !important;
    color: #ffffff !important;
    font-weight: 800 !important;
    box-shadow: 0 4px 14px rgba(234, 88, 12, 0.4) !important;
}
.active-nav-item i {
    color: #ffffff !important;
}
.inactive-nav-item {
    color: #e2e8f0;
}
.inactive-nav-item:hover {
    background: rgba(255, 255, 255, 0.08);
    color: #ffffff;
}
</style>
