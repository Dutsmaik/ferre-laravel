<!-- ============================================================== -->
<!-- MODAL UNIVERSAL: PASARELA DE PAGO (SIMULADOR SANDBOX)          -->
<!-- ============================================================== -->
<div id="modalPaymentGateway" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-3 sm:p-4 bg-slate-950/80 backdrop-blur-md overflow-y-auto">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl max-w-lg w-full p-5 sm:p-6 my-4 relative animate-bounce-in max-h-[94vh] flex flex-col overflow-y-auto custom-scrollbar">
        
        <!-- Header Pasarela -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div id="gatewayHeaderIcon" class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white flex items-center justify-center text-lg shadow-md shadow-indigo-600/30">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h3 id="gatewayTitle" class="text-base font-extrabold text-slate-900">Pasarela Wompi</h3>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200">
                            Modo Pruebas
                        </span>
                    </div>
                    <p id="gatewaySubtitle" class="text-xs text-slate-400">Transacción segura simulada &middot; FerrePinturas Yogurt</p>
                </div>
            </div>
            <button type="button" onclick="closePaymentGatewayModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Banner Monto a Cobrar -->
        <div class="my-4 p-4 rounded-2xl bg-slate-900 text-white flex items-center justify-between shadow-inner">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total de la Venta</span>
                <p class="text-xs text-emerald-400">Sin recargos adicionales</p>
            </div>
            <span id="gatewayMontoTotal" class="text-2xl font-black text-white tracking-tight">$ 0</span>
        </div>

        <!-- VISTA 1: TARJETA DE CRÉDITO / DÉBITO -->
        <div id="gatewayViewCard" class="space-y-4">
            <!-- Selector de tarjetas de prueba -->
            <div class="p-3 rounded-2xl bg-indigo-50/70 border border-indigo-100">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-bold text-indigo-900 flex items-center gap-1.5">
                        <i class="fa-solid fa-wand-magic-sparkles text-indigo-600"></i> Tarjetas de Prueba Disponibles:
                    </span>
                    <span class="text-[10px] text-indigo-500">Haz clic para autocompletar</span>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="fillTestCard('visa')" class="p-2 rounded-xl bg-white border border-indigo-200 hover:border-indigo-500 text-left transition-all hover:shadow-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-black text-slate-800">Visa Crédito</span>
                            <i class="fa-brands fa-cc-visa text-blue-600 text-base"></i>
                        </div>
                        <p class="text-[10px] font-mono text-slate-500">4242 &bull;&bull;&bull;&bull; 4242</p>
                    </button>
                    <button type="button" onclick="fillTestCard('mastercard')" class="p-2 rounded-xl bg-white border border-indigo-200 hover:border-indigo-500 text-left transition-all hover:shadow-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-[11px] font-black text-slate-800">Mastercard</span>
                            <i class="fa-brands fa-cc-mastercard text-orange-500 text-base"></i>
                        </div>
                        <p class="text-[10px] font-mono text-slate-500">5555 &bull;&bull;&bull;&bull; 5555</p>
                    </button>
                </div>
            </div>

            <!-- Formulario de Tarjeta -->
            <div class="space-y-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Número de Tarjeta</label>
                    <div class="relative">
                        <input type="text" id="cardInputNumber" maxlength="19" placeholder="4242 4242 4242 4242" class="w-full pl-3 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <i id="cardBrandIcon" class="fa-solid fa-credit-card absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-700 mb-1">Nombre del Titular</label>
                    <input type="text" id="cardInputHolder" placeholder="Ej: JUAN PEREZ" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 uppercase focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="grid grid-cols-3 gap-2.5">
                    <div class="col-span-1">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Vence (MM/AA)</label>
                        <input type="text" id="cardInputExp" maxlength="5" placeholder="12/28" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono text-center font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="col-span-1">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">CVC / CVV</label>
                        <input type="password" id="cardInputCvc" maxlength="4" placeholder="123" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono text-center font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="col-span-1">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Cuotas</label>
                        <select id="cardInputCuotas" class="w-full px-2 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="1">1 cuota</option>
                            <option value="3">3 cuotas</option>
                            <option value="6">6 cuotas</option>
                            <option value="12">12 cuotas</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Botón de Pago Tarjeta -->
            <button type="button" id="btnGatewayPayCard" onclick="processCardPaymentSimulation()" class="w-full py-3.5 rounded-2xl text-xs font-black uppercase tracking-wider text-white bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-700 hover:from-indigo-500 hover:to-violet-600 shadow-lg shadow-indigo-600/30 transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2">
                <i class="fa-solid fa-lock"></i>
                <span id="btnGatewayPayCardText">Pagar con Pasarela</span>
            </button>
        </div>

        <!-- VISTA 2: NEQUI / TRANSFERENCIA MÓVIL (QR) -->
        <div id="gatewayViewNequi" class="hidden space-y-4">
            <div class="text-center p-4 rounded-2xl bg-purple-50 border border-purple-200">
                <div class="w-40 h-40 mx-auto bg-white p-2.5 rounded-2xl shadow-sm border border-purple-200 flex flex-col items-center justify-center">
                    <!-- SVG Simulado de Código QR dinámico -->
                    <svg class="w-full h-full text-purple-950" viewBox="0 0 100 100" fill="currentColor">
                        <path d="M10 10h30v30H10V10zm5 5v20h20V15H15zm2 2h16v16H17V17zm43-7h30v30H60V10zm5 5v20h20V15H65zm2 2h16v16H67V17zM10 60h30v30H10V60zm5 5v20h20V65H15zm2 2h16v16H17V67zm38-7h8v8h-8v-8zm12 0h8v8h-8v-8zm10 0h8v8h-8v-8zm-22 12h8v8h-8v-8zm12 0h8v8h-8v-8zm10 0h8v8h-8v-8zm-22 12h8v8h-8v-8zm12 0h8v8h-8v-8zm10 0h8v8h-8v-8z"/>
                        <circle cx="50" cy="50" r="10" fill="#7e22ce"/>
                        <path d="M46 47h8v6h-8z" fill="#ffffff"/>
                    </svg>
                </div>
                <div class="mt-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-purple-200 text-purple-900">
                        <i class="fa-solid fa-mobile-screen-button"></i> Escanea con Nequi o Bancolombia
                    </span>
                    <p class="text-xs text-purple-800 font-bold mt-1.5">FerrePinturas Yogurt &middot; Llave: 300 123 4567</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">Pide al cliente que escanee el código o transfiera al número oficial.</p>
                </div>
            </div>

            <button type="button" id="btnGatewayConfirmNequi" onclick="processNequiPaymentSimulation()" class="w-full py-3.5 rounded-2xl text-xs font-black uppercase tracking-wider text-white bg-gradient-to-r from-purple-700 to-fuchsia-700 hover:from-purple-600 hover:to-fuchsia-600 shadow-lg shadow-purple-700/30 transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-check"></i>
                <span id="btnGatewayConfirmNequiText">Simular Notificación de Pago Nequi</span>
            </button>
        </div>

        <!-- VISTA 3: PSE (DÉBITO BANCARIO) -->
        <div id="gatewayViewPse" class="hidden space-y-4">
            <div class="p-3.5 rounded-2xl bg-sky-50 border border-sky-100 space-y-3">
                <div>
                    <label class="block text-[11px] font-bold text-sky-900 mb-1">Selecciona el Banco del Cliente</label>
                    <select id="pseInputBank" class="w-full px-3 py-2 bg-white border border-sky-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-sky-500">
                        <option value="bancolombia">Bancolombia (Persona / Empresas)</option>
                        <option value="davivienda">Davivienda / Daviplata</option>
                        <option value="bogota">Banco de Bogotá</option>
                        <option value="bbva">BBVA Colombia</option>
                        <option value="occidente">Banco de Occidente</option>
                        <option value="scotiabank">Scotiabank Colpatria</option>
                        <option value="nequi">Nequi (vía PSE)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-sky-900 mb-1">Correo Electrónico Registrado en PSE</label>
                    <input type="email" id="pseInputEmail" value="cliente.prueba@gmail.com" class="w-full px-3 py-2 bg-white border border-sky-200 rounded-xl text-xs text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-sky-500">
                </div>
            </div>

            <button type="button" id="btnGatewayConfirmPse" onclick="processPsePaymentSimulation()" class="w-full py-3.5 rounded-2xl text-xs font-black uppercase tracking-wider text-white bg-gradient-to-r from-sky-600 to-blue-700 hover:from-sky-500 hover:to-blue-600 shadow-lg shadow-sky-600/30 transition-all hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2">
                <i class="fa-solid fa-building-columns"></i>
                <span id="btnGatewayConfirmPseText">Simular Débito PSE Aprobado</span>
            </button>
        </div>

        <!-- Estado de Procesamiento / Spinner Animado -->
        <div id="gatewayProcessingState" class="hidden my-4 py-8 text-center space-y-3">
            <div class="w-14 h-14 mx-auto rounded-full border-4 border-indigo-200 border-t-indigo-600 animate-spin flex items-center justify-center"></div>
            <h4 id="gatewayProcessingTitle" class="text-sm font-bold text-slate-800">Conectando con la red bancaria...</h4>
            <p id="gatewayProcessingSubtitle" class="text-xs text-slate-400">Verificando fondos y token de autorización</p>
        </div>

        <!-- Estado de Aprobación Exitosa -->
        <div id="gatewaySuccessState" class="hidden my-4 py-6 text-center space-y-2">
            <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-3xl shadow-sm animate-bounce-in">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h4 class="text-base font-black text-slate-900">¡Pago Autorizado con Éxito!</h4>
            <p id="gatewaySuccessRefText" class="text-xs font-mono font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full inline-block">AUT: WOMPI-893201</p>
            <p class="text-[11px] text-slate-400">Completando la venta en el sistema...</p>
        </div>

        <!-- Footer / Seguridad -->
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400 mt-2">
            <span class="flex items-center gap-1"><i class="fa-solid fa-shield-halved text-emerald-500"></i> Cifrado SSL de 256 bits</span>
            <span>Simulador de Pasarela FerrePinturas</span>
        </div>
    </div>
