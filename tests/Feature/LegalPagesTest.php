<?php

use App\Models\Contact;

// ─── Términos del servicio

test('the terms page explains prices, cancellation and the right of withdrawal', function () {
    $this->get(route('terms'))
        ->assertOk()
        ->assertSee('Términos del servicio')
        ->assertSee('50&nbsp;% para empezar y 50&nbsp;% al entregar', false)
        ->assertSee('dentro de los 5 días siguientes a la fecha de pago')
        ->assertSee('Derecho de retracto')
        ->assertSee('5 días hábiles')
        ->assertSee('hasta el último día del mes que ya pagaste')
        ->assertSee('No hay reembolso del mes en curso')
        ->assertSee('dentro de los 30 días siguientes')
        ->assertSee('borramos para siempre')
        ->assertSee('transfiramos antes de cancelar')
        ->assertSee('Ley 1480 de 2011')
        ->assertSee('Superintendencia de Industria y Comercio');
});

test('every public page links to the terms and the data policy in the footer', function (string $routeName) {
    $this->get(route($routeName))
        ->assertOk()
        ->assertSee('href="'.route('terms').'"', false)
        ->assertSee('href="'.route('privacy').'"', false);
})->with(['home', 'design', 'contact', 'privacy', 'terms']);

// ─── Política de datos

test('the data policy covers deadlines, server location, client sites and retention', function () {
    $this->get(route('privacy'))
        ->assertOk()
        ->assertSee('nombre comercial en proceso de registro')
        ->assertSee('prorrogables por 5 días hábiles')
        ->assertSee('prorrogables por 8 días hábiles')
        ->assertSee('Estados Unidos')
        ->assertSee('encargado')
        ->assertSee('12 meses')
        ->assertSee('robots')
        ->assertSee('href="'.route('terms').'"', false);
});

// ─── Los mensajes del formulario se borran solos a los 12 meses

test('contact messages older than 12 months are deleted automatically', function () {
    $this->travelTo('2026-12-10 03:00:00');
    $old = Contact::factory()->create(['created_at' => now()->subMonths(12)->subDay()]);
    $recent = Contact::factory()->create(['created_at' => now()->subMonths(11)]);

    $this->artisan('model:prune')->assertSuccessful();

    expect(Contact::find($old->id))->toBeNull()
        ->and(Contact::find($recent->id))->not->toBeNull();
});
