@extends('layouts.app')

@section('title', 'Política de tratamiento de datos | SMsoftware')
@section('description', 'Política de tratamiento de datos personales de SMsoftware según la Ley 1581 de 2012: qué datos recogemos, para qué los usamos y cómo ejercer tus derechos.')

@section('content')
{{-- Texto base de la política (Ley 1581 de 2012 y Decreto 1377 de 2013). Completar con NIT, nombre legal y dirección de correspondencia cuando exista la empresa. --}}
<div class="container mx-auto px-6 py-16 max-w-3xl">
    <p class="text-xs font-semibold tracking-widest uppercase text-blue-400">Ley 1581 de 2012</p>
    <h1 class="text-4xl font-bold text-white mt-3 mb-10">Política de tratamiento de datos personales</h1>

    <div class="space-y-10 text-slate-300 leading-relaxed max-w-[58ch] text-pretty">
        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">1. Responsable del tratamiento</h2>
            <p><strong class="text-white">SMsoftware</strong>, nombre comercial en proceso de registro, con domicilio en Armenia, Quindío, Colombia.</p>
            <p>Correo: <a href="mailto:{{ config('mail.from.address') }}" class="text-blue-400 underline underline-offset-2 hover:text-blue-300">{{ config('mail.from.address') }}</a> · WhatsApp: +57 310 534 1232</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">2. Datos que recogemos</h2>
            <p>A través del formulario de contacto recogemos tu nombre, correo electrónico, teléfono (opcional), el servicio que te interesa y el mensaje que nos escribes, junto con la fecha en que autorizaste su tratamiento. No pedimos datos sensibles ni datos de menores de edad.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">3. Para qué los usamos</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li>Responder tu mensaje y preparar la cotización que solicitas.</li>
                <li>Contactarte sobre esa solicitud por correo, teléfono o WhatsApp.</li>
                <li>Cumplir las obligaciones del contrato si decides contratar un servicio.</li>
            </ul>
            <p>No vendemos ni compartimos tus datos con terceros. Nuestros proveedores de hosting y correo los almacenan por cuenta nuestra y solo para estas finalidades.</p>
            <p>Los datos se guardan en los servidores de nuestro proveedor de hosting, ubicados fuera de Colombia (Estados Unidos). Ese proveedor actúa como encargado: solo los guarda por cuenta nuestra y no puede usarlos para nada más.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">4. Tus derechos</h2>
            <p>Como titular de los datos puedes:</p>
            <ul class="list-disc pl-5 space-y-1">
                <li>Conocer, actualizar y rectificar tus datos personales.</li>
                <li>Pedir prueba de la autorización que nos diste.</li>
                <li>Saber cómo hemos usado tus datos.</li>
                <li>Revocar la autorización o pedir que eliminemos tus datos.</li>
                <li>Presentar quejas ante la Superintendencia de Industria y Comercio.</li>
                <li>Acceder a tus datos de forma gratuita.</li>
            </ul>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">5. Cómo ejercerlos</h2>
            <p>Escríbenos a <a href="mailto:{{ config('mail.from.address') }}" class="text-blue-400 underline underline-offset-2 hover:text-blue-300">{{ config('mail.from.address') }}</a> indicando tu nombre y lo que solicitas. Respondemos las consultas en un máximo de 10 días hábiles, prorrogables por 5 días hábiles, y los reclamos en un máximo de 15 días hábiles, prorrogables por 8 días hábiles, como establece la ley. Si necesitamos la prórroga, te avisamos antes del vencimiento y te explicamos el motivo.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">6. Conservación y cookies</h2>
            <p>Los mensajes del formulario de contacto se guardan hasta 12 meses; si no contratas ningún servicio, después se borran automáticamente. Si contratas, conservamos los datos necesarios mientras dure la relación comercial y el tiempo que exija la ley. Este sitio solo usa las cookies técnicas necesarias para que el formulario funcione de forma segura.</p>
            <p>También llevamos estadísticas anónimas de visitas: qué páginas se ven, de qué sitio llegas, si usas celular o computador y los clics en los botones de WhatsApp. Solo contamos una visita cuando el navegador muestra que hay una persona viendo la página (estuvo visible unos segundos o hubo desplazamiento); los robots y buscadores no se cuentan. No usamos cookies para esto ni guardamos tu dirección IP: para contar visitantes usamos un código diario generado al azar que se descarta a los dos días, así que no permite identificarte.</p>
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold text-white">7. Páginas que alojamos para nuestros clientes</h2>
            <p>En las páginas web que diseñamos y alojamos para nuestros clientes, cada cliente es el responsable de los datos que llegan por los formularios de su página. SMsoftware actúa como encargado: tratamos esos datos solo por cuenta del cliente y para prestarle el servicio, y los borramos 30 días después de que termina el servicio. Si dejaste tus datos en la página de uno de nuestros clientes, ejerce tus derechos directamente ante ese negocio.</p>
        </section>

        <p>Las condiciones de nuestros servicios están en los <a href="{{ route('terms') }}" class="text-blue-400 underline underline-offset-2 hover:text-blue-300">Términos del servicio</a>.</p>

        <p class="text-sm text-slate-400">Vigente desde el 2 de diciembre de 2026. Última actualización: 10 de diciembre de 2026.</p>
    </div>
</div>
@endsection
