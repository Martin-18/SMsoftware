<?php

test('visitors without an admin session cannot see the demos', function () {
    $this->get(route('admin.demos'))->assertRedirect(route('admin.login'));
});

test('the admin sees every demo with its link', function () {
    $response = $this->withSession(['admin_logged_in' => true])->get(route('admin.demos'));

    $response->assertOk()
        ->assertSee('<h1', false)
        ->assertSee('Demos')
        ->assertSee('Dra. Susana Restrepo')
        ->assertSee('Dalú Odontología Integral')
        ->assertSee('Dr. John Jairo Duque Ossman')
        ->assertSee('Dra. Carolina Peláez Alzate')
        ->assertSee('https://smsoftware.lat/servicio1/', false)
        ->assertSee('https://smsoftware.lat/servicio9/', false);

    expect(config('portafolio.demos'))->toHaveCount(9);
});

test('the demos are shown in order, from servicio1 to servicio9', function () {
    $urls = array_column(config('portafolio.demos'), 'url');

    expect($urls)->toBe(array_map(fn (int $n) => "https://smsoftware.lat/servicio{$n}/", range(1, 9)));

    $this->withSession(['admin_logged_in' => true])
        ->get(route('admin.demos'))
        ->assertSeeInOrder(array_map(fn (int $n) => "https://smsoftware.lat/servicio{$n}/", range(1, 9)), false);
});

test('every demo has its screenshot', function () {
    foreach (config('portafolio.demos') as $demo) {
        expect(public_path($demo['imagen']))->toBeFile();
    }
});

test('the demos stay out of the public menu and the sitemap', function () {
    $this->get(route('home'))->assertDontSee(route('admin.demos'), false);
    $this->get(route('sitemap'))->assertDontSee('demos');
});

test('search engines are told not to index the demos page', function () {
    $this->get(route('admin.demos'))->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    $this->withSession(['admin_logged_in' => true])->get(route('admin.demos'))->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('the admin panel has a Demos tab instead of Portafolio', function () {
    $this->withSession(['admin_logged_in' => true])
        ->get(route('admin.stats'))
        ->assertSee(route('admin.demos'), false)
        ->assertSee('Demos')
        ->assertDontSee('Portafolio');
});

test('the old private portfolio address no longer exists', function () {
    $this->withSession(['admin_logged_in' => true])->get('/portafolio')->assertNotFound();
});

// ─── Portafolio público en Diseño Web: páginas de ejemplo que se pueden mostrar sin pedir permiso

test('the web design page shows the example pages as its portfolio', function () {
    $this->get(route('design'))
        ->assertOk()
        ->assertSee('id="portafolio"', false)
        ->assertSee('Bruma del Cocora')
        ->assertSee('Casa Salvia')
        ->assertSee('https://smsoftware.lat/ejemplo-glamping/', false)
        ->assertSee('https://smsoftware.lat/ejemplo-spa/', false)
        ->assertSee('Página de ejemplo');
});

test('every example page has its screenshot and opens in a new tab', function () {
    expect(config('ejemplos'))->toHaveCount(2);

    foreach (config('ejemplos') as $ejemplo) {
        expect(public_path($ejemplo['imagen']))->toBeFile();
    }

    $this->get(route('design'))->assertSee('target="_blank" rel="noopener"', false);
});

test('the public portfolio never shows the client demos', function () {
    $this->get(route('design'))
        ->assertDontSee('servicio1/', false)
        ->assertDontSee('Dra. Susana Restrepo');
});
