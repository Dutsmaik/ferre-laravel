<x-guest-layout>
    <!-- Back to home button -->
    <div class="mb-4">
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-200 bg-slate-900/90 hover:bg-slate-800 border border-slate-700/80 hover:border-amber-500/50 hover:text-amber-400 transition-all shadow-md group">
            <i class="fa-solid fa-arrow-left text-xs text-amber-400 transition-transform group-hover:-translate-x-1"></i>
            <span>Volver a la Página Principal</span>
        </a>
    </div>

    <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-8 shadow-2xl backdrop-blur-xl">
        <!-- Logo and Header -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mx-auto mb-4">
                <img src="{{ asset('img/logo.png') }}" alt="FerrePinturas Yogurt" class="w-28 h-28 object-contain drop-shadow-xl">
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight">FerrePinturas Yogurt</h1>
            <p class="text-xs text-amber-400 font-semibold mt-1">Sistema Integrado de Ferretería & Punto de Venta</p>
        </div>

        <!-- Session Status Alert -->
        @if (session('status'))
            <div class="mb-4 text-xs font-semibold text-emerald-400 bg-emerald-950/40 border border-emerald-800 p-3 rounded-xl">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 text-xs font-semibold text-rose-400 bg-rose-950/40 border border-rose-800 p-3 rounded-xl">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-bold text-slate-300 mb-1.5">
                    Correo Electrónico
                </label>
                <div class="relative">
                    <i class="fa-solid fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="usuario@correo.com" class="w-full pl-9 pr-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-700 font-medium">
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-bold text-slate-300 mb-1.5">
                    Contraseña
                </label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-500 text-xs"></i>
                    <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" class="w-full pl-9 pr-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-xs text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-700">
                </div>
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-xs pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded bg-slate-950 border-slate-800 text-amber-700 focus:ring-amber-700 focus:ring-offset-slate-900" name="remember">
                    <span class="ms-2 text-slate-400">Recordar mi sesión</span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider text-white shadow-lg transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2" style="background: linear-gradient(135deg, #c17834, #7a4010); box-shadow: 0 4px 15px rgba(193,120,52,0.3);">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span>Iniciar Sesión</span>
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
