@php
    $enlaces = [
        ['home', 'Inicio'],
        ['design', 'Diseño Web'],
        ['cybersecurity', 'Ciberseguridad'],
        ['technical.services', 'Servicios Técnicos'],
        ['contact', 'Contacto'],
    ];
@endphp
<header class="bg-slate-900 shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-6 py-3 flex justify-between items-center">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center text-2xl font-bold text-white">
            SM<span class="text-blue-400">software</span>
        </a>

        {{-- Nav de computador: desde 1024 px (en tablet no caben los cinco enlaces junto al logo) --}}
        <nav class="hidden lg:flex space-x-8 font-medium" aria-label="Principal">
            @foreach ($enlaces as [$ruta, $texto])
                <a href="{{ route($ruta) }}" @if(request()->routeIs($ruta)) aria-current="page" @endif
                   class="py-2 transition hover:text-blue-400 {{ request()->routeIs($ruta) ? 'text-blue-400 font-semibold' : 'text-slate-300' }}">
                    {{ $texto }}
                </a>
            @endforeach
        </nav>

        {{-- Botón del menú en celular y tablet --}}
        <button type="button" class="lg:hidden inline-flex h-11 w-11 items-center justify-center rounded-lg text-slate-300 hover:bg-slate-800"
                aria-label="Abrir menú" aria-controls="mobile-menu" aria-expanded="false" data-menu-toggle>
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path class="menu-linea menu-linea-1" d="M4 6h16"/><path class="menu-linea menu-linea-2" d="M4 12h16"/><path class="menu-linea menu-linea-3" d="M4 18h16"/>
            </svg>
        </button>
    </div>

    {{-- Nav de celular y tablet: se despliega como un cajón corto --}}
    <nav id="mobile-menu" class="menu-cajon lg:hidden" aria-label="Principal">
        <div>
            <div class="bg-slate-900 border-t border-slate-800 px-6 pb-6 pt-2">
                @foreach ($enlaces as [$ruta, $texto])
                    <a href="{{ route($ruta) }}" @if(request()->routeIs($ruta)) aria-current="page" @endif
                       class="block py-3 {{ request()->routeIs($ruta) ? 'text-blue-400 font-semibold' : 'text-slate-300' }}">
                        {{ $texto }}
                    </a>
                @endforeach
                <a href="https://wa.me/573105341232?text={{ rawurlencode('Hola, quiero información sobre SMsoftware') }}" target="_blank" rel="noopener" data-menu-whatsapp
                   class="mt-3 flex items-center justify-center gap-2 rounded-lg bg-green-700 py-3 font-semibold text-white hover:bg-green-600">
                    <x-icon name="whatsapp" class="h-5 w-5" />Escríbenos por WhatsApp
                </a>
            </div>
        </div>
    </nav>
</header>

<script>
    // Menú de celular y tablet: abre y cierra con el botón, con Esc, al tocar fuera o si la pantalla crece
    (function () {
        const boton = document.querySelector('[data-menu-toggle]');
        const menu = document.getElementById('mobile-menu');
        if (!boton || !menu) return;

        const abierto = function () { return menu.classList.contains('abierto'); };
        const poner = function (abrir) {
            menu.classList.toggle('abierto', abrir);
            boton.setAttribute('aria-expanded', String(abrir));
            boton.setAttribute('aria-label', abrir ? 'Cerrar menú' : 'Abrir menú');
        };

        boton.addEventListener('click', function () { poner(!abierto()); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && abierto()) { poner(false); boton.focus(); } });
        document.addEventListener('click', function (e) { if (abierto() && !menu.contains(e.target) && !boton.contains(e.target)) poner(false); });
        window.matchMedia('(min-width: 1024px)').addEventListener('change', function (m) { if (m.matches) poner(false); });
    })();
</script>
