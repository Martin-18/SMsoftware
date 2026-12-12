@extends('layouts.app')

{{-- Motor de Scroll Craft solo en el Inicio: su CSS va antes que app.css (capa más baja) y su JS al final --}}
@push('estilos-previos')
    @vite('resources/css/inicio.css')
@endpush

@push('scripts')
    @vite('resources/js/inicio.js')
@endpush

@section('content')

@php
    $whatsapp = fn (string $texto): string => 'https://wa.me/573105341232?text='.rawurlencode($texto);
    $ejemplos = config('ejemplos');
@endphp

{{-- ─── Hero: lo que vendemos, el precio y las páginas de ejemplo como prueba ─── --}}
<section class="bg-slate-950 text-white py-16 md:py-24 overflow-hidden" data-sc-act="flow">
    <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-12">

        {{-- Texto (sin animación: se ve apenas carga) --}}
        <div class="md:w-1/2">
            <p class="text-sm font-semibold text-blue-400 mb-4">Armenia, Quindío · páginas para toda Colombia</p>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight tracking-tight text-balance">
                Tu negocio con página web propia, <span class="text-blue-400">desde $499.000</span>
            </h1>
            <p class="text-lg text-slate-300 mb-8 max-w-lg text-pretty">
                Diseñamos páginas para consultorios, spas, glampings y tiendas, listas en 2 a 5 días.
                Y en Armenia arreglamos tus computadores a domicilio.
            </p>
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ $whatsapp('Hola, quiero una página web para mi negocio') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center justify-center gap-2 bg-green-700 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg transition">
                    <x-icon name="whatsapp" class="h-5 w-5" />Escríbenos por WhatsApp
                </a>
                <a href="{{ route('design') }}"
                   class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold py-3 px-6 rounded-lg transition">
                    Ver planes y precios
                </a>
            </div>
            <p class="mt-4 text-sm text-slate-400">¿Prefieres dejar un mensaje? <a href="{{ route('contact') }}" class="font-semibold text-blue-400 hover:text-blue-300 underline underline-offset-4">Usa el formulario</a>.</p>
        </div>

        {{-- Prueba de trabajo: las dos páginas de ejemplo en celulares, en capas que se mueven a distinto ritmo --}}
        <div class="md:w-1/2 w-full">
            <a href="{{ route('design') }}#portafolio" class="group relative mx-auto block h-[400px] w-full max-w-md sm:h-[470px]" aria-label="Ver las páginas de ejemplo en el portafolio">
                <span class="absolute inset-[10%] rounded-full bg-blue-600/25 blur-3xl" data-sc-parallax="-1" aria-hidden="true"></span>
                <span class="absolute left-2 top-10 w-[47%] overflow-hidden rounded-[1.75rem] border-[6px] border-slate-700 bg-slate-800 shadow-2xl transition duration-300 group-hover:-translate-y-1" data-sc-parallax="0.5">
                    <img src="{{ asset('images/ejemplos/casa-salvia-movil.webp') }}" width="390" height="780" alt="Página de ejemplo de un spa en Armenia vista en un celular" class="block h-auto w-full" fetchpriority="high">
                </span>
                <span class="absolute right-2 top-0 w-[47%] overflow-hidden rounded-[1.75rem] border-[6px] border-slate-700 bg-slate-800 shadow-2xl transition duration-300 group-hover:-translate-y-1" data-sc-parallax="1.4">
                    <img src="{{ asset('images/ejemplos/bruma-del-cocora-movil.webp') }}" width="390" height="780" alt="Página de ejemplo de un glamping en Salento vista en un celular" class="block h-auto w-full" fetchpriority="high">
                </span>
            </a>
        </div>
    </div>
</section>

