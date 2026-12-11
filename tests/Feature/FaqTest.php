<?php

test('the home page answers the frequent questions without writing on WhatsApp', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Preguntas frecuentes')
        ->assertSeeInOrder([
            '¿Cuánto se demora mi página web?',
            '¿Qué incluye el precio y qué pago después?',
            '¿Puedo pedir cambios después de que la página esté lista?',
            '¿Trabajan con negocios fuera de Armenia?',
            '¿Cómo es el pago?',
        ])
        ->assertSee('Básico de 2 a 3 días')
        ->assertSee('el dominio y el primer mes de hosting')
        ->assertSee('lo registramos y administramos nosotros')
        ->assertSee('Plan Mensual de $150.000')
        ->assertSee('los cambios grandes se cotizan aparte')
        ->assertSee('100 % de forma remota')
        ->assertSee('50 % para empezar y 50 % al entregar');
});

test('each frequent question opens on click as a native disclosure', function () {
    $html = $this->get(route('home'))->getContent();

    preg_match('/<section[^>]*id="preguntas-frecuentes".*?<\/section>/s', $html, $section);

    expect($section)->not->toBeEmpty()
        ->and(substr_count($section[0], '<details'))->toBe(5)
        ->and(substr_count($section[0], '<summary'))->toBe(5)
        ->and($section[0])->not->toMatch('/<summary[^>]*>\s*<h[1-6]/');
});

test('the design plans say the price covers the domain and the first month of hosting', function () {
    $this->get(route('design'))
        ->assertSee('Primer mes de hosting')
        ->assertDontSee('Pago inicial de dominio y hosting');
});

test('each demo card shows its number in order', function () {
    $this->withSession(['admin_logged_in' => true])
        ->get(route('admin.demos'))
        ->assertSeeInOrder(array_map(fn (int $n) => "Demo {$n}", range(1, 9)));
});
