@extends('layouts.app')

@section('title', 'Diseño de páginas web económicas en Colombia | SMsoftware')
@section('description', 'Páginas web para emprendedores y negocios de toda Colombia: planes desde $499.000, listos en 2 a 5 días, y Plan Mensual de $150.000 con hosting, dominio y cambios pequeños.')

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

@php
    $whatsapp = fn (string $texto): string => 'https://wa.me/573105341232?text='.rawurlencode($texto);
    $check = 'mt-0.5 h-4 w-4 shrink-0 text-blue-400';
    $boton = 'mt-auto inline-flex items-center justify-center gap-2 bg-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-blue-500 transition text-center';
@endphp

@section('content')
<div class="container mx-auto px-6 py-12">

    {{-- Intro --}}
    <section class="mb-16 text-center">
        <h1 class="text-4xl font-bold mb-6 text-white text-balance">Diseño de páginas web económicas</h1>
        <p class="text-lg text-slate-400 max-w-2xl mx-auto text-pretty">
            Creamos tu página web profesional, adaptada al celular y lista en pocos días, sin importar en qué ciudad de Colombia estés:
            trabajamos 100 % de forma remota.
        </p>
    </section>

    {{-- Precio: comparación honesta, con la mensualidad incluida --}}
    <section class="max-w-3xl mx-auto mb-16 bg-blue-950/40 border border-blue-800/60 rounded-2xl p-6 md:p-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-3 text-balance">Precio claro desde el primer día</h2>
        <p class="text-slate-300 leading-relaxed text-pretty max-w-[58ch] mx-auto">
            Las agencias publican páginas sencillas desde <strong class="text-white">$1.500.000</strong> y tardan semanas.
            Con SMsoftware tu página empieza en <strong class="text-blue-400">$499.000</strong>, queda lista en 2 a 5 días
            y después pagas <strong class="text-white">$150.000 al mes</strong> con hosting, dominio y cambios pequeños incluidos.
            Precios pensados para negocios que están empezando.
        </p>
        <p class="text-xs text-slate-400 mt-3">Precio de agencias tomado de tarifas publicadas en 2026.</p>
    </section>

    {{-- Planes --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-14">
        {{-- Plan Básico --}}
        <div class="bg-slate-900 p-8 rounded-2xl border border-slate-800 flex flex-col">
            <h2 class="text-xl font-bold text-white">Plan Básico · Presencia Web</h2>
            <p class="text-sm text-slate-400 mt-2 lg:min-h-[2.5rem]">Para emprendedores que venden por Instagram o WhatsApp.</p>
            <p class="text-3xl font-black text-blue-400 mt-4">$499.000 COP</p>
            <p class="text-sm text-slate-400 mt-1">+ $150.000/mes desde el 2.º mes</p>
            <ul class="text-sm text-slate-300 space-y-3 my-8">
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Diseño web personalizado (1 a 3 secciones)</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Se adapta a celulares, tabletas y computadores</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Integración con redes sociales y botón de WhatsApp</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Certificado SSL (candado de seguridad)</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>SEO básico para aparecer en Google</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Dominio incluido: lo registramos y administramos nosotros; si lo quieres a tu nombre, te lo transferimos</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Primer mes de hosting</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Entrega en 2 a 3 días</span></li>
            </ul>
            <a href="{{ $whatsapp('Hola, me interesa el Plan Básico de diseño web') }}" target="_blank" rel="noopener" class="{{ $boton }}">
                <x-icon name="whatsapp" class="h-5 w-5 shrink-0" />Pedir el Plan Básico por WhatsApp
            </a>
        </div>

        {{-- Plan Intermedio --}}
        <div class="bg-slate-900 p-8 rounded-2xl border-2 border-blue-600 relative flex flex-col">
            <span class="absolute -top-3 left-8 bg-blue-700 text-white px-3 py-1 text-xs font-bold rounded-full">Recomendado para mostrar productos o trabajos</span>
            <h2 class="text-xl font-bold text-white">Plan Intermedio · Crecimiento Digital</h2>
            <p class="text-sm text-slate-400 mt-2 lg:min-h-[2.5rem]">Para tiendas y negocios que quieren mostrar sus productos o trabajos.</p>
            <p class="text-3xl font-black text-blue-400 mt-4">$799.000 COP</p>
            <p class="text-sm text-slate-400 mt-1">+ $150.000/mes desde el 2.º mes</p>
            <ul class="text-sm text-slate-300 space-y-3 my-8">
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Todo lo del Plan Básico</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Hasta 5 secciones con menú propio</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Galería de imágenes o portafolio</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Catálogo de productos o servicios con pedido por WhatsApp</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Correo con tu dominio (1 cuenta, por ejemplo contacto@tunegocio.com)</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Google Maps y horario de atención</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Formularios protegidos contra spam</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Panel de administrador para cambiar tu contenido</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Panel de estadísticas (visitas y productos)</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Entrega en 3 a 4 días</span></li>
            </ul>
            <a href="{{ $whatsapp('Hola, me interesa el Plan Intermedio de diseño web') }}" target="_blank" rel="noopener" class="{{ $boton }}">
                <x-icon name="whatsapp" class="h-5 w-5 shrink-0" />Pedir el Plan Intermedio por WhatsApp
            </a>
        </div>

        {{-- Plan Premium --}}
        <div class="bg-slate-900 p-8 rounded-2xl border border-slate-800 flex flex-col">
            <h2 class="text-xl font-bold text-white">Plan Premium · Presencia Profesional</h2>
            <p class="text-sm text-slate-400 mt-2 lg:min-h-[2.5rem]">Para consultorios, spas, hoteles y negocios que reciben visitas: reservas en línea y versión en inglés.</p>
            <p class="text-3xl font-black text-blue-400 mt-4">$1.199.000 COP</p>
            <p class="text-sm text-slate-400 mt-1">+ $150.000/mes desde el 2.º mes</p>
            <ul class="text-sm text-slate-300 space-y-3 my-8">
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Todo lo del Plan Intermedio</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Diseño avanzado (7 secciones o más)</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Reservas o citas en línea que te llegan por WhatsApp y correo</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Página en español e inglés, para turistas y clientes extranjeros</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Formulario de contacto con envío automático</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Menú con animaciones suaves</span></li>
                <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Entrega en 4 a 5 días</span></li>
            </ul>
            <a href="{{ $whatsapp('Hola, me interesa el Plan Premium de diseño web') }}" target="_blank" rel="noopener" class="{{ $boton }}">
                <x-icon name="whatsapp" class="h-5 w-5 shrink-0" />Pedir el Plan Premium por WhatsApp
            </a>
        </div>
    </div>

    {{-- Qué cambia entre planes: lo que antes había que recordar de tarjeta en tarjeta --}}
    <section class="mb-10 max-w-4xl mx-auto" aria-labelledby="comparar-titulo">
        <h2 id="comparar-titulo" class="text-2xl font-bold text-white mb-6 text-center text-balance">¿Qué cambia entre planes?</h2>
        <div class="overflow-x-auto rounded-2xl border border-slate-800">
            <table class="w-full text-sm text-left">
                <caption class="sr-only">Diferencias entre los planes Básico, Intermedio y Premium</caption>
                <thead class="bg-slate-900 text-white">
                    <tr>
                        <th scope="col" class="px-2 sm:px-4 py-3 font-semibold"><span class="sr-only">Característica</span></th>
                        <th scope="col" class="px-2 sm:px-4 py-3 font-semibold">Básico</th>
                        <th scope="col" class="px-2 sm:px-4 py-3 font-semibold">Intermedio</th>
                        <th scope="col" class="px-2 sm:px-4 py-3 font-semibold">Premium</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @foreach ([
                        ['Secciones', '1 a 3', 'Hasta 5', '7 o más'],
                        ['Galería o portafolio', false, true, true],
                        ['Catálogo con pedido por WhatsApp', false, true, true],
                        ['Correo con tu dominio', false, true, true],
                        ['Panel para cambiar tu contenido', false, true, true],
                        ['Google Maps y horario', false, true, true],
                        ['Reservas o citas en línea', false, false, true],
                        ['Página en inglés', false, false, true],
                        ['Entrega', '2 a 3 días', '3 a 4 días', '4 a 5 días'],
                    ] as [$fila, $basico, $intermedio, $premium])
                        <tr>
                            <th scope="row" class="px-2 sm:px-4 py-3 font-medium text-white">{{ $fila }}</th>
                            @foreach ([$basico, $intermedio, $premium] as $valor)
                                <td class="px-2 sm:px-4 py-3">
                                    @if ($valor === true)
                                        <x-icon name="check" class="h-5 w-5 text-blue-400" /><span class="sr-only">Incluido</span>
                                    @elseif ($valor === false)
                                        <span aria-hidden="true" class="text-slate-500">—</span><span class="sr-only">No incluido</span>
                                    @else
                                        {{ $valor }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Pago y retracto junto a la decisión (términos, puntos 3 y 6) --}}
    <p class="mb-20 max-w-3xl mx-auto text-center text-sm text-slate-400 text-pretty">
        Pagas 50&nbsp;% al empezar y 50&nbsp;% al entregar, por transferencia o Nequi. Si contratas a distancia y aún no hemos empezado,
        tienes 5 días hábiles para retractarte. <a href="{{ route('terms') }}" class="font-semibold text-blue-400 hover:text-blue-300 underline underline-offset-4">Ver los términos</a>
    </p>

    {{-- Plan mensual: necesario desde el segundo mes (términos, punto 3) --}}
    <section class="mb-20 bg-slate-900 rounded-2xl border border-blue-800/60 p-8 md:p-10 grid grid-cols-1 lg:grid-cols-[1fr_1.2fr] gap-8 items-center">
        <div>
            <h2 class="text-xl font-bold text-white">Plan Mensual · Tu página siempre en línea</h2>
            <p class="text-3xl font-black text-blue-400 my-4">$150.000 COP <span class="text-lg font-semibold text-slate-400">/ mes</span></p>
            <p class="text-sm text-slate-300 text-pretty">Desde el segundo mes es necesario para mantener tu página publicada. Se paga por adelantado cada mes.</p>
            <a href="{{ route('terms') }}" class="inline-flex items-center gap-1 mt-3 text-sm font-semibold text-blue-400 hover:text-blue-300 py-2">Ver las condiciones <x-icon name="arrow-right" class="h-4 w-4" /></a>
        </div>
        <ul class="text-sm text-slate-300 space-y-3">
            <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Hosting de tu página web</span></li>
            <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Renovación del dominio</span></li>
            <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Mantenimiento y actualizaciones</span></li>
            <li class="flex items-start gap-2"><x-icon name="check" :class="$check" /><span>Pequeños cambios de texto e imágenes</span></li>
        </ul>
    </section>

    {{-- Portafolio público: páginas de ejemplo de negocios inventados (config/ejemplos.php) --}}
    <section id="portafolio" class="mb-20" aria-labelledby="portafolio-titulo">
        <div class="text-center mb-10">
            <h2 id="portafolio-titulo" class="text-3xl font-bold text-white mb-3 text-balance">Portafolio: así puede verse tu página</h2>
            <p class="text-slate-400 max-w-2xl mx-auto">Páginas de ejemplo que hicimos para mostrar lo que incluye cada plan. Ábrelas desde tu celular.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            @foreach ($ejemplos as $ejemplo)
                <article class="group bg-slate-900 rounded-2xl border border-slate-800 overflow-hidden hover:border-blue-600 transition">
                    <a href="{{ $ejemplo['url'] }}" target="_blank" rel="noopener" class="block overflow-hidden" aria-label="Ver la página de ejemplo de {{ $ejemplo['nombre'] }}">
                        <img src="{{ asset($ejemplo['imagen']) }}" alt="Página de ejemplo de {{ $ejemplo['nombre'] }}, {{ $ejemplo['tipo'] }} en {{ $ejemplo['lugar'] }}"
                             width="800" height="500" loading="lazy" decoding="async"
                             class="w-full aspect-[8/5] object-cover object-top transition duration-300 group-hover:scale-[1.02]">
                    </a>
                    <div class="p-6">
                        <p class="text-xs font-semibold text-blue-400">Página de ejemplo · {{ $ejemplo['tipo'] }} en {{ $ejemplo['lugar'] }}</p>
                        <h3 class="text-xl font-bold text-white mt-1">{{ $ejemplo['nombre'] }}</h3>
                        <p class="text-slate-400 mt-2 text-sm leading-relaxed">{{ $ejemplo['descripcion'] }}</p>
                        <a href="{{ $ejemplo['url'] }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 mt-2 py-3 text-sm font-semibold text-blue-400 hover:text-blue-300 transition">
                            Ver la página <span aria-hidden="true">↗</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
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

    {{-- Lo que traen todas las páginas, con el plan que incluye cada cosa --}}
    <section class="mt-20">
        <h2 class="text-3xl font-bold text-center text-white mb-12 text-balance">¿Por qué elegir nuestro diseño web?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="smartphone" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Se ve bien en el celular</h3>
                <p class="text-sm text-slate-400">Se adapta a cualquier pantalla, porque la mayoría de tus clientes te verá desde el teléfono.</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="zap" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Carga rápido</h3>
                <p class="text-sm text-slate-400">Optimizada para abrir en segundos, incluso con datos móviles.</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="search" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Lista para Google</h3>
                <p class="text-sm text-slate-400">Dominio propio, certificado SSL y SEO básico en todos los planes.</p>
            </div>
            <div class="text-center p-6">
                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-800 text-blue-400"><x-icon name="pencil" class="h-6 w-6" /></div>
                <h3 class="font-bold text-white mb-2">Cambios incluidos</h3>
                <p class="text-sm text-slate-400">Con el Plan Mensual hacemos pequeños cambios de texto e imágenes.</p>
            </div>
        </div>
    </section>

</div>

<x-faq bg="bg-slate-950" />

{{-- Cierre: la decisión se toma por WhatsApp --}}
<section class="bg-blue-700 text-white py-16">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-4 text-balance">¿Cuál plan te sirve?</h2>
        <p class="text-blue-100 mb-8 max-w-lg mx-auto text-pretty">Cuéntanos de tu negocio y te recomendamos uno. Te respondemos en menos de 24 horas.</p>
        <a href="{{ $whatsapp('Hola, quiero que me recomienden un plan de página web para mi negocio') }}" target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 bg-white text-green-800 font-semibold px-8 py-3 rounded-lg hover:bg-green-50 transition">
            <x-icon name="whatsapp" class="h-5 w-5" />Escríbenos por WhatsApp
        </a>
    </div>
</section>
@endsection
