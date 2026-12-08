@extends('layouts.app')

@section('title', 'Ciberseguridad para negocios (muy pronto) | SMsoftware')
@section('description', 'Muy pronto: planes de ciberseguridad para negocios en Colombia con escaneo de vulnerabilidades, firewall, copias de seguridad y respuesta a incidentes.')

@section('content')
<div class="container mx-auto px-6 py-12">

    {{-- Intro: servicio en "próximamente" --}}
    <section class="mb-16 text-center">
        <span class="inline-flex items-center gap-2 bg-blue-900/40 border border-blue-500/50 text-blue-300 px-4 py-1.5 rounded-full text-sm font-semibold mb-6">
            <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
            🔒 Muy pronto
        </span>
        <h1 class="text-4xl font-bold mb-6 text-white">Blindaje y Ciberseguridad</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Estamos preparando algo grande para proteger tu negocio de las amenazas más sofisticadas.
            Muy pronto podrás blindar tus activos digitales con nosotros. ¿Quieres ser de los primeros?
        </p>
    </section>

    {{-- Planes con candado --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">

        {{-- Escudo Esencial --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 relative">
            <span class="absolute top-0 right-8 bg-slate-700 text-white px-3 py-1 text-xs font-bold rounded-b-lg">PRÓXIMAMENTE</span>
            <h2 class="text-xl font-bold text-white mb-2">🔒 Escudo Esencial</h2>
            <p class="text-sm text-slate-400 mb-4">Protección básica para evitar brechas comunes.</p>
            <p class="text-3xl font-black text-slate-600 mb-6 select-none" aria-label="Precio disponible muy pronto">$ •••••</p>
            <ul class="text-sm text-slate-400 space-y-3 mb-8">
                <li>🛡️ Escaneo de vulnerabilidades</li>
                <li>🔒 Configuración de Firewall básico</li>
                <li>💾 Copias de seguridad diarias</li>
                <li>✅ Certificado SSL activo</li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20quiero%20ser%20de%20los%20primeros%20en%20el%20plan%20Escudo%20Esencial%20de%20Ciberseguridad"
               data-track="avisame" data-label="Escudo Esencial"
               class="block text-center bg-slate-700 text-white py-3 rounded-lg font-semibold hover:bg-slate-600 transition">
                Avísame cuando esté listo 🔔
            </a>
        </div>

        {{-- Defensa Proactiva --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-lg border-2 border-blue-500 relative">
            <span class="absolute top-0 right-8 bg-blue-500 text-white px-3 py-1 text-xs font-bold rounded-b-lg">PRÓXIMAMENTE</span>
            <h2 class="text-xl font-bold text-white mb-2">🔒 Defensa Proactiva</h2>
            <p class="text-sm text-slate-400 mb-4">Monitoreo constante y blindaje avanzado.</p>
            <p class="text-3xl font-black text-slate-600 mb-6 select-none" aria-label="Precio disponible muy pronto">$ •••••</p>
            <ul class="text-sm text-slate-400 space-y-3 mb-8">
                <li>🔍 Auditoría de seguridad trimestral</li>
                <li>🚀 Detección de intrusos (IDS)</li>
                <li>⚙️ Optimización de cabeceras de seguridad</li>
                <li>📞 Soporte técnico prioritario</li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20quiero%20ser%20de%20los%20primeros%20en%20el%20plan%20Defensa%20Proactiva%20de%20Ciberseguridad"
               data-track="avisame" data-label="Defensa Proactiva"
               class="block text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Avísame cuando esté listo 🔔
            </a>
        </div>

        {{-- Blindaje Total --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 relative">
            <span class="absolute top-0 right-8 bg-slate-700 text-white px-3 py-1 text-xs font-bold rounded-b-lg">PRÓXIMAMENTE</span>
            <h2 class="text-xl font-bold text-white mb-2">🔒 Blindaje Total</h2>
            <p class="text-sm text-slate-400 mb-4">Solución integral para empresas de alto riesgo.</p>
            <p class="text-3xl font-black text-slate-600 mb-6 select-none" aria-label="Precio disponible muy pronto">$ •••••</p>
            <ul class="text-sm text-slate-400 space-y-3 mb-8">
                <li>🏢 Seguridad corporativa a medida</li>
                <li>⚖️ Cumplimiento normativo (GDPR/Ley 1581)</li>
                <li>⚡ Respuesta a incidentes 24/7</li>
                <li>🎓 Capacitación para personal no técnico</li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20quiero%20ser%20de%20los%20primeros%20en%20el%20plan%20Blindaje%20Total%20de%20Ciberseguridad"
               data-track="avisame" data-label="Blindaje Total"
               class="block text-center bg-slate-700 text-white py-3 rounded-lg font-semibold hover:bg-slate-600 transition">
                Avísame cuando esté listo 🔔
            </a>
        </div>
    </div>

    <section class="mt-20">
        <h2 class="text-3xl font-bold text-center text-white mb-12">Lo que se viene para tu negocio</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center p-6">
                <div class="text-4xl mb-4">🔒</div>
                <h3 class="font-bold text-white mb-2">Encriptación SSL</h3>
                <p class="text-sm text-slate-400">Conexiones seguras para tus usuarios</p>
            </div>
            <div class="text-center p-6">
                <div class="text-4xl mb-4">🛡️</div>
                <h3 class="font-bold text-white mb-2">Firewall Avanzado</h3>
                <p class="text-sm text-slate-400">Protección contra ataques DDoS y SQL Injection</p>
            </div>
            <div class="text-center p-6">
                <div class="text-4xl mb-4">🔄</div>
                <h3 class="font-bold text-white mb-2">Backup Automático</h3>
                <p class="text-sm text-slate-400">Copias de seguridad diarias de tu información</p>
            </div>
            <div class="text-center p-6">
                <div class="text-4xl mb-4">📋</div>
                <h3 class="font-bold text-white mb-2">Cumplimiento Legal</h3>
                <p class="text-sm text-slate-400">Ley 1581 de Habeas Data Colombia</p>
            </div>
        </div>
    </section>

</div>
@endsection
