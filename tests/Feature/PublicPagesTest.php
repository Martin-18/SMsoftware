<?php

use App\Models\Service;

test('public pages load successfully', function (string $routeName) {
    $this->get(route($routeName))->assertSuccessful();
})->with([
    'inicio' => 'home',
    'diseño' => 'design',
    'ciberseguridad' => 'cybersecurity',
    'servicios técnicos' => 'technical.services',
    'contacto' => 'contact',
    'política de datos' => 'privacy',
]);

test('the footer links to the privacy policy', function () {
    $this->get(route('home'))->assertSee(route('privacy'), false);
});

test('the header links to the contact page', function () {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee(route('contact'), false);
});

test('responses include security headers', function () {
    $this->get(route('home'))
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});

test('the web server hides which PHP version runs the site', function () {
    // El hosting no deja apagar expose_php, así que el .htaccess quita la cabecera X-Powered-By.
    expect(file_get_contents(public_path('.htaccess')))
        ->toContain('Header always unset X-Powered-By')
        ->toContain('Header unset X-Powered-By');
});

test('category pages only show services from their category', function () {
    $designService = Service::factory()->create(['category' => 'diseno', 'title' => 'Landing para cafetería']);
    $securityService = Service::factory()->create(['category' => 'ciberseguridad', 'title' => 'Auditoría de red']);

    $this->get(route('design'))
        ->assertSee($designService->title)
        ->assertDontSee($securityService->title);
});

test('the design page shows the new prices and plan features', function () {
    $response = $this->get(route('design'));

    $response->assertOk()
        ->assertSee('$499.000 COP')
        ->assertSee('Certificado SSL')
        ->assertSee('Formularios protegidos contra spam')
        ->assertSee('$150.000 COP')
        ->assertSee('/ mes')
        ->assertSee('Hosting')
        ->assertSee('Renovación del dominio')
        ->assertSee('Pequeños cambios');
});

test('no page shows the old starting price', function (string $routeName) {
    $this->get(route($routeName))->assertOk()->assertDontSee('449.000');
})->with(['home', 'design', 'contact']);

test('the site promises a reply in less than 24 hours', function (string $routeName) {
    $this->get(route($routeName))->assertOk()->assertSee('menos de 24 horas');
})->with(['home', 'contact', 'technical.services']);

test('no page promises a different reply time', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertDontSee('Responde en minutos')
        ->assertDontSee('Respondemos rápido')
        ->assertDontSee('Respuesta inmediata');
})->with(['home', 'design', 'cybersecurity', 'technical.services', 'contact', 'privacy']);

test('the whatsapp widget says we reply in less than 24 hours', function () {
    $this->get(route('home'))->assertSee('Responde en menos de 24 horas');
});

test('the technical services page offers a 15 day guarantee and data recovery after a diagnosis', function () {
    $this->get(route('technical.services'))
        ->assertOk()
        ->assertSee('15 días de garantía')
        ->assertSee('Recuperación de datos según diagnóstico')
        ->assertDontSee('No cobramos si no quedas satisfecho');
});

test('the full cybersecurity plan trains only non technical staff', function () {
    $this->get(route('cybersecurity'))
        ->assertOk()
        ->assertSee('Capacitación para personal no técnico')
        ->assertDontSee('Capacitación al personal');
});

test('the cybersecurity page announces its plans as coming soon', function () {
    $response = $this->get(route('cybersecurity'));

    $response->assertOk()
        ->assertSee('Muy pronto')
        ->assertSee('PRÓXIMAMENTE')
        ->assertSee('Avísame cuando esté listo')
        ->assertDontSee('Seleccionar Plan');
});

test('the cybersecurity page hides services added from the admin while it is coming soon', function () {
    $securityService = Service::factory()->create(['category' => 'ciberseguridad', 'title' => 'Auditoría de red']);

    $response = $this->get(route('cybersecurity'));

    $response->assertOk()->assertDontSee($securityService->title);
});

test('the privacy policy explains the anonymous statistics', function () {
    $response = $this->get(route('privacy'));

    $response->assertOk()->assertSee('estadísticas anónimas');
});
