@extends('layouts.app')

@section('content')

@php
    $whatsapp = fn (string $texto): string => 'https://wa.me/573105341232?text='.rawurlencode($texto);
@endphp

{{-- ─── Hero: lo que vendemos, el precio y las páginas de ejemplo como prueba ─── --}}
<section class="bg-slate-950 text-white py-16 md:py-24 overflow-hidden">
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

        {{-- Prueba de trabajo: dos páginas de ejemplo en celulares --}}
        <div class="md:w-1/2 w-full">
            <a href="{{ route('design') }}#portafolio" class="group relative mx-auto block h-[400px] w-full max-w-md sm:h-[470px]" aria-label="Ver las páginas de ejemplo en el portafolio">
                <span class="absolute left-2 top-10 w-[47%] overflow-hidden rounded-[1.75rem] border-[6px] border-slate-700 bg-slate-800 shadow-2xl transition duration-300 group-hover:-translate-y-1">
                    <img src="{{ asset('images/ejemplos/ejemplo-spa-movil.webp') }}" width="390" height="780" alt="Página de ejemplo de un spa en Armenia vista en un celular" class="block h-auto w-full" fetchpriority="high">
                </span>
                <span class="absolute right-2 top-0 w-[47%] overflow-hidden rounded-[1.75rem] border-[6px] border-slate-700 bg-slate-800 shadow-2xl transition duration-300 group-hover:-translate-y-1">
                    <img src="{{ asset('images/ejemplos/ejemplo-glamping-movil.webp') }}" width="390" height="780" alt="Página de ejemplo de un glamping en Salento vista en un celular" class="block h-auto w-full" fetchpriority="high">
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
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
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

{{-- ─── Servicios ─────────────────────────────────────────────────────────── --}}
<section class="py-20 bg-slate-950" id="servicios">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-white mb-4 animate-on-scroll">Nuestros Servicios</h2>
        <p class="text-center text-slate-400 mb-14 max-w-xl mx-auto animate-on-scroll delay-100">
            Páginas web, soporte técnico y, muy pronto, ciberseguridad para negocios de toda Colombia.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
            {{-- Diseño --}}
            <div class="bg-slate-900 border border-slate-800 hover:border-blue-600 rounded-2xl p-8 transition animate-on-scroll card-hover-effect">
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
            <div class="bg-slate-900 border border-slate-800 hover:border-slate-600 rounded-2xl p-8 transition animate-on-scroll delay-200 card-hover-effect">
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
            <div class="bg-slate-900 border border-slate-800 hover:border-blue-600 rounded-2xl p-8 transition animate-on-scroll delay-200 card-hover-effect">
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
        <h2 class="text-3xl font-bold text-center text-white mb-4 animate-on-scroll">Nuestro Equipo</h2>
        <p class="text-center text-slate-400 mb-14 animate-on-scroll delay-100">Dos especialistas, una sola misión: hacer crecer tu negocio.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-2xl mx-auto">
            {{-- Martin --}}
            <div class="text-center animate-on-scroll">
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
            <div class="text-center animate-on-scroll delay-200">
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