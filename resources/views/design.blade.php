@extends('layouts.app')

@section('title', 'Diseño de páginas web económicas en Colombia | SMsoftware')
@section('description', 'Páginas web económicas para emprendedores y negocios en toda Colombia: planes desde $499.000 con entrega en pocos días y mantenimiento mensual opcional.')

@push('structured-data')
    <x-service-schema
        name="Diseño de páginas web"
        description="Páginas web profesionales y económicas para emprendedores y negocios de toda Colombia, con trabajo 100 % remoto."
        :area="['@type' => 'Country', 'name' => 'Colombia']"
        :offers="[
            'Plan Básico – Presencia Web' => 499000,
            'Plan Intermedio – Crecimiento Digital' => 799000,
            'Plan Premium – Presencia Profesional' => 1199000,
            'Plan Mensual – Hosting, dominio y mantenimiento' => ['price' => 150000, 'unit' => 'MON'],
        ]" />
@endpush

@section('content')
<div class="container mx-auto px-6 py-12">

    {{-- Intro --}}
    <section class="mb-16 text-center">
        <h1 class="text-4xl font-bold mb-6 text-white">Diseño de páginas web económicas</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
            Creamos tu página web profesional, administrable y adaptada al celular, sin importar en qué ciudad de Colombia estés:
            trabajamos 100 % de forma remota.
        </p>
    </section>

    {{-- Comparación de precios con el mercado --}}
    <section class="max-w-3xl mx-auto mb-16 bg-blue-950/40 border border-blue-800/60 rounded-2xl p-6 md:p-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-3">💰 Mucho más barato que la competencia</h2>
        <p class="text-slate-300 leading-relaxed">
            En Colombia, una página web suele costar entre <strong class="text-white">$1.800.000 y $7.500.000</strong>.
            Con SMsoftware tu página web profesional empieza en <strong class="text-blue-400">$499.000</strong>:
            precios demasiado asequibles, pensados para emprendedores y negocios que están creciendo.
        </p>
        <p class="text-xs text-slate-400 mt-3">Rangos de referencia de guías de precios del mercado colombiano en 2026.</p>
    </section>

    {{-- Planes --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">
        {{-- Plan Básico --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 ">
            <h2 class="text-xl font-bold text-white">PLAN BÁSICO – "Presencia Web"</h2>
            <p class="text-3xl font-black text-blue-600 my-4">$499.000 COP</p>
            <p class="text-sm text-slate-400 mb-6">Ideal para emprendedores y marcas personales.</p>
            <ul class="text-sm text-slate-400 space-y-3 mb-8">
                <li>✅ Diseño web personalizado (1 a 3 secciones)</li>
                <li>✅ Adaptación a todos los dispositivos (responsive)</li>
                <li>✅ Integración con redes sociales</li>
                <li>✅ Botón de contacto directo</li>
                <li>✅ Certificado SSL (candado de seguridad)</li>
                <li>✅ Compra del dominio y primer mes de hosting</li>
                <li>✅ Entrega en 2 a 3 días</li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20me%20interesa%20el%20Plan%20Básico%20de%20Diseño"
               class="block text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Seleccionar Plan
            </a>
        </div>

        {{-- Plan Intermedio --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border-2 border-blue-600 relative">
            <span class="absolute top-0 right-0 bg-blue-500 text-white px-3 py-1 text-xs font-bold rounded-bl-lg">POPULAR</span>
            <h2 class="text-xl font-bold text-white">PLAN INTERMEDIO – "Crecimiento Digital"</h2>
            <p class="text-3xl font-black text-blue-600 my-4">$799.000 COP</p>
            <ul class="text-sm text-slate-400 space-y-3 mb-8">
                <li>✅ Incluye todos los servicios del Plan Básico</li>
                <li>✅ Diseño web profesional (hasta 5 secciones)</li>
                <li>✅ Diseño 100% responsive</li>
                <li>✅ Menú de navegación personalizado</li>
                <li>✅ Galería de imágenes o portafolio</li>
                <li>✅ Formularios protegidos contra spam</li>
                <li>✅ Integración con base de datos</li>
                <li>✅ Panel de administrador para gestionar contenido</li>
                <li>✅ Panel de estadísticas (visitas, productos)</li>
                <li>✅ Entrega en 3 a 4 días</li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20me%20interesa%20el%20Plan%20Intermedio%20de%20Diseño"
               class="block text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Seleccionar Plan
            </a>
        </div>

        {{-- Plan Premium --}}
        <div class="bg-slate-900 p-8 rounded-2xl shadow-sm border border-slate-800 ">
            <h2 class="text-xl font-bold text-white">PLAN PREMIUM – "Presencia Profesional"</h2>
            <p class="text-3xl font-black text-blue-600 my-4">$1.199.000 COP</p>
            <ul class="text-sm text-slate-400 space-y-3 mb-8">
                <li>✅ Incluye todos los servicios del Plan Intermedio</li>
                <li>✅ Diseño avanzado (hasta 7+ secciones)</li>
                <li>✅ Menú con animaciones suaves</li>
                <li>✅ Integración con Google Maps y horario</li>
                <li>✅ Optimización SEO básica</li>
                <li>✅ Formulario de contacto con envío automático</li>
                <li>✅ Entrega en 4 a 5 días</li>
            </ul>
            <a href="https://wa.me/573105341232?text=Hola,%20me%20interesa%20el%20Plan%20Premium%20de%20Diseño"
               class="block text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Seleccionar Plan
            </a>
        </div>
    </div>

    {{-- Plan mensual: se suma a cualquier plan de diseño --}}
    <section class="mb-20 bg-slate-900 rounded-2xl border border-blue-800/60 p-8 md:p-10 grid grid-cols-1 lg:grid-cols-[1fr_1.2fr_auto] gap-8 items-center">
        <div>
            <h2 class="text-xl font-bold text-white">PLAN MENSUAL – "Tu página siempre al día"</h2>
            <p class="text-3xl font-black text-blue-600 my-4">$150.000 COP <span class="text-lg font-semibold text-slate-400">/ mes</span></p>
            <p class="text-sm text-slate-400">Se suma a cualquier plan de diseño para que no te preocupes por nada después de la entrega.</p>
        </div>
        <ul class="text-sm text-slate-400 space-y-3">
            <li>✅ Hosting de tu página web</li>
            <li>✅ Renovación del dominio</li>
            <li>✅ Mantenimiento y actualizaciones</li>
            <li>✅ Pequeños cambios de texto e imágenes</li>
        </ul>
        <a href="https://wa.me/573105341232?text=Hola,%20me%20interesa%20el%20Plan%20Mensual%20de%20mantenimiento"
           class="block text-center bg-blue-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-blue-700 transition whitespace-nowrap">
            Seleccionar Plan
        </a>
    </section>

    {{-- Servicios dinámicos — vienen del admin, no de la vista --}}
    @if($services->isNotEmpty())
    <section class="bg-slate-800 p-8 rounded-2xl ">
        <h2 class="text-2xl font-bold mb-8 text-white">Servicios Complementarios</h2>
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

    {{-- Características adicionales --}}
    <section class="mt-20">
        <h2 class="text-3xl font-bold text-center text-white mb-12">¿Por qué elegir nuestro diseño web?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center p-6">
                <div class="text-4xl mb-4">📱</div>
                <h3 class="font-bold text-white mb-2">100% Responsive</h3>
                <p class="text-sm text-slate-400">Se adapta perfectamente a cualquier dispositivo</p>
            </div>
            <div class="text-center p-6">
                <div class="text-4xl mb-4">⚡</div>
                <h3 class="font-bold text-white mb-2">Ultra Rápido</h3>
                <p class="text-sm text-slate-400">Optimizado para cargar en segundos</p>
            </div>
            <div class="text-center p-6">
                <div class="text-4xl mb-4">🔍</div>
                <h3 class="font-bold text-white mb-2">SEO Optimizado</h3>
                <p class="text-sm text-slate-400">Preparado para posicionamiento en buscadores</p>
            </div>
            <div class="text-center p-6">
                <div class="text-4xl mb-4">🛠️</div>
                <h3 class="font-bold text-white mb-2">Fácil de Administrar</h3>
                <p class="text-sm text-slate-400">Panel intuitivo para gestionar tu contenido</p>
            </div>
        </div>
    </section>

</div>
@endsection