</div>

<script>
    let activePaymentGatewayMethod = 'tarjeta';
    let activePaymentGatewayTotal = 0;
    let pendingGatewaySuccessCallback = null;

    function openPaymentGatewayModal(method, totalAmount, onSuccessCallback) {
        activePaymentGatewayMethod = method;
        activePaymentGatewayTotal = totalAmount;
        pendingGatewaySuccessCallback = onSuccessCallback;

        // Reset views
        document.getElementById('gatewayViewCard').classList.add('hidden');
        document.getElementById('gatewayViewNequi').classList.add('hidden');
        document.getElementById('gatewayViewPse').classList.add('hidden');
        document.getElementById('gatewayProcessingState').classList.add('hidden');
        document.getElementById('gatewaySuccessState').classList.add('hidden');

        // Reset inputs
        const btnCard = document.getElementById('btnGatewayPayCard');
        if (btnCard) btnCard.disabled = false;
        const btnNequi = document.getElementById('btnGatewayConfirmNequi');
        if (btnNequi) btnNequi.disabled = false;
        const btnPse = document.getElementById('btnGatewayConfirmPse');
        if (btnPse) btnPse.disabled = false;

        document.getElementById('gatewayMontoTotal').textContent = '$ ' + Number(totalAmount).toLocaleString('es-CO');

        const titleEl = document.getElementById('gatewayTitle');
        const iconEl = document.getElementById('gatewayHeaderIcon');
        const subtitleEl = document.getElementById('gatewaySubtitle');

        if (method === 'tarjeta') {
            titleEl.textContent = 'Pasarela Wompi & Bancolombia';
            subtitleEl.textContent = 'Cobro con Tarjeta de Crédito / Débito en entorno seguro';
            iconEl.className = 'w-11 h-11 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white flex items-center justify-center text-lg shadow-md shadow-indigo-600/30';
            iconEl.innerHTML = '<i class="fa-solid fa-credit-card"></i>';
            document.getElementById('gatewayViewCard').classList.remove('hidden');
            fillTestCard('visa');
        } else if (method === 'nequi') {
            titleEl.textContent = 'Pago Móvil Nequi / Bancolombia';
            subtitleEl.textContent = 'Escaneo de código QR o transferencia directa al número del comercio';
            iconEl.className = 'w-11 h-11 rounded-2xl bg-gradient-to-tr from-purple-700 to-fuchsia-700 text-white flex items-center justify-center text-lg shadow-md shadow-purple-700/30';
            iconEl.innerHTML = '<i class="fa-solid fa-mobile-screen-button"></i>';
            document.getElementById('gatewayViewNequi').classList.remove('hidden');
        } else if (method === 'pse') {
            titleEl.textContent = 'Pasarela PSE (Débito en Cuenta)';
            subtitleEl.textContent = 'Transferencia en línea desde cualquier cuenta bancaria en Colombia';
            iconEl.className = 'w-11 h-11 rounded-2xl bg-gradient-to-tr from-sky-600 to-blue-700 text-white flex items-center justify-center text-lg shadow-md shadow-sky-600/30';
            iconEl.innerHTML = '<i class="fa-solid fa-building-columns"></i>';
            document.getElementById('gatewayViewPse').classList.remove('hidden');
        }

        document.getElementById('modalPaymentGateway').classList.remove('hidden');
    }

    function closePaymentGatewayModal() {
        document.getElementById('modalPaymentGateway').classList.add('hidden');
    }

    function fillTestCard(type) {
        const num = document.getElementById('cardInputNumber');
        const holder = document.getElementById('cardInputHolder');
        const exp = document.getElementById('cardInputExp');
        const cvc = document.getElementById('cardInputCvc');
        const icon = document.getElementById('cardBrandIcon');

        if (type === 'visa') {
            num.value = '4242 4242 4242 4242';
            holder.value = 'JUAN PEREZ (PRUEBAS)';
            exp.value = '12/28';
            cvc.value = '123';
            icon.className = 'fa-brands fa-cc-visa absolute right-3.5 top-1/2 -translate-y-1/2 text-blue-600 text-base';
        } else {
            num.value = '5555 5555 5555 5555';
            holder.value = 'MARIA LOPEZ (PRUEBAS)';
            exp.value = '10/27';
            cvc.value = '789';
            icon.className = 'fa-brands fa-cc-mastercard absolute right-3.5 top-1/2 -translate-y-1/2 text-orange-500 text-base';
        }
    }

    function processCardPaymentSimulation() {
        const btn = document.getElementById('btnGatewayPayCard');
        btn.disabled = true;

        document.getElementById('gatewayViewCard').classList.add('hidden');
        const proc = document.getElementById('gatewayProcessingState');
        proc.classList.remove('hidden');
        document.getElementById('gatewayProcessingTitle').textContent = 'Conectando con la red Wompi / Redeban...';
        document.getElementById('gatewayProcessingSubtitle').textContent = 'Validando criptograma y fondos en la entidad emisora...';

        setTimeout(() => {
            document.getElementById('gatewayProcessingTitle').textContent = 'Autorizando transacción...';
        }, 600);

        setTimeout(() => {
            proc.classList.add('hidden');
            const authCode = 'WOMPI-AUT-' + Math.floor(100000 + Math.random() * 900000);
            document.getElementById('gatewaySuccessRefText').textContent = 'CÓDIGO: ' + authCode;
            document.getElementById('gatewaySuccessState').classList.remove('hidden');

            setTimeout(() => {
                closePaymentGatewayModal();
                if (typeof pendingGatewaySuccessCallback === 'function') {
                    pendingGatewaySuccessCallback('tarjeta', authCode);
                }
            }, 850);
        }, 1300);
    }

    function processNequiPaymentSimulation() {
        const btn = document.getElementById('btnGatewayConfirmNequi');
        btn.disabled = true;

        document.getElementById('gatewayViewNequi').classList.add('hidden');
        const proc = document.getElementById('gatewayProcessingState');
        proc.classList.remove('hidden');
        document.getElementById('gatewayProcessingTitle').textContent = 'Verificando notificación Nequi...';
        document.getElementById('gatewayProcessingSubtitle').textContent = 'Validando abono a la cuenta de FerrePinturas Yogurt...';

        setTimeout(() => {
            proc.classList.add('hidden');
            const authCode = 'NEQ-' + Math.floor(100000 + Math.random() * 900000);
            document.getElementById('gatewaySuccessRefText').textContent = 'REF NEQUI: ' + authCode;
            document.getElementById('gatewaySuccessState').classList.remove('hidden');

            setTimeout(() => {
                closePaymentGatewayModal();
                if (typeof pendingGatewaySuccessCallback === 'function') {
                    pendingGatewaySuccessCallback('nequi', authCode);
                }
            }, 850);
        }, 1100);
    }

    function processPsePaymentSimulation() {
        const btn = document.getElementById('btnGatewayConfirmPse');
        btn.disabled = true;

        document.getElementById('gatewayViewPse').classList.add('hidden');
        const proc = document.getElementById('gatewayProcessingState');
        proc.classList.remove('hidden');
        document.getElementById('gatewayProcessingTitle').textContent = 'Conectando con ACH Colombia / PSE...';
        document.getElementById('gatewayProcessingSubtitle').textContent = 'Confirmando débito bancario exitoso...';

        setTimeout(() => {
            proc.classList.add('hidden');
            const authCode = 'PSE-CUS-' + Math.floor(100000 + Math.random() * 900000);
            document.getElementById('gatewaySuccessRefText').textContent = 'TICKET CUS: ' + authCode;
            document.getElementById('gatewaySuccessState').classList.remove('hidden');

            setTimeout(() => {
                closePaymentGatewayModal();
                if (typeof pendingGatewaySuccessCallback === 'function') {
                    pendingGatewaySuccessCallback('pse', authCode);
                }
            }, 850);
        }, 1200);
    }
</script>
