@extends('layouts.app')

@section('title', 'Ciberseguridad para negocios (muy pronto) | SMsoftware')
@section('description', 'Muy pronto: planes de ciberseguridad para negocios en Colombia con escaneo de vulnerabilidades, firewall, copias de seguridad y respuesta a incidentes.')

@section('content')
<div class="container mx-auto px-6 py-12">

    {{-- Intro: servicio en "próximamente" --}}
    <section class="mb-16 text-center">
        <span class="inline-flex items-center gap-2 bg-blue-900/40 border border-blue-500/50 text-blue-300 px-4 py-1.5 rounded-full text-sm font-semibold mb-6">
            <x-icon name="lock" class="h-4 w-4" />
            Muy pronto
        </span>
        <h1 class="text-4xl font-bold mb-6 text-white">Blindaje y Ciberseguridad</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Estamos preparando planes para proteger la página, los correos y los equipos de tu negocio.
            ¿Quieres ser de los primeros en saber cuándo estén listos?
        </p>
    </section>

    {{-- Planes con candado --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">

        {{-- Escudo Esencial --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 relative">
            <span class="absolute top-0 right-8 bg-slate-700 text-white px-3 py-1 text-xs font-bold rounded-b-lg">PRÓXIMAMENTE</span>
            <h2 class="text-xl font-bold text-white mb-2">Escudo Esencial</h2>
            <p class="text-sm text-slate-400 mb-4">Protección básica para evitar brechas comunes.</p>
            <p class="text-3xl font-black text-slate-400 mb-6 select-none"><span aria-hidden="true">$ •••••</span><span class="sr-only">Precio disponible muy pronto</span></p>
            <ul class="text-sm text-slate-300 space-y-3 mb-8">
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Escaneo de vulnerabilidades</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Configuración de Firewall básico</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Copias de seguridad diarias</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Certificado SSL activo</span></li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20quiero%20ser%20de%20los%20primeros%20en%20el%20plan%20Escudo%20Esencial%20de%20Ciberseguridad" target="_blank" rel="noopener"
               data-track="avisame" data-label="Escudo Esencial"
               class="block text-center bg-slate-700 text-white py-3 rounded-lg font-semibold hover:bg-slate-600 transition">
                Avísame cuando esté listo
            </a>
        </div>

        {{-- Defensa Proactiva --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 relative">
            <span class="absolute top-0 right-8 bg-slate-700 text-white px-3 py-1 text-xs font-bold rounded-b-lg">PRÓXIMAMENTE</span>
            <h2 class="text-xl font-bold text-white mb-2">Defensa Proactiva</h2>
            <p class="text-sm text-slate-400 mb-4">Monitoreo constante y blindaje avanzado.</p>
            <p class="text-3xl font-black text-slate-400 mb-6 select-none"><span aria-hidden="true">$ •••••</span><span class="sr-only">Precio disponible muy pronto</span></p>
            <ul class="text-sm text-slate-300 space-y-3 mb-8">
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Auditoría de seguridad trimestral</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Alertas si alguien intenta entrar</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Configuración segura de tu página</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Soporte técnico prioritario</span></li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20quiero%20ser%20de%20los%20primeros%20en%20el%20plan%20Defensa%20Proactiva%20de%20Ciberseguridad" target="_blank" rel="noopener"
               data-track="avisame" data-label="Defensa Proactiva"
               class="block text-center bg-slate-700 text-white py-3 rounded-lg font-semibold hover:bg-slate-600 transition">
                Avísame cuando esté listo
            </a>
        </div>

        {{-- Blindaje Total --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 relative">
            <span class="absolute top-0 right-8 bg-slate-700 text-white px-3 py-1 text-xs font-bold rounded-b-lg">PRÓXIMAMENTE</span>
            <h2 class="text-xl font-bold text-white mb-2">Blindaje Total</h2>
            <p class="text-sm text-slate-400 mb-4">Solución integral para empresas de alto riesgo.</p>
            <p class="text-3xl font-black text-slate-400 mb-6 select-none"><span aria-hidden="true">$ •••••</span><span class="sr-only">Precio disponible muy pronto</span></p>
            <ul class="text-sm text-slate-300 space-y-3 mb-8">
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Seguridad corporativa a medida</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Cumplimiento de la Ley 1581 de datos personales</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Te ayudamos a recuperar tu página si la atacan</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-blue-400" /><span>Capacitación para personal no técnico</span></li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20quiero%20ser%20de%20los%20primeros%20en%20el%20plan%20Blindaje%20Total%20de%20Ciberseguridad" target="_blank" rel="noopener"
               data-track="avisame" data-label="Blindaje Total"
               class="block text-center bg-slate-700 text-white py-3 rounded-lg font-semibold hover:bg-slate-600 transition">
                Avísame cuando esté listo
            </a>
        </div>
    </div>

    <section class="mt-20">
        <h2 class="text-3xl font-bold text-center text-white mb-12">Lo que se viene para tu negocio</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="lock" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Candado de seguridad</h3>
                <p class="text-sm text-slate-400">Conexión segura para quien visita tu página</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="shield" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Firewall</h3>
                <p class="text-sm text-slate-400">Bloquea los ataques más comunes a páginas web</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="database" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Copias de seguridad</h3>
                <p class="text-sm text-slate-400">Copias diarias de tu información</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="file-check" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Cumplimiento legal</h3>
                <p class="text-sm text-slate-400">Ley 1581 de datos personales en Colombia</p>
            </div>
        </div>
    </section>

</div>
@endsection
