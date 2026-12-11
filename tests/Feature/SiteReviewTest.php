<?php

use App\Models\Contact;
use Illuminate\Support\Facades\Mail;

// Cambios de la revisión de diseño (impeccable + taste-skill), diciembre de 2026.

// ─── WhatsApp primero

test('the home hero sends people to WhatsApp first and to the plans second', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['Escríbenos por WhatsApp', 'Ver planes y precios'])
        ->assertSee('https://wa.me/573105341232?text=', false)
        ->assertDontSee('Solicitar cotización');
});

test('the contact page offers WhatsApp before the form', function () {
    $this->get(route('contact'))
        ->assertOk()
        ->assertSeeInOrder(['Escríbenos por WhatsApp', 'name="name"'], false);
});

test('plan buttons say they open WhatsApp', function () {
    $this->get(route('design'))
        ->assertSee('Pedir el Plan Básico por WhatsApp')
        ->assertSee('Pedir el Plan Intermedio por WhatsApp')
        ->assertSee('Pedir el Plan Premium por WhatsApp')
        ->assertDontSee('Seleccionar Plan');
});

test('the floating WhatsApp button opens the chat in one tap with a message for the page', function () {
    $this->get(route('design'))
        ->assertSee('id="whatsapp-float"', false)
        ->assertSee('vi%20los%20planes%20de%20p%C3%A1ginas%20web', false)
        ->assertDontSee('id="whatsapp-chat"', false);

    $this->get(route('home'))->assertSee('Responde en menos de 24 horas');
});

// ─── Lo que se promete coincide con los términos

test('every design plan shows the monthly fee from the second month', function () {
    $html = $this->get(route('design'))->assertOk()->getContent();

    expect(substr_count($html, '+ $150.000/mes desde el 2.º mes'))->toBe(3);
});

test('the monthly plan is presented as needed to keep the page online', function () {
    $this->get(route('design'))
        ->assertSee('necesario para mantener tu página publicada')
        ->assertDontSee('para que no te preocupes por nada')
        ->assertDontSee('mantenimiento mensual opcional');
});

test('the design page explains who owns the domain', function () {
    $this->get(route('design'))
        ->assertSee('lo registramos y administramos nosotros')
        ->assertSee('te lo transferimos')
        ->assertDontSee('Compra del dominio');
});

test('the design page no longer claims to be much cheaper than the competition', function () {
    $this->get(route('design'))
        ->assertDontSee('Mucho más barato')
        ->assertDontSee('demasiado asequibles')
        ->assertSee('Precio claro desde el primer día');
});

test('promises name the plan that includes them', function () {
    $this->get(route('design'))
        ->assertSee('SEO básico en todos los planes')
        ->assertSeeInOrder(['Plan Básico · Presencia Web', 'SEO básico para aparecer en Google', 'Pedir el Plan Básico por WhatsApp'])
        ->assertDontSee('Panel intuitivo para gestionar tu contenido');

    $this->get(route('home'))->assertDontSee('optimizados para SEO');
});

test('the home page shows the three plan prices and the monthly fee', function () {
    $this->get(route('home'))
        ->assertSeeInOrder(['$499.000', '$799.000', '$1.199.000'])
        ->assertSee('$150.000');
});

test('the home page shows the example pages as proof of work', function () {
    $this->get(route('home'))
        ->assertSee('images/ejemplos/ejemplo-glamping-movil.webp', false)
        ->assertSee('images/ejemplos/ejemplo-spa-movil.webp', false);

    expect(public_path('images/ejemplos/ejemplo-glamping-movil.webp'))->toBeFile()
        ->and(public_path('images/ejemplos/ejemplo-spa-movil.webp'))->toBeFile();
});

test('the design page has its questions and a closing WhatsApp call', function () {
    $this->get(route('design'))
        ->assertSee('Preguntas frecuentes')
        ->assertSee('¿Cuál plan te sirve?');
});

