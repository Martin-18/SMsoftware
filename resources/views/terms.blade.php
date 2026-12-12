@extends('layouts.app')

@section('title', 'Términos del servicio | SMsoftware')
@section('description', 'Términos del servicio de SMsoftware: precios, pagos, entrega, dominio, derecho de retracto, cancelación del Plan Mensual y garantía, según la ley colombiana.')

@section('content')
{{-- Términos del servicio (Ley 1480 de 2011). Completar con razón social y NIT cuando se registre la empresa. --}}
<div class="container mx-auto px-6 py-16 max-w-3xl">
    <p class="text-xs font-semibold tracking-widest uppercase text-blue-400">Ley 1480 de 2011</p>
    <h1 class="text-4xl font-bold text-white mt-3 mb-10">Términos del servicio</h1>

    <div class="space-y-10 text-slate-300 leading-relaxed max-w-[58ch] text-pretty">
        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">1. Quiénes somos</h2>
            <p><strong class="text-white">SMsoftware</strong> (nombre comercial en proceso de registro) ofrece diseño de páginas web y soporte técnico, con domicilio en Armenia, Quindío, Colombia.</p>
            <p>Correo: <a href="mailto:{{ config('mail.from.address') }}" class="text-blue-400 underline underline-offset-2 hover:text-blue-300">{{ config('mail.from.address') }}</a> · WhatsApp: +57 310 534 1232</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">2. Servicios</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li>Diseño de páginas web: Plan Básico, Intermedio y Premium.</li>
                <li>Plan Mensual: hosting, renovación del dominio, mantenimiento y pequeños cambios de texto e imágenes.</li>
                <li>Servicios técnicos a domicilio en Armenia.</li>
            </ul>
            <p>Lo que incluye cada plan es lo publicado en smsoftware.lat el día en que lo contratas.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">3. Precios y pagos</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li>Los precios están en pesos colombianos, como aparecen en la página.</li>
                <li>Diseño web: pagas 50&nbsp;% para empezar y 50&nbsp;% al entregar, por transferencia o Nequi.</li>
                <li>El precio del plan de diseño incluye la compra del dominio y el primer mes de hosting.</li>
                <li>Desde el segundo mes, para mantener la página en línea, el Plan Mensual cuesta $150.000 y se paga por adelantado cada mes.</li>
                <li>Si un mes no se paga dentro de los 5 días siguientes a la fecha de pago, la página se suspende hasta que se pague.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">4. Entrega</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li>Los días de entrega de cada plan cuentan desde que recibimos tu logo, fotos y textos.</li>
                <li>Antes de publicar, revisas la página con nosotros y ajustamos lo necesario.</li>
                <li>Tú respondes por tener los derechos de las fotos, textos y logos que nos envías.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">5. Dominio</h2>
            <p>El dominio se registra y se administra a nombre de SMsoftware como parte del servicio. Lo usas mientras el Plan Mensual esté activo. Si cancelas, el dominio no se renueva y vence en su fecha.</p>
            <p>Si quieres quedarte con el dominio, puedes pedir que te lo transfiramos antes de cancelar, pagando el costo de la transferencia.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">6. Derecho de retracto</h2>
            <p>Si contrataste por WhatsApp, correo o la página, puedes retractarte dentro de los 5 días hábiles siguientes a la contratación, siempre que no hayamos empezado el trabajo con tu autorización (artículo 47 de la Ley 1480 de 2011). Te devolvemos el dinero en un máximo de 15 días.</p>
            <p>Si el trabajo ya empezó con tu acuerdo, el retracto no aplica.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">7. Cancelación del Plan Mensual</h2>
            <p>Puedes cancelar cuando quieras escribiéndonos por WhatsApp o correo.</p>
            <ul class="list-disc pl-5 space-y-1">
                <li>Tu página sigue publicada hasta el último día del mes que ya pagaste.</li>
                <li>No hay reembolso del mes en curso.</li>
                <li>Después bajamos la página y el servicio termina: dejamos de alojarla, actualizarla, hacerle copias de seguridad y renovar el dominio.</li>
                <li>Si tu plan incluye el correo con tu dominio, ese correo también se cierra ese día; te avisamos antes para que guardes tus mensajes.</li>
                <li>Si nos la pides dentro de los 30 días siguientes, te enviamos una copia de los archivos de tu página (textos, imágenes y código).</li>
                <li>A los 30 días borramos para siempre los archivos, las copias y los datos de los formularios de tu página.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">8. Cancelación del diseño antes de la entrega</h2>
            <p>Si cancelas después de que empezamos, el anticipo del 50&nbsp;% cubre el trabajo ya hecho y no se devuelve. Si aún no habíamos empezado, aplica el derecho de retracto del punto 6.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">9. Garantía</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li>Servicios técnicos: 15 días de garantía en cada servicio.</li>
                <li>Diseño web: corregimos sin costo los errores de funcionamiento causados por nuestro trabajo.</li>
            </ul>
            <p>Esto no reemplaza la garantía legal de la Ley 1480 de 2011.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">10. Lo que no depende de nosotros</h2>
            <p>No respondemos por fallas de servicios de terceros ajenos a nuestro control (proveedor de hosting, WhatsApp, Google, pasarelas de pago), aunque haremos lo razonable para solucionarlas. Esto no limita los derechos que te da la ley.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">11. Datos personales</h2>
            <p>Tratamos tus datos según nuestra <a href="{{ route('privacy') }}" class="text-blue-400 underline underline-offset-2 hover:text-blue-300">Política de tratamiento de datos</a>. En las páginas que alojamos para ti, tú eres el responsable de los datos que llegan por sus formularios y nosotros los tratamos solo para prestarte el servicio.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">12. Cambios y ley aplicable</h2>
            <p>Podemos actualizar estos términos; la versión vigente es la publicada aquí con su fecha. Se rigen por la ley colombiana. Puedes presentar quejas ante la Superintendencia de Industria y Comercio (SIC).</p>
        </section>

        <p class="text-sm text-slate-400">Vigentes desde el 10 de diciembre de 2026.</p>
    </div>
</div>
@endsection