{{-- ─── Precios: lo primero que pregunta un cliente ─────────────────────────── --}}
<section id="precios" class="py-16 bg-slate-900" aria-labelledby="precios-titulo">
    <div class="container mx-auto px-6 max-w-5xl">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">
            <h2 id="precios-titulo" class="text-3xl font-bold text-white text-balance">Planes de página web</h2>
            <a href="{{ route('design') }}" class="inline-flex items-center gap-1 py-2 text-sm font-semibold text-blue-400 hover:text-blue-300">Ver qué incluye cada plan <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" data-sc-in data-sc-stagger="60">
            @foreach ([
                ['Básico', '$499.000', 'Lista en 2 a 3 días', 'Para vender por Instagram o WhatsApp'],
                ['Intermedio', '$799.000', 'Lista en 3 a 4 días', 'Para tiendas y portafolios'],
                ['Premium', '$1.199.000', 'Lista en 4 a 5 días', 'Para consultorios, spas y hoteles'],
            ] as [$plan, $precio, $dias, $para])
                <a href="{{ route('design') }}" class="block rounded-2xl border border-slate-800 bg-slate-950 p-6 transition hover:border-blue-600">
                    <p class="text-sm font-semibold text-slate-300">Plan {{ $plan }}</p>
                    <p class="mt-2 text-3xl font-black text-white">{{ $precio }}</p>
                    <p class="mt-2 text-sm text-slate-400">{{ $para }}</p>
                    <p class="mt-1 text-sm text-slate-400">{{ $dias }}</p>
                </a>
            @endforeach
        </div>
        <p class="mt-6 text-sm text-slate-400 text-pretty">+ $150.000/mes desde el 2.º mes con hosting, dominio y cambios pequeños. Pagas 50 % al empezar y 50 % al entregar.</p>
    </div>
</section>

{{-- ─── Momento principal: "Tu página se arma sola" (pantalla fija, Scroll Craft) ───
     Los pasos salen de las preguntas frecuentes y los términos. Lo que va dentro del celular
     es una página de muestra ("Tu negocio"); las fotos son CC0 de Wikimedia Commons. --}}