test('cybersecurity is written in plain words and promises no 24/7 response', function () {
    $this->get(route('cybersecurity'))
        ->assertDontSee('24/7')
        ->assertDontSee('IDS')
        ->assertDontSee('GDPR')
        ->assertDontSee('SQL Injection')
        ->assertSee('Muy pronto')
        ->assertSee('Avísame cuando esté listo');
});

test('technical services make no unverifiable claims and explain the home visit fee', function () {
    $this->get(route('technical.services'))
        ->assertDontSee('Técnicos Certificados')
        ->assertDontSee('(opcional)')
        ->assertSee('+ $20.000 si vamos a tu casa u oficina');
});

// ─── Formulario: WhatsApp obligatorio, correo opcional, validación amable

test('a message can be sent with a WhatsApp number and no email', function () {
    Mail::fake();

    $this->post(route('contact.store'), validContactData(['email' => '', 'phone' => '310-534-1232']))
        ->assertRedirect(route('contact'))
        ->assertSessionHasNoErrors();

    expect(Contact::sole())->email->toBeNull()->phone->toBe('3105341232');
});

test('the WhatsApp number is required', function () {
    $this->post(route('contact.store'), validContactData(['phone' => '']))
        ->assertSessionHasErrors(['phone' => 'Escribe tu número de WhatsApp para poder responderte.']);
});

test('names with accents, dots, hyphens and apostrophes are accepted', function (string $name) {
    Mail::fake();

    $this->post(route('contact.store'), validContactData(['name' => $name]))->assertSessionHasNoErrors();
})->with(['María-José Güiza', 'Dra. Pérez', "D'Alessandro"]);

test('phone numbers written with dashes, spaces, brackets or +57 are accepted', function (string $phone) {
    Mail::fake();

    $this->post(route('contact.store'), validContactData(['phone' => $phone]))->assertSessionHasNoErrors();
})->with(['(310) 534 1232', '+57 310 534 1232', '310.534.1232']);

test('validation messages are in Spanish', function () {
    $this->post(route('contact.store'), validContactData(['name' => str_repeat('a', 101)]))
        ->assertSessionHasErrors(['name' => 'El nombre puede tener máximo 100 caracteres.']);
});

test('the form fields carry their required and error attributes', function () {
    $this->get(route('contact'))
        ->assertSee('id="phone" name="phone"', false)
        ->assertSee('inputmode="tel"', false)
        ->assertSee('required', false)
        ->assertSee('data-sending-label="Enviando…"', false);

    $this->from(route('contact'))->followingRedirects()
        ->post(route('contact.store'), validContactData(['phone' => '']))
        ->assertSee('aria-invalid="true"', false)
        ->assertSee('aria-describedby="phone-error"', false);
});

test('the success message is dark, announced and offers WhatsApp', function () {
    Mail::fake();

    $this->followingRedirects()->post(route('contact.store'), validContactData())
        ->assertSee('role="status"', false)
        ->assertDontSee('bg-green-50', false);
});

// ─── Accesibilidad y celular

test('pages load their own font and only hide animated content when scripts run', function () {
    $this->get(route('home'))
        ->assertSee('fonts.bunny.net/css?family=instrument-sans', false)
        ->assertSee("document.documentElement.classList.add('js')", false);
});

test('small footer text is readable', function () {
    $this->get(route('home'))->assertDontSee('text-slate-600', false);
});

test('the mobile menu has a WhatsApp button', function () {
    $this->get(route('home'))->assertSee('id="mobile-menu"', false)->assertSee('data-menu-whatsapp', false);
});

// ─── Segunda ronda de la revisión

test('the design page compares the plans in a short table', function () {
    $this->get(route('design'))
        ->assertSee('<table', false)
        ->assertSee('¿Qué cambia entre planes?')
        ->assertSeeInOrder(['Secciones', 'Galería o portafolio', 'Panel para cambiar tu contenido', 'Google Maps y horario', 'Entrega']);
});

test('the payment terms and the right of withdrawal sit next to the plans', function () {
    $this->get(route('design'))
        ->assertSee('Pagas 50&nbsp;% al empezar y 50&nbsp;% al entregar', false)
        ->assertSee('5 días hábiles');
});

