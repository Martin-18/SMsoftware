<?php

use App\Models\SiteEvent;
use Illuminate\Testing\TestResponse;

const IPHONE_USER_AGENT = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1';
const DESKTOP_USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36';

/**
 * El aviso que manda el navegador cuando una persona de verdad está viendo la página.
 *
 * @param  array<string, mixed>  $payload
 */
function sendVisit(array $payload = [], string $userAgent = DESKTOP_USER_AGENT, string $ip = '10.0.0.1'): TestResponse
{
    return test()->withHeader('User-Agent', $userAgent)
        ->withServerVariables(['REMOTE_ADDR' => $ip])
        ->post(route('site-events.store'), [...['type' => 'visit', 'path' => '/diseno', 'referrer' => ''], ...$payload]);
}

// ─── Visitas: solo cuentan cuando el navegador muestra que hay una persona

test('opening a page no longer counts a visit by itself', function () {
    $this->withHeader('User-Agent', DESKTOP_USER_AGENT)->get(route('design'))->assertOk();

    expect(SiteEvent::count())->toBe(0);
});

test('public pages wait for a real person before sending the visit', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('navigator.webdriver', false)
        ->assertSee('visibilityState', false)
        ->assertSee('sm-no-contar', false);
});

test('a visit sent by the browser is recorded anonymously', function () {
    sendVisit()->assertNoContent();

    expect(SiteEvent::sole())
        ->type->toBe(SiteEvent::TYPE_VISIT)
        ->path->toBe('/diseno')
        ->source->toBe('directo')
        ->device->toBe('desktop')
        ->visitor_hash->toHaveLength(64);
});

test('visits record where the visitor came from', function (string $referrer, ?string $source) {
    sendVisit(['referrer' => $referrer]);

    expect(SiteEvent::sole()->source)->toBe($source);
})->with([
    'google' => ['https://www.google.com/', 'google'],
    'google colombia' => ['https://www.google.com.co/search?q=diseno+web', 'google'],
    'whatsapp' => ['https://l.wl.co/', 'whatsapp'],
    'enlace wa.me' => ['https://wa.me/', 'whatsapp'],
    'instagram' => ['https://l.instagram.com/', 'instagram'],
    'facebook' => ['https://m.facebook.com/', 'facebook'],
    'navegando dentro del sitio' => ['http://localhost/diseno', null],
    'otro sitio' => ['https://otro-sitio.com/', 'otro'],
    'sin referencia' => ['', 'directo'],
]);

test('visits from phones are recorded as mobile', function () {
    sendVisit(userAgent: IPHONE_USER_AGENT);

    expect(SiteEvent::sole()->device)->toBe('mobile');
});

test('the visitor code cannot be recomputed from the visitor ip and the app key', function () {
    $this->travelTo('2026-12-02 15:00:00');

    sendVisit(ip: '10.0.0.7');

    $guessable = hash_hmac('sha256', '10.0.0.7|'.DESKTOP_USER_AGENT.'|2026-12-02', (string) config('app.key'));
    expect(SiteEvent::sole()->visitor_hash)->toHaveLength(64)->not->toBe($guessable);
});

test('visits from bots and automated browsers are not recorded', function (string $userAgent) {
    sendVisit(userAgent: $userAgent)->assertNoContent();

    expect(SiteEvent::count())->toBe(0);
})->with([
    'googlebot' => ['Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'],
    'curl' => ['curl/8.4.0'],
    'chrome sin ventana' => ['Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/131.0 Safari/537.36'],
    'vista previa de whatsapp' => ['WhatsApp/2.23.20.0 A'],
    'sin navegador' => [''],
    'herramienta de google' => ['Mozilla/5.0 (Linux; Android 6.0.1) Chrome/131.0 Mobile Safari/537.36 (compatible; Google-InspectionTool/1.0)'],
]);

test('visits are not recorded while the admin is logged in', function () {
    $this->withSession(['admin_logged_in' => true])
        ->withHeader('User-Agent', DESKTOP_USER_AGENT)
        ->post(route('site-events.store'), ['type' => 'visit', 'path' => '/', 'referrer' => ''])
        ->assertNoContent();

    expect(SiteEvent::count())->toBe(0);
});

test('visits to private pages are never recorded', function (string $path) {
    sendVisit(['path' => $path])->assertNoContent();

    expect(SiteEvent::count())->toBe(0);
})->with(['/admin', '/admin/estadisticas', '/portafolio', '/up', '/tmp-estadisticas-revision.html']);

