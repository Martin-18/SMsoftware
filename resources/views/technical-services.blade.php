@extends('layouts.app')

@section('title', 'Mantenimiento de computadores a domicilio en Armenia | SMsoftware')
@section('description', 'Mantenimiento de computadores y portátiles en Armenia, Quindío: instalación de programas, formateo y actualización de software desde $20.000 + domicilio.')

@push('structured-data')
    <x-service-schema
        name="Mantenimiento de computadores a domicilio"
        description="Instalación de programas, formateo, actualización de software y mantenimiento de computadores y portátiles a domicilio en Armenia, Quindío."
        :area="['@type' => 'City', 'name' => 'Armenia', 'containedInPlace' => ['@type' => 'State', 'name' => 'Quindío']]"
        :offers="['Instalación de programas' => 40000, 'Actualización de software' => 20000, 'Mantenimiento de equipos' => 100000]" />
@endpush

@section('content')
<div class="container mx-auto px-6 py-12">

    {{-- Intro --}}
    <section class="mb-16 text-center">
        <h1 class="text-4xl font-bold mb-6 text-white">Mantenimiento de computadores a domicilio en Armenia</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Instalación de programas, formateo, actualización de software y mantenimiento de computadores y portátiles.
            Vamos hasta tu casa u oficina en Armenia, Quindío, y dejamos tu equipo funcionando como nuevo.
            Si prefieres traer el equipo, escríbenos y acordamos el lugar.
        </p>
    </section>

    {{-- Servicios principales --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">

        {{-- Instalación de Programas --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 hover:shadow-md transition">
            <div class="w-14 h-14 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mb-6"><x-icon name="monitor" class="h-7 w-7" /></div>
            <h2 class="text-xl font-bold text-white mb-2">Instalación de Programas</h2>
            <p class="text-sm text-slate-400 mb-4">Instalación profesional de software y herramientas.</p>
            <p class="text-3xl font-black text-blue-400">$40.000 COP</p>
            <p class="text-sm text-slate-400 mt-1 mb-6">+ $20.000 si vamos a tu casa u oficina</p>
            <ul class="text-sm text-slate-300 space-y-3 mb-8">
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Instalación de Office y suites ofimáticas</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Software de diseño y edición</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Antivirus y seguridad</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Formateo e instalación de Windows</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Configuración personalizada</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Listo el mismo día</span></li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20me%20interesa%20el%20servicio%20de%20Instalación%20de%20Programas" target="_blank" rel="noopener"
               class="flex items-center justify-center gap-2 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-500 transition">
                <x-icon name="whatsapp" class="h-5 w-5" />Pedir por WhatsApp
            </a>
        </div>

        {{-- Actualización de Software --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 hover:shadow-md transition">
            <div class="w-14 h-14 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mb-6"><x-icon name="refresh" class="h-7 w-7" /></div>
            <h2 class="text-xl font-bold text-white mb-2">Actualización de Software</h2>
            <p class="text-sm text-slate-400 mb-4">Mantén tu equipo al día con las últimas versiones.</p>
            <p class="text-3xl font-black text-blue-400">$20.000 COP</p>
            <p class="text-sm text-slate-400 mt-1 mb-6">+ $20.000 si vamos a tu casa u oficina</p>
            <ul class="text-sm text-slate-300 space-y-3 mb-8">
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Actualización de Windows y drivers</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Actualización de aplicaciones</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Optimización de rendimiento</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Reporte de actualizaciones</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Listo el mismo día</span></li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20me%20interesa%20el%20servicio%20de%20Actualización%20de%20Software" target="_blank" rel="noopener"
               class="flex items-center justify-center gap-2 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-500 transition">
                <x-icon name="whatsapp" class="h-5 w-5" />Pedir por WhatsApp
            </a>
        </div>

        {{-- Mantenimiento de Equipos --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 hover:shadow-md transition">
            <div class="w-14 h-14 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mb-6"><x-icon name="wrench" class="h-7 w-7" /></div>
            <h2 class="text-xl font-bold text-white mb-2">Mantenimiento de Equipos</h2>
            <p class="text-sm text-slate-400 mb-4">Mantenimiento preventivo y correctivo de computadores.</p>
            <p class="text-3xl font-black text-blue-400">$100.000 COP</p>
            <p class="text-sm text-slate-400 mt-1 mb-6">+ $20.000 si vamos a tu casa u oficina</p>
            <ul class="text-sm text-slate-300 space-y-3 mb-8">
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Limpieza física de hardware</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Diagnóstico de problemas</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Optimización de sistema</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Recuperación de datos según diagnóstico</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>24 a 48 horas</span></li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20me%20interesa%20el%20servicio%20de%20Mantenimiento%20de%20Equipos" target="_blank" rel="noopener"
               class="flex items-center justify-center gap-2 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-500 transition">
                <x-icon name="whatsapp" class="h-5 w-5" />Pedir por WhatsApp
            </a>
        </div>
    </div>

    {{-- Servicios dinámicos — vienen del admin --}}
    @if($services->isNotEmpty())
    <section class="bg-slate-800 p-8 rounded-2xl">
        <h2 class="text-2xl font-bold mb-8 text-white">Otros Servicios Técnicos</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($services as $service)
                <div class="p-6 bg-slate-900 rounded-xl shadow-sm border border-slate-800">
                    @if($service->image)
                    <div class="mb-4">
                        <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="w-full h-48 object-cover rounded-lg" loading="lazy">
                    </div>
                    @endif
                    <h3 class="font-bold text-lg text-white">{{ $service->title }}</h3>
                    <p class="text-slate-400 mt-2 text-sm leading-relaxed">{{ $service->description }}</p>
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ¿Por qué elegirnos? --}}
    <section class="mt-20">
        <h2 class="text-3xl font-bold text-center text-white mb-12">¿Por qué elegir nuestros servicios técnicos?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="shield-check" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Garantía de 15 Días</h3>
                <p class="text-sm text-slate-400">15 días de garantía en cada servicio técnico</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="clock" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Respuesta rápida</h3>
                <p class="text-sm text-slate-400">Respuesta en menos de 24 horas por WhatsApp y atención local</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="tag" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Precios publicados</h3>
                <p class="text-sm text-slate-400">Sabes cuánto pagas antes de que lleguemos</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="map-pin" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">A domicilio en Armenia</h3>
                <p class="text-sm text-slate-400">Vamos a tu casa u oficina en Armenia, Quindío</p>
            </div>
        </div>
    </section>

</div>
@endsection
