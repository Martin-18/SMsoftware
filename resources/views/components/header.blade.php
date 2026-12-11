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

        {{-- Nav Desktop --}}
        <nav class="hidden md:flex space-x-8 font-medium" aria-label="Principal">
            @foreach ($enlaces as [$ruta, $texto])
                <a href="{{ route($ruta) }}" @if(request()->routeIs($ruta)) aria-current="page" @endif
                   class="py-2 transition hover:text-blue-400 {{ request()->routeIs($ruta) ? 'text-blue-400 font-semibold' : 'text-slate-300' }}">
                    {{ $texto }}
                </a>
            @endforeach
        </nav>

        {{-- Botón del menú en el celular --}}
        <button type="button" class="md:hidden inline-flex h-11 w-11 items-center justify-center rounded-lg text-slate-300 hover:bg-slate-800"
                aria-label="Abrir menú" aria-controls="mobile-menu" aria-expanded="false" data-menu-toggle>
            <x-icon name="menu" class="h-6 w-6" data-menu-icon="open" />
            <x-icon name="x" class="hidden h-6 w-6" data-menu-icon="close" />
        </button>
    </div>

    {{-- Nav Mobile --}}
    <nav id="mobile-menu" class="hidden md:hidden bg-slate-900 border-t border-slate-800 px-6 pb-6 pt-2" aria-label="Principal">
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
    </nav>
</header>

<script>
    // Menú del celular: abre y cierra con el botón, con Esc o al tocar fuera
    (function () {
        const boton = document.querySelector('[data-menu-toggle]');
        const menu = document.getElementById('mobile-menu');
        if (!boton || !menu) return;

        const poner = function (abierto) {
            menu.classList.toggle('hidden', !abierto);
            boton.setAttribute('aria-expanded', String(abierto));
            boton.setAttribute('aria-label', abierto ? 'Cerrar menú' : 'Abrir menú');
            boton.querySelector('[data-menu-icon="open"]').classList.toggle('hidden', abierto);
            boton.querySelector('[data-menu-icon="close"]').classList.toggle('hidden', !abierto);
        };

        boton.addEventListener('click', function () { poner(menu.classList.contains('hidden')); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.classList.contains('hidden')) { poner(false); boton.focus(); } });
        document.addEventListener('click', function (e) { if (!menu.classList.contains('hidden') && !menu.contains(e.target) && !boton.contains(e.target)) poner(false); });
    })();
</script>
