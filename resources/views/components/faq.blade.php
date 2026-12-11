@props(['bg' => 'bg-slate-950'])
{{-- Preguntas frecuentes: en el inicio y debajo de los planes de Diseño Web (details nativo, no exclusivo) --}}
@php
    $preguntas = [
        '¿Cuánto se demora mi página web?' => 'Entre 2 y 5 días, según el plan: Básico de 2 a 3 días, Intermedio de 3 a 4 y Premium de 4 a 5. El tiempo cuenta desde que nos envías tu logo, tus fotos y tus textos.',
        '¿Qué incluye el precio y qué pago después?' => 'El precio del plan incluye el diseño de tu página, el dominio y el primer mes de hosting. El dominio lo registramos y administramos nosotros; si lo quieres a tu nombre, te lo transferimos. Desde el segundo mes, para mantener tu página en línea, está el Plan Mensual de $150.000, que cubre el hosting, la renovación del dominio, el mantenimiento y pequeños cambios.',
        '¿Puedo pedir cambios después de que la página esté lista?' => 'Sí. Antes de publicarla la revisas con nosotros y ajustamos lo necesario. Después, con el Plan Mensual hacemos pequeños cambios de texto e imágenes; los cambios grandes se cotizan aparte.',
        '¿Trabajan con negocios fuera de Armenia?' => 'Sí. Las páginas web las hacemos 100 % de forma remota para negocios de toda Colombia. El servicio técnico a domicilio sí es solo en Armenia, Quindío.',
        '¿Cómo es el pago?' => 'Pagas 50 % para empezar y 50 % al entregar, por transferencia o Nequi.',
    ];
@endphp
<section id="preguntas-frecuentes" {{ $attributes->merge(['class' => "py-20 {$bg}"]) }} aria-labelledby="preguntas-frecuentes-titulo">
    <div class="container mx-auto px-6 max-w-3xl">
        <h2 id="preguntas-frecuentes-titulo" class="text-3xl font-bold text-center text-white mb-4 text-balance">Preguntas frecuentes</h2>
        <p class="text-center text-slate-400 mb-10">Las dudas que más nos hacen. Toca una pregunta para ver la respuesta.</p>

        <div class="rounded-2xl border border-slate-800 bg-slate-900 divide-y divide-slate-800">
            @foreach ($preguntas as $pregunta => $respuesta)
                <details class="faq">
                    <summary class="flex cursor-pointer items-center gap-3 px-6 py-5 font-semibold text-white transition-colors hover:text-blue-400">{{ $pregunta }}</summary>
                    <p class="px-6 pb-6 pl-[3.25rem] text-slate-400 leading-relaxed text-pretty">{{ $respuesta }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