test('the intermediate plan no longer targets clinics, and the premium plan says who needs map and hours', function () {
    $this->get(route('design'))
        ->assertDontSee('Recomendado para consultorios y spas')
        ->assertSee('Para consultorios, spas, hoteles y negocios que reciben visitas');

    $this->get(route('home'))->assertDontSee('Para consultorios, spas y tiendas');
});

test('the contact form lets people pick a web design plan', function () {
    Mail::fake();

    $this->get(route('contact'))
        ->assertSee('value="diseno_basico"', false)
        ->assertSee('value="diseno_intermedio"', false)
        ->assertSee('value="diseno_premium"', false);

    $this->post(route('contact.store'), validContactData(['service_interest' => 'diseno_premium']))->assertSessionHasNoErrors();

    expect(Contact::sole()->service_label)->toBe('Diseño Web: Plan Premium');
});

test('validation errors are listed above the form', function () {
    $this->from(route('contact'))->followingRedirects()
        ->post(route('contact.store'), validContactData(['phone' => '', 'message' => '']))
        ->assertSee('data-error-summary', false)
        ->assertSeeInOrder(['Revisa estos campos', 'Escribe tu número de WhatsApp', 'Cuéntanos qué necesitas']);
});

test('default validation messages are in Spanish', function () {
    $this->post(route('admin.login.post'), ['password' => ''])
        ->assertSessionHasErrors(['password' => 'El campo contraseña es obligatorio.']);

    expect(app()->getLocale())->toBe('es');
});

test('the footer email comes from the mail configuration', function () {
    config(['mail.from.address' => 'hola@negocio.example']);

    $this->get(route('home'))->assertSee('mailto:hola@negocio.example', false);
});

test('keyboard users can skip to the content', function () {
    $this->get(route('home'))
        ->assertSee('href="#contenido"', false)
        ->assertSee('id="contenido"', false);
});

test('no cybersecurity plan is highlighted while none is on sale', function () {
    $this->get(route('cybersecurity'))->assertDontSee('border-2', false);
});

// ─── Funciones nuevas de los planes (diciembre de 2026)

test('the intermediate plan adds a domain email and a catalogue with WhatsApp orders', function () {
    $this->get(route('design'))->assertSeeInOrder([
        'Plan Intermedio · Crecimiento Digital',
        'Catálogo de productos o servicios con pedido por WhatsApp',
        'Correo con tu dominio',
        'Pedir el Plan Intermedio por WhatsApp',
    ]);
});

test('the premium plan adds online bookings and an English version', function () {
    $this->get(route('design'))->assertSeeInOrder([
        'Plan Premium · Presencia Profesional',
        'Reservas o citas en línea',
        'Página en español e inglés',
        'Pedir el Plan Premium por WhatsApp',
    ]);
});

test('the comparison table lists the new features', function () {
    $this->get(route('design'))->assertSeeInOrder([
        '¿Qué cambia entre planes?',
        'Catálogo con pedido por WhatsApp',
        'Correo con tu dominio',
        'Reservas o citas en línea',
        'Página en inglés',
        'Entrega',
    ]);
});

test('the terms say the domain email also closes when the monthly plan is cancelled', function () {
    $this->get(route('terms'))->assertSee('el correo con tu dominio');
});

test('google maps and opening hours come with the intermediate plan', function () {
    $html = $this->get(route('design'))->assertOk()->getContent();

    $intermedio = str($html)->between('Plan Intermedio · Crecimiento Digital', 'Pedir el Plan Intermedio por WhatsApp');
    $premium = str($html)->between('Plan Premium · Presencia Profesional', 'Pedir el Plan Premium por WhatsApp');

    expect((string) $intermedio)->toContain('Google Maps y horario de atención')
        ->and((string) $premium)->not->toContain('Google Maps y horario de atención');

    expect($html)->toMatch("/Google Maps y horario<\/th>\s*<td[^>]*>\s*<span aria-hidden=\"true\"[^>]*>—<\/span><span class=\"sr-only\">No incluido<\/span>\s*<\/td>\s*<td[^>]*>\s*<svg/");
});