<section class="arma" data-arma data-sc-act="pin" data-sc-span="3.6" aria-labelledby="arma-titulo">
    <div data-sc-stage>
        <div class="mx-auto grid h-full max-w-6xl content-center items-center gap-6 px-6 pt-20 pb-6 md:grid-cols-[1fr_auto] md:gap-20 md:pt-16">
            <div class="pasos order-2 md:order-1">
                <h2 id="arma-titulo" class="text-balance text-2xl font-bold text-white sm:text-3xl md:text-5xl md:leading-tight">Así se arma tu página</h2>
                <p class="mt-2 text-slate-400 md:mt-4 md:text-lg">Lista en 2 a 5 días, desde $499.000.</p>
                <p class="mt-4 text-xs font-semibold uppercase tracking-widest text-blue-400 md:hidden" data-contador-paso aria-hidden="true">Paso 1 de 4</p>
                <div class="relative mt-2 md:mt-10">
                    <span class="riel-linea" aria-hidden="true"><span class="relleno-linea" data-linea></span></span>
                    <ol class="md:space-y-7">
                        <li class="flex items-start gap-4" data-paso="1"><span class="num relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-700 bg-slate-950 text-sm font-bold">1</span><p class="pt-1.5 text-lg text-white md:text-xl">Nos escribes por WhatsApp y eliges tu plan</p></li>
                        <li class="flex items-start gap-4" data-paso="2"><span class="num relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-700 bg-slate-950 text-sm font-bold">2</span><p class="pt-1.5 text-lg text-white md:text-xl">Nos envías tu logo, tus fotos y tus textos</p></li>
                        <li class="flex items-start gap-4" data-paso="3"><span class="num relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-700 bg-slate-950 text-sm font-bold">3</span><p class="pt-1.5 text-lg text-white md:text-xl">Armamos tu página y la revisas con nosotros</p></li>
                        <li class="flex items-start gap-4" data-paso="4"><span class="num relative z-10 flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-slate-700 bg-slate-950 text-sm font-bold">4</span><p class="pt-1.5 text-lg text-white md:text-xl">Pagas el otro 50 % y la publicamos</p></li>
                    </ol>
                </div>
            </div>

            {{-- El celular: empieza con la página vacía (cajas grises) y se llena paso a paso --}}
            <div class="relative order-1 mx-auto md:order-2" aria-hidden="true">
                <div class="burbuja pieza absolute -left-6 top-8 z-20 max-w-[12rem] rounded-2xl rounded-bl-sm bg-green-700 px-4 py-2.5 text-sm text-white shadow-xl sm:-left-24" data-en="1">Hola, quiero el Plan Básico para mi negocio</div>
                <div class="sello absolute -right-3 bottom-16 z-20 rounded-full bg-blue-600 px-4 py-2 text-sm font-bold text-white shadow-xl sm:-right-6">¡Publicada!</div>

                <div class="telefono overflow-hidden rounded-[2rem] border-[6px] border-slate-700 bg-white shadow-2xl">
                    <div class="pantalla flex h-full flex-col gap-[3cqw] p-[5cqw] text-slate-900">
                        {{-- Barra de dirección --}}
                        <div class="relative flex h-[9cqw] items-center rounded-full bg-slate-100 px-[4cqw] text-[4.2cqw] text-slate-700">
                            <span class="esq absolute inset-y-[2.5cqw] left-[4cqw] w-[40%]" data-hasta="4"></span>
                            <span class="pieza font-medium" data-en="4">🔒 tunegocio.com</span>
                        </div>
                        {{-- Logo y nombre --}}
                        <div class="relative flex h-[10cqw] items-center gap-[3cqw]">
                            <span class="esq absolute inset-0 w-[55%]" data-hasta="2"></span>
                            <span class="pieza h-[9cqw] w-[9cqw] shrink-0 rounded-full bg-gradient-to-br from-amber-400 to-rose-500" data-en="2"></span>
                            <span class="pieza text-[5.5cqw] font-bold" data-en="2" style="--d:60ms">Tu negocio</span>
                        </div>
                        {{-- Foto principal --}}
                        <div class="relative aspect-[16/10] overflow-hidden rounded-[3cqw]">
                            <span class="esq absolute inset-0" data-hasta="2"></span>
                            <img class="revela absolute inset-0 h-full w-full object-cover" data-en="2" style="--d:120ms" src="{{ asset('images/inicio/mantas.webp') }}" width="640" height="416" loading="lazy" alt="">
                        </div>
                        {{-- Título --}}
                        <div class="relative min-h-[8cqw]">
                            <span class="esq absolute inset-y-[1cqw] left-0 w-[80%]" data-hasta="2"></span>
                            <p class="pieza text-[6.4cqw] font-extrabold leading-tight" data-en="2" style="--d:200ms">Tu negocio, ahora en línea</p>
                        </div>
                        {{-- Dos fotos --}}
                        <div class="grid grid-cols-2 gap-[3cqw]">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-[3cqw]"><span class="esq absolute inset-0" data-hasta="2"></span><img class="revela absolute inset-0 h-full w-full object-cover" data-en="2" style="--d:260ms" src="{{ asset('images/inicio/aceites.webp') }}" width="640" height="1137" loading="lazy" alt=""></div>
                            <div class="relative aspect-[4/3] overflow-hidden rounded-[3cqw]"><span class="esq absolute inset-0" data-hasta="2"></span><img class="revela absolute inset-0 h-full w-full object-cover" data-en="2" style="--d:340ms" src="{{ asset('images/inicio/rincon.webp') }}" width="640" height="963" loading="lazy" alt=""></div>
                        </div>
                        {{-- Precios y horario --}}
                        <div class="space-y-[2.2cqw] text-[4.4cqw]">
                            <div class="relative flex justify-between"><span class="esq absolute inset-x-0 inset-y-[0.6cqw]" data-hasta="3"></span><span class="pieza" data-en="3">Servicio 1</span><span class="pieza font-semibold" data-en="3">$25.000</span></div>
                            <div class="relative flex justify-between"><span class="esq absolute inset-x-0 inset-y-[0.6cqw]" data-hasta="3"></span><span class="pieza" data-en="3" style="--d:70ms">Servicio 2</span><span class="pieza font-semibold" data-en="3" style="--d:70ms">$40.000</span></div>
                            <div class="relative flex justify-between"><span class="esq absolute inset-x-0 inset-y-[0.6cqw]" data-hasta="3"></span><span class="pieza" data-en="3" style="--d:140ms">Horario</span><span class="pieza font-semibold" data-en="3" style="--d:140ms">Lun a sáb</span></div>
                        </div>
                        {{-- Botón de WhatsApp de la página de muestra --}}
                        <div class="m-wa mt-auto flex h-[11cqw] items-center justify-center gap-[2cqw] rounded-[3cqw] text-[4.4cqw] font-semibold">
                            <x-icon name="whatsapp" class="h-[5cqw] w-[5cqw]" />Escríbenos
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ─── Así quedan: las páginas de ejemplo del portafolio (config/ejemplos.php) ─── --}}
<section class="bg-slate-900 py-20 md:py-28" aria-labelledby="asi-quedan-titulo" data-sc-act="flow">
    <div class="container mx-auto grid max-w-6xl items-center gap-12 px-6 md:grid-cols-2">
        <div data-sc-in data-sc-stagger="70">
            <h2 id="asi-quedan-titulo" class="text-balance text-3xl font-bold text-white md:text-4xl">Así quedan</h2>
            <p class="mt-4 max-w-md text-pretty text-lg text-slate-400">Dos páginas de ejemplo con todo lo del Plan Premium: reservas por WhatsApp, galería, mapa y horario. Ábrelas desde tu celular.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                @foreach ($ejemplos as $ejemplo)
                    <a href="{{ $ejemplo['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-lg bg-white/10 px-6 py-3 font-semibold text-white transition hover:bg-white/20">
                        Ver {{ $ejemplo['nombre'] }} <span aria-hidden="true">&nbsp;↗</span>
                    </a>
                @endforeach
            </div>
        </div>
        <figure class="grid grid-cols-2 gap-4" data-sc-reveal="up" data-sc-reveal-at="0.08 0.42">
            <img src="{{ asset('images/ejemplos/bruma-del-cocora-movil.webp') }}" width="390" height="780" loading="lazy" alt="Bruma del Cocora, glamping de ejemplo en Salento, vista en un celular" class="rounded-[1.5rem] border-[6px] border-slate-700">
            <img src="{{ asset('images/ejemplos/casa-salvia-movil.webp') }}" width="390" height="780" loading="lazy" alt="Casa Salvia, spa de ejemplo en Armenia, vista en un celular" class="mt-12 rounded-[1.5rem] border-[6px] border-slate-700">
        </figure>
    </div>
