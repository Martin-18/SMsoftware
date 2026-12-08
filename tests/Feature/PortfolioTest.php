<?php

test('visitors without an admin session cannot see the portfolio', function () {
    $this->get(route('portfolio'))->assertRedirect(route('admin.login'));
});

test('the admin sees every demo of the portfolio with its link', function () {
    $response = $this->withSession(['admin_logged_in' => true])->get(route('portfolio'));

    $response->assertOk()
        ->assertSee('Dra. Susana Restrepo')
        ->assertSee('Dalú Odontología Integral')
        ->assertSee('Dra. Yessica Gutiérrez')
        ->assertSee('https://smsoftware.lat/servicio1/', false)
        ->assertSee('https://smsoftware.lat/servicio7/', false);

    expect(config('portafolio.demos'))->toHaveCount(7);
});

test('every demo of the portfolio has its screenshot', function () {
    foreach (config('portafolio.demos') as $demo) {
        expect(public_path($demo['imagen']))->toBeFile();
    }
});

test('the portfolio stays out of the public menu and the sitemap', function () {
    $this->get(route('home'))->assertDontSee(route('portfolio'), false);
    $this->get(route('sitemap'))->assertDontSee('portafolio');
});

test('search engines are told not to index the private portfolio', function () {
    $this->get(route('portfolio'))->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    $this->withSession(['admin_logged_in' => true])->get(route('portfolio'))->assertHeader('X-Robots-Tag', 'noindex, nofollow');
});

test('the admin panel links to the portfolio', function () {
    $this->withSession(['admin_logged_in' => true])
        ->get(route('admin.stats'))
        ->assertSee(route('portfolio'), false);
});
