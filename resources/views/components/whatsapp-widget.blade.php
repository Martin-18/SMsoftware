@php
    // Un solo toque: abre WhatsApp con un mensaje según la página en la que está la persona
    $mensaje = match (request()->route()?->getName()) {
        'design' => 'Hola, vi los planes de páginas web y quiero información',
        'technical.services' => 'Hola, necesito un servicio técnico para mi computador',
        'cybersecurity' => 'Hola, quiero saber de los planes de ciberseguridad',
        default => 'Hola, quiero información sobre SMsoftware',
    };
@endphp
@unless (request()->routeIs('contact'))
{{-- En Contacto no se muestra: ahí ya está el botón grande de WhatsApp. Va en un <aside> para que los lectores de pantalla lo ubiquen --}}
<aside aria-label="Escribir por WhatsApp">
<a id="whatsapp-float" href="https://wa.me/573105341232?text={{ rawurlencode($mensaje) }}" target="_blank" rel="noopener"
   aria-label="Escribir a SMsoftware por WhatsApp. Responde en menos de 24 horas" title="Responde en menos de 24 horas"
   class="fixed bottom-4 right-4 z-50 flex h-14 w-14 items-center justify-center rounded-full bg-green-700 text-white shadow-lg transition hover:bg-green-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-green-700 md:bottom-6 md:right-6 md:h-16 md:w-16">
    <x-icon name="whatsapp" class="h-7 w-7 md:h-8 md:w-8" />
</a>
</aside>
@endunless
