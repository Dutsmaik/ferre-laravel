<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ferrepinturas Yogurt | Sistema de Gestión Comercial</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-[#fbf9f5] text-[#24170d] min-h-screen flex flex-col justify-between">

    <!-- Top Navigation Header -->
    <header class="bg-[#1e140d] text-white sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <!-- Circular Logo Emblem -->
                <div class="w-12 h-12 rounded-xl bg-[#2b1a10] border border-[#d99026] flex items-center justify-center p-1 shadow-inner transition-transform group-hover:scale-105 overflow-hidden">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <span class="text-[#fbbf24] font-extrabold tracking-wider text-base sm:text-lg uppercase">
                    FERREPINTURAS <span class="text-white">YOGURT</span>
                </span>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-[#d6cbc0]">
                <a href="{{ url('/') }}" class="hover:text-[#fbbf24] transition-colors">Inicio</a>
                <a href="#modulos" class="hover:text-[#fbbf24] transition-colors">Módulos</a>
                <a href="#simulador" class="hover:text-[#fbbf24] transition-colors">Fórmulas</a>
                <a href="#contacto" class="hover:text-[#fbbf24] transition-colors">Nosotros</a>
            </nav>

            <!-- Auth Action Button -->
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#2b1b11] text-[#fbbf24] border border-[#d99026]/70 hover:bg-[#382315] hover:border-[#fbbf24] transition-all text-xs sm:text-sm font-bold shadow-sm">
                            <svg class="w-4 h-4 text-[#fbbf24]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Panel de Control
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-[#27180f] text-[#fbbf24] border border-[#71502b] hover:bg-[#342013] hover:border-[#fbbf24] transition-all text-xs sm:text-sm font-bold shadow-sm">
                            <svg class="w-4 h-4 text-[#fbbf24]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            Acceder al Sistema
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <main class="hero-glow flex-grow">
        <!-- Hero Section -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-16 lg:pt-20 lg:pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Column: Copy & Actions -->
                <div class="lg:col-span-7 space-y-6">
                    <!-- Pill Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#1b120c] text-[#fbbf24] text-xs font-bold tracking-wider uppercase shadow-sm">
                        <svg class="w-3.5 h-3.5 fill-current text-[#fbbf24]" viewBox="0 0 24 24">
                            <path d="M13 2L3 14h7v8l10-12h-7z" />
                        </svg>
                        VERSIÓN 1.0 PROFESIONAL
                    </div>

                    <!-- Main Headline -->
                    <h1 class="text-4xl sm:text-5xl lg:text-[3.25rem] font-extrabold text-[#22160d] tracking-tight leading-[1.15]">
                        Control total en Pinturas &amp; <span class="gold-underline">Ferretería</span>
                    </h1>

                    <!-- Description Text -->
                    <p class="text-base sm:text-lg text-[#746658] leading-relaxed max-w-xl">
                        Sistema integral para la gestión ágil de inventarios, facturación de ventas y mezcla exacta de fórmulas de color. Diseñado exclusivamente para optimizar Ferrepinturas Yogurt.
                    </p>

                    <!-- CTA Action Buttons -->
                    <div class="flex flex-wrap items-center gap-4 pt-3">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#1b120c] text-white hover:bg-[#2b1c11] hover:text-[#fbbf24] transition-all font-bold text-sm shadow-md group">
                                    <svg class="w-4 h-4 text-[#fbbf24]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                    </svg>
                                    Ir al Panel de Control
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#1b120c] text-white hover:bg-[#2b1c11] hover:text-[#fbbf24] transition-all font-bold text-sm shadow-md group">
                                    <svg class="w-4 h-4 text-[#fbbf24]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                    </svg>
                                    Iniciar Sesión
                                </a>
                            @endauth
                        @endif

                        <a href="#modulos" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white border border-[#d8cdbf] text-[#24170d] hover:bg-[#f5efe6] transition-all font-semibold text-sm shadow-sm">
                            <svg class="w-4 h-4 text-[#746658]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke-width="2"></circle>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16v-4m0-4h.01"></path>
                            </svg>
                            Explorar Módulos
                        </a>
                    </div>
                </div>

                <!-- Right Column: Floating Brand Card -->
                <div class="lg:col-span-5 flex justify-center lg:justify-end">
                    <div class="w-full max-w-sm bg-white rounded-3xl p-8 border border-[#ece3d5] shadow-xl shadow-stone-200/50 flex flex-col items-center text-center relative overflow-hidden">
                        
                        <!-- Circular Seal Emblem Graphic -->
                        <div class="w-52 h-52 my-3 relative flex items-center justify-center">
                            <img src="{{ asset('img/logo.png') }}" alt="FerrePinturas Yogurt" class="w-full h-full object-contain drop-shadow-xl hover:scale-105 transition-transform duration-300">
                        </div>

                        <!-- Status pill below logo -->
                        <div class="mt-4 inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#eaf8ef] border border-[#bbf7d0] text-[#166534] text-xs font-semibold">
                            <span class="w-2 h-2 rounded-full bg-[#22c55e] animate-pulse"></span>
                            Servidor Seguro
                            <span class="text-[#15803d] font-bold underline decoration-1 underline-offset-2">En línea</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Stats Row Cards -->
            <div class="mt-14 lg:mt-20 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <!-- Stat 1 -->
                <div class="bg-white rounded-2xl p-6 border border-[#ece3d5] shadow-sm text-center flex flex-col justify-center items-center">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#22160d] tracking-tight">100%</span>
                    <span class="mt-2 text-xs sm:text-[13px] font-bold text-[#827466] tracking-wider uppercase">PRECISIÓN DE FÓRMULAS</span>
                </div>

                <!-- Stat 2 -->
                <div class="bg-white rounded-2xl p-6 border border-[#ece3d5] shadow-sm text-center flex flex-col justify-center items-center">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#22160d] tracking-tight">Real-Time</span>
                    <span class="mt-2 text-xs sm:text-[13px] font-bold text-[#827466] tracking-wider uppercase">SINCRONIZACIÓN INVENTARIO</span>
                </div>

                <!-- Stat 3 -->
                <div class="bg-white rounded-2xl p-6 border border-[#ece3d5] shadow-sm text-center flex flex-col justify-center items-center">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#22160d] tracking-tight">+5,000</span>
                    <span class="mt-2 text-xs sm:text-[13px] font-bold text-[#827466] tracking-wider uppercase">PRODUCTOS REGISTRADOS</span>
                </div>

                <!-- Stat 4 -->
                <div class="bg-white rounded-2xl p-6 border border-[#ece3d5] shadow-sm text-center flex flex-col justify-center items-center">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#22160d] tracking-tight">Multi-User</span>
                    <span class="mt-2 text-xs sm:text-[13px] font-bold text-[#827466] tracking-wider uppercase">PERMISOS DE TRABAJADORES Y ADMIN</span>
                </div>
            </div>
        </section>

        <!-- System Modules Section -->
        <section id="modulos" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 border-t border-[#eee5d8]/70">
            <!-- Section Title & Subtitle -->
            <div class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#22160d] tracking-tight">
                    Módulos del Sistema
                </h2>
                <p class="mt-3 text-[#746658] text-sm sm:text-base leading-relaxed">
                    Descubre los componentes y herramientas diseñadas para optimizar la operación y administración del negocio.
                </p>
            </div>

            <!-- 3x3 Grid of Module Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                
                <!-- Card 1: Dashboard -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-4a1 1 0 011-1h4a1 1 0 011 1v8a1 1 0 01-1 1h-4a1 1 0 01-1-1v-8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Dashboard</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Visualiza un resumen general del sistema con indicadores clave, productos en stock, ventas recientes y alertas importantes. Disponible para administradora y trabajadora según su permiso.
                    </p>
                </div>

                <!-- Card 2: Nueva Venta -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Nueva Venta</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Registra ventas de forma rápida y eficiente, seleccionando productos, cantidades y generando el comprobante correspondiente.
                    </p>
                </div>

                <!-- Card 3: Inventario -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Inventario</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Administra todos los productos del negocio, controla existencias, precios, categorías y niveles mínimos de stock.
                    </p>
                </div>

                <!-- Card 4: Mezclas de Pintura -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a1 1 0 01.832.445l4.94 7.41A6 6 0 114.228 9.855l4.94-7.41A1 1 0 0110 2zm0 4.236L7.172 10.5a4 4 0 105.656 0L10 6.236z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Mezclas de Pintura</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Gestiona la creación y registro de mezclas de pintura, permitiendo controlar fórmulas, colores y materiales utilizados.
                    </p>
                </div>

                <!-- Card 5: Historial de Ventas -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Historial de Ventas</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Consulta todas las ventas realizadas, con filtros por fecha, cliente o producto para facilitar el seguimiento de operaciones.
                    </p>
                </div>

                <!-- Card 6: Categorías -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Categorías</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Organiza los productos en categorías para mejorar la gestión, búsqueda y clasificación del inventario.
                    </p>
                </div>

                <!-- Card 7: Movimientos de Stock -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Movimientos de Stock</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Registra entradas, salidas y ajustes de inventario, manteniendo un control detallado de cada movimiento realizado.
                    </p>
                </div>

                <!-- Card 8: Reportes -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Reportes</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Genera informes detallados sobre ventas, inventario, productos más vendidos, stock bajo y rendimiento del negocio.
                    </p>
                </div>

                <!-- Card 9: Gestión de Cuentas -->
                <div class="module-card bg-white rounded-2xl p-7 border border-[#ece3d5] shadow-sm flex flex-col items-start">
                    <div class="w-11 h-11 rounded-xl bg-[#f7f2ea] flex items-center justify-center text-[#24170d] mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#22160d] mb-2">Gestión de Cuentas</h3>
                    <p class="text-sm text-[#746658] leading-relaxed">
                        Administra usuarios, roles y permisos del sistema, garantizando un acceso seguro y controlado para cada miembro del equipo.
                    </p>
                </div>

            </div>
        </section>

        <!-- Interactive Color Simulator Section -->
        <section id="simulador" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 border-t border-[#eee5d8]/70">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Details & Palette Swatches -->
                <div class="lg:col-span-6 space-y-6">
                    <!-- Pill Badge -->
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#1b120c] text-[#fbbf24] text-xs font-bold tracking-wider uppercase shadow-sm">
                        <svg class="w-3.5 h-3.5 fill-current text-[#fbbf24]" viewBox="0 0 24 24">
                            <path d="M13 2L3 14h7v8l10-12h-7z" />
                        </svg>
                        MEZCLADOR INTERACTIVO
                    </div>

                    <!-- Section Title -->
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#22160d] tracking-tight">
                        Simulador de Color Premium
                    </h2>

                    <!-- Explanation -->
                    <p class="text-base text-[#746658] leading-relaxed">
                        El sistema incluye un catálogo interactivo con registro de tonos. Selecciona un color a continuación para previsualizar cómo se mezcla y se prepara en tiempo real para el cliente final.
                    </p>

                    <!-- Swatch Selection Bar -->
                    <div class="pt-2">
                        <div class="text-xs font-bold text-[#22160d] tracking-wider uppercase mb-4">
                            TONOS DE TENDENCIA:
                        </div>
                        <div class="flex items-center gap-3.5 flex-wrap" id="swatchContainer">
                            <!-- Swatches rendered here by JS -->
                        </div>
                    </div>
                </div>

                <!-- Right Card: Live Paint Can Preview -->
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#ece3d5] shadow-lg shadow-stone-200/50 flex flex-col sm:flex-row items-center gap-6 sm:gap-8">
                        
                        <!-- Paint Bucket / Can SVG Illustration -->
                        <div class="w-36 h-44 sm:w-44 sm:h-48 flex-shrink-0 relative flex items-center justify-center">
                            <svg viewBox="0 0 160 190" class="w-full h-full drop-shadow-sm">
                                <!-- Bucket handle wire -->
                                <path d="M 30 75 C 30 25, 130 25, 130 75" fill="none" stroke="#8a7968" stroke-width="3" stroke-linecap="round" />
                                
                                <!-- Top Rim / Lid -->
                                <ellipse cx="80" cy="55" rx="46" ry="10" fill="#ded5c8" stroke="#24170d" stroke-width="2.5" />
                                <ellipse cx="80" cy="53" rx="42" ry="7.5" fill="#f4efe8" />
                                
                                <!-- Bucket Base Body -->
                                <path d="M 34 55 L 42 165 C 42 173, 118 173, 118 165 L 126 55 Z" fill="#ffffff" stroke="#24170d" stroke-width="2.5" />
                                
                                <!-- Bucket label "YOGURT PAINT" -->
                                <rect x="42" y="66" width="76" height="26" fill="#f9f7f4" stroke="#e8dfd2" stroke-width="1" rx="2" />
                                <text x="80" y="83" fill="#24170d" font-size="8.5" font-weight="800" text-anchor="middle" letter-spacing="1">YOGURT PAINT</text>
                                
                                <!-- Paint Fill Level (colored) -->
                                <path id="paintLiquid" class="paint-can-liquid" d="M 40 102 Q 80 106 120 102 L 118 165 C 118 173, 42 173, 42 165 Z" fill="#f97316" stroke="#24170d" stroke-width="2" />
                                
                                <!-- Gloss / reflection highlight -->
                                <path d="M 47 106 L 49 158" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" opacity="0.45" />
                            </svg>
                        </div>

                        <!-- Color Specs / Formula Info -->
                        <div class="flex-grow space-y-3 text-center sm:text-left">
                            <h3 id="colorTitle" class="text-2xl font-extrabold text-[#22160d] tracking-tight">
                                Naranja Yogurt
                            </h3>
                            <div class="text-xs text-[#746658] font-mono">
                                Fórmula ID: <span id="formulaId" class="font-bold text-[#22160d]">F-ORANGE-99</span>
                            </div>

                            <!-- Specs Pills -->
                            <div class="flex flex-wrap gap-2 justify-center sm:justify-start pt-1">
                                <span class="px-2.5 py-1 rounded-md border border-[#e5ddd0] bg-[#faf7f2] text-xs font-semibold text-[#4a3b2c]">
                                    Base: <span id="baseVal">Vinilo A</span>
                                </span>
                                <span class="px-2.5 py-1 rounded-md border border-[#e5ddd0] bg-[#faf7f2] text-xs font-semibold text-[#4a3b2c]">
                                    Pigmento: <span id="pigmentVal">Orgánico</span>
                                </span>
                            </div>

                            <!-- Footer note -->
                            <p class="text-[11px] text-[#938475] leading-relaxed pt-2">
                                * La mezcla interactiva utiliza un sistema exacto de gramos por galón, calculado en línea por el módulo de taller.
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer id="contacto" class="bg-[#18110b] text-[#9c8f82] py-8 border-t border-[#291c12]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8 pb-6">
                
                <!-- Brand Summary & Social -->
                <div class="max-w-md space-y-2.5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#2e1d12] border border-[#d99026] flex items-center justify-center p-0.5">
                            <svg viewBox="0 0 100 100" class="w-full h-full">
                                <circle cx="50" cy="50" r="46" fill="#2b1a10" stroke="#f59e0b" stroke-width="2" />
                                <path d="M35 65 L65 35 M65 65 L35 35" stroke="#fbbf24" stroke-width="6" stroke-linecap="round" />
                                <circle cx="50" cy="50" r="6" fill="#ffffff" />
                            </svg>
                        </div>
                        <span class="text-[#fbbf24] font-bold text-sm tracking-wide uppercase">
                            FERREPINTURAS YOGURT
                        </span>
                    </div>

                    <p class="text-xs text-[#8f8174] leading-relaxed">
                        Ferrepinturas Yogurt ofrece una amplia gama de soluciones ferreteras y preparación de pinturas premium para el hogar y la construcción. Calidad y servicio excepcional.
                    </p>

                    <!-- Social Media Links -->
                    <div class="flex items-center gap-2.5 pt-1">
                        <!-- Facebook -->
                        <a href="#" class="w-7 h-7 rounded-full bg-[#251a11] hover:bg-[#d99026] text-[#b3a79a] hover:text-white transition-colors flex items-center justify-center text-xs">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.597 0 9 1.583 9 4.615V8z"/></svg>
                        </a>
                        <!-- Instagram -->
                        <a href="#" class="w-7 h-7 rounded-full bg-[#251a11] hover:bg-[#d99026] text-[#b3a79a] hover:text-white transition-colors flex items-center justify-center text-xs">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- WhatsApp -->
                        <a href="#" class="w-7 h-7 rounded-full bg-[#251a11] hover:bg-[#d99026] text-[#b3a79a] hover:text-white transition-colors flex items-center justify-center text-xs">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Contacto Principal -->
                <div class="space-y-2">
                    <h4 class="text-xs font-bold text-white uppercase tracking-wider">Contacto Principal</h4>
                    <ul class="space-y-2 text-xs text-[#8f8174]">
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#d99026] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Calle Principal, Ferrepinturas Yogurt</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#d99026] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span>+57 300 000 0000</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#d99026] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span>contacto@ferrepinturas.com</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Sub-Footer Bar -->
            <div class="pt-5 border-t border-[#251a11] flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-[#6d6155]">
                <div>
                    &copy; {{ date('Y') }} Ferrepinturas Yogurt. Todos los derechos reservados.
                </div>
                <div>
                    Diseño premium para Sistemas de Gestión Comercial
                </div>
            </div>
        </div>
    </footer>

    <!-- Interactive Script for the Color Simulator -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const colors = [
                {
                    name: 'Naranja Yogurt',
                    hex: '#f97316',
                    formula: 'F-ORANGE-99',
                    base: 'Vinilo A',
                    pigment: 'Orgánico'
                },
                {
                    name: 'Azul Océano',
                    hex: '#2563eb',
                    formula: 'F-BLUE-44',
                    base: 'Acrílico B',
                    pigment: 'Inorgánico'
                },
                {
                    name: 'Magenta Real',
                    hex: '#ec4899',
                    formula: 'F-PINK-18',
                    base: 'Vinilo Premium',
                    pigment: 'Orgánico'
                },
                {
                    name: 'Amarillo Canario',
                    hex: '#facc15',
                    formula: 'F-YELLOW-77',
                    base: 'Esmalte Seco',
                    pigment: 'Mineral'
                },
                {
                    name: 'Verde Esmeralda',
                    hex: '#10b981',
                    formula: 'F-GREEN-33',
                    base: 'Vinilo Lavable',
                    pigment: 'Sintético'
                }
            ];

            const swatchContainer = document.getElementById('swatchContainer');
            const paintLiquid = document.getElementById('paintLiquid');
            const colorTitle = document.getElementById('colorTitle');
            const formulaId = document.getElementById('formulaId');
            const baseVal = document.getElementById('baseVal');
            const pigmentVal = document.getElementById('pigmentVal');

            colors.forEach((c, index) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `color-swatch w-9 h-9 rounded-full cursor-pointer focus:outline-none transition-all ${index === 0 ? 'active' : ''}`;
                btn.style.backgroundColor = c.hex;
                btn.title = c.name;
                btn.setAttribute('aria-label', c.name);

                btn.addEventListener('click', () => {
                    document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
                    btn.classList.add('active');

                    // Update UI smoothly
                    paintLiquid.style.fill = c.hex;
                    colorTitle.textContent = c.name;
                    formulaId.textContent = c.formula;
                    baseVal.textContent = c.base;
                    pigmentVal.textContent = c.pigment;
                });

                swatchContainer.appendChild(btn);
            });
        });
    </script>
</body>
</html>