test('reloading the same page within 30 minutes counts once', function () {
    $this->travelTo('2026-12-10 10:00:00');
    sendVisit();
    $this->travelTo('2026-12-10 10:20:00');
    sendVisit();
    sendVisit(['path' => '/contacto']);
    $this->travelTo('2026-12-10 10:51:00');
    sendVisit();

    expect(SiteEvent::where('path', '/diseno')->count())->toBe(2)
        ->and(SiteEvent::where('path', '/contacto')->count())->toBe(1);
});

test('the same visitor gets the same code during a day and a new one the next day', function () {
    $this->travelTo('2026-12-02 15:00:00');
    sendVisit(['path' => '/']);
    sendVisit(['path' => '/diseno']);
    $this->travelTo('2026-12-03 15:00:00');
    sendVisit(['path' => '/']);

    [$first, $second, $nextDay] = SiteEvent::orderBy('id')->pluck('visitor_hash')->all();
    expect($first)->toBe($second)->not->toBe($nextDay);
});

test('different visitors get different codes', function () {
    sendVisit(ip: '10.0.0.1');
    sendVisit(ip: '10.0.0.2');

    [$first, $second] = SiteEvent::orderBy('id')->pluck('visitor_hash')->all();
    expect($first)->not->toBe($second);
});

test('the stats page lets the admin stop counting this device', function () {
    $this->withSession(['admin_logged_in' => true])
        ->get(route('admin.stats'))
        ->assertOk()
        ->assertSee('No contar este dispositivo')
        ->assertSee('sm-no-contar', false);
});

// ─── Clics en WhatsApp y en "Avísame"

test('a whatsapp click is recorded with the page it came from', function () {
    $response = $this->post(route('site-events.store'), ['type' => 'whatsapp', 'path' => '/diseno']);

    $response->assertNoContent();
    expect(SiteEvent::sole())
        ->type->toBe(SiteEvent::TYPE_WHATSAPP)
        ->path->toBe('/diseno')
        ->label->toBeNull();
});

test('an avisame click is recorded with the plan name', function () {
    $response = $this->post(route('site-events.store'), [
        'type' => 'avisame',
        'path' => '/ciberseguridad',
        'label' => 'Defensa Proactiva',
    ]);

    $response->assertNoContent();
    expect(SiteEvent::sole())
        ->type->toBe(SiteEvent::TYPE_AVISAME)
        ->label->toBe('Defensa Proactiva');
});

test('invalid statistics events are rejected', function (array $payload) {
    $response = $this->postJson(route('site-events.store'), $payload);

    $response->assertUnprocessable();
    expect(SiteEvent::count())->toBe(0);
})->with([
    'tipo desconocido' => [['type' => 'otro', 'path' => '/']],
    'sin tipo' => [['path' => '/']],
    'ruta sin barra inicial' => [['type' => 'whatsapp', 'path' => 'diseno']],
    'ruta con html' => [['type' => 'whatsapp', 'path' => '/<script>alert(1)</script>']],
    'ruta muy larga' => [['type' => 'whatsapp', 'path' => '/'.str_repeat('a', 255)]],
    'etiqueta muy larga' => [['type' => 'avisame', 'path' => '/ciberseguridad', 'label' => str_repeat('a', 101)]],
    'referencia muy larga' => [['type' => 'visit', 'path' => '/', 'referrer' => 'https://a.com/'.str_repeat('a', 2048)]],
]);

test('clicks from bots are not recorded', function () {
    $response = $this->withHeader('User-Agent', 'curl/8.4.0')
        ->post(route('site-events.store'), ['type' => 'whatsapp', 'path' => '/']);

    $response->assertNoContent();
    expect(SiteEvent::count())->toBe(0);
});

test('clicks from the admin are not recorded', function () {
    $response = $this->withSession(['admin_logged_in' => true])
        ->post(route('site-events.store'), ['type' => 'whatsapp', 'path' => '/']);

    $response->assertNoContent();
    expect(SiteEvent::count())->toBe(0);
});

test('public pages send whatsapp clicks to the statistics endpoint', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('<meta name="csrf-token"', false)
        ->assertSee('/estadisticas/evento', false);
});

test('the cybersecurity notify buttons are tracked with their plan name', function () {
    $response = $this->get(route('cybersecurity'));

    $response->assertOk()
        ->assertSee('data-track="avisame" data-label="Escudo Esencial"', false)
        ->assertSee('data-track="avisame" data-label="Defensa Proactiva"', false)
        ->assertSee('data-track="avisame" data-label="Blindaje Total"', false);
});