</section>

{{-- ─── Servicios ─────────────────────────────────────────────────────────── --}}
<section class="py-20 bg-slate-950" id="servicios">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-white mb-4">Nuestros Servicios</h2>
        <p class="text-center text-slate-400 mb-14 max-w-xl mx-auto">
            Páginas web, soporte técnico y, muy pronto, ciberseguridad para negocios de toda Colombia.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto" data-sc-in data-sc-stagger="80">
            {{-- Diseño --}}
            <div class="bg-slate-900 border border-slate-800 hover:border-blue-600 rounded-2xl p-8 card-hover-effect">
                <div class="w-14 h-14 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mb-6"><x-icon name="monitor" class="h-7 w-7" /></div>
                <h3 class="text-xl font-bold text-white mb-3">Diseño Web</h3>
                <p class="text-slate-400 text-sm leading-relaxed mb-4">
                    Páginas para negocios, landing pages y catálogos desde $499.000. Rápidas, adaptadas al celular y con botón de WhatsApp.
                </p>
                <a href="{{ route('design') }}" class="inline-flex min-h-11 items-center text-blue-400 hover:text-blue-300 font-semibold text-sm hover:underline">
                    Ver planes de páginas web →
                </a>
            </div>

            {{-- Ciberseguridad --}}
            <div class="bg-slate-900 border border-slate-800 hover:border-slate-600 rounded-2xl p-8 card-hover-effect">
                <div class="w-14 h-14 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mb-6"><x-icon name="shield" class="h-7 w-7" /></div>
                <h3 class="text-xl font-bold text-white mb-3">Ciberseguridad <span class="ml-1 align-middle rounded-full bg-slate-700 px-2 py-0.5 text-xs font-semibold text-slate-200">Muy pronto</span></h3>
                <p class="text-slate-400 text-sm leading-relaxed mb-4">
                    Protección de la página, los correos y los equipos de tu negocio.
                </p>
                <a href="{{ route('cybersecurity') }}" class="inline-flex min-h-11 items-center text-slate-300 hover:text-white font-semibold text-sm hover:underline">
                    Ver planes de ciberseguridad →
                </a>
            </div>

            {{-- Servicios Técnicos --}}
            <div class="bg-slate-900 border border-slate-800 hover:border-blue-600 rounded-2xl p-8 card-hover-effect">
                <div class="w-14 h-14 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mb-6"><x-icon name="wrench" class="h-7 w-7" /></div>
                <h3 class="text-xl font-bold text-white mb-3">Servicios Técnicos</h3>
                <p class="text-slate-400 text-sm leading-relaxed mb-4">
                    Mantenimiento de computadores y portátiles a domicilio en Armenia: instalación de programas, formateo y actualización de software.
                </p>
                <a href="{{ route('technical.services') }}" class="inline-flex min-h-11 items-center text-blue-400 hover:text-blue-300 font-semibold text-sm hover:underline">
                    Ver servicios técnicos →
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ─── Equipo ─────────────────────────────────────────────────────────────── --}}
<section class="py-20 bg-slate-900 ">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-white mb-4">Nuestro Equipo</h2>
        <p class="text-center text-slate-400 mb-14">Dos especialistas, una sola misión: hacer crecer tu negocio.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-2xl mx-auto" data-sc-in data-sc-stagger="100">
            {{-- Martin --}}
            <div class="text-center">
                {{-- Avatar con imagen real --}}
                <div class="w-28 h-28 rounded-full mx-auto mb-5 overflow-hidden border-4 border-blue-500 shadow-lg">
                    @if(file_exists(public_path('images/team/martin-smsoftware.webp')))
                        <img src="{{ asset('images/team/martin-smsoftware.webp') }}" width="112" height="112" loading="lazy" decoding="async" alt="Martín, diseño web y frontend en SMsoftware" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-blue-600 flex items-center justify-center">
                            <span class="text-white text-3xl font-black">M</span>
                        </div>
                    @endif
                </div>
                <h3 class="font-bold text-lg text-white">Martín</h3>
                <p class="text-blue-500 font-medium text-sm">Diseño Web & Frontend</p>
                <p class="text-slate-400 text-sm mt-2 max-w-xs mx-auto">
                    Especialista en interfaces modernas, UX y desarrollo web con Laravel.
                </p>
            </div>
            {{-- Samuel --}}
            <div class="text-center">
                {{-- Avatar con imagen real --}}
                <div class="w-28 h-28 rounded-full mx-auto mb-5 overflow-hidden border-4 border-slate-600 shadow-lg">
                    @if(file_exists(public_path('images/team/samuel-smsoftware.webp')))
                        <img src="{{ asset('images/team/samuel-smsoftware.webp') }}" width="112" height="112" loading="lazy" decoding="async" alt="Samuel, ciberseguridad y redes en SMsoftware" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-slate-700 flex items-center justify-center">
                            <span class="text-white text-3xl font-black">S</span>
                        </div>
                    @endif
                </div>
                <h3 class="font-bold text-lg text-white">Samuel</h3>
                <p class="text-blue-500 font-medium text-sm">Ciberseguridad & Redes</p>
                <p class="text-slate-400 text-sm mt-2 max-w-xs mx-auto">
                    Experto en protección de infraestructura digital y análisis de vulnerabilidades.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ─── Preguntas frecuentes ───────────────────────────────────────────────── --}}
<x-faq bg="bg-slate-950" />

{{-- ─── CTA final ──────────────────────────────────────────────────────────── --}}
<section class="bg-blue-700 text-white py-20">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-4 text-balance">¿Listo para tener tu página?</h2>
        <p class="text-blue-100 mb-8 max-w-lg mx-auto text-pretty">
            Cuéntanos de tu negocio por WhatsApp. Te respondemos en menos de 24 horas.
        </p>
        <a href="{{ $whatsapp('Hola, quiero una página web para mi negocio') }}" target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 bg-white text-green-800 font-semibold px-8 py-3 rounded-lg hover:bg-green-50 transition">
            <x-icon name="whatsapp" class="h-5 w-5" />Escríbenos por WhatsApp
        </a>
        <p class="mt-4 text-sm text-blue-100"><a href="{{ route('contact') }}" class="font-semibold underline underline-offset-4 hover:text-white">O déjanos un mensaje con el formulario</a></p>
    </div>
</section>

@endsection
