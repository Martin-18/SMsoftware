<?php

use App\Models\SiteEvent;

const IPHONE_USER_AGENT = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.0 Mobile/15E148 Safari/604.1';

test('opening a public page records an anonymous visit', function () {
    $response = $this->get(route('design'));

    $response->assertOk();
    expect(SiteEvent::sole())
        ->type->toBe(SiteEvent::TYPE_VISIT)
        ->path->toBe('/diseno')
        ->source->toBe('directo')
        ->device->toBe('desktop')
        ->visitor_hash->toHaveLength(64);
});

test('visits record where the visitor came from', function (string $referer, string $source) {
    $this->withHeader('Referer', $referer)->get(route('home'));

    expect(SiteEvent::sole()->source)->toBe($source);
})->with([
    'google' => ['https://www.google.com/', 'google'],
    'google colombia' => ['https://www.google.com.co/search?q=diseno+web', 'google'],
    'whatsapp' => ['https://l.wl.co/', 'whatsapp'],
    'enlace wa.me' => ['https://wa.me/', 'whatsapp'],
    'instagram' => ['https://l.instagram.com/', 'instagram'],
    'facebook' => ['https://m.facebook.com/', 'facebook'],
    'el mismo sitio' => ['http://localhost/diseno', 'directo'],
    'otro sitio' => ['https://otro-sitio.com/', 'otro'],
]);

test('visits from phones are recorded as mobile', function () {
    $this->withHeader('User-Agent', IPHONE_USER_AGENT)->get(route('home'));

    expect(SiteEvent::sole()->device)->toBe('mobile');
});

test('bots, link previews, prefetches and json requests are not recorded as visits', function (array $headers) {
    $this->withHeaders($headers)->get(route('home'));

    expect(SiteEvent::count())->toBe(0);
})->with([
    'googlebot' => [['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)']],
    'curl' => [['User-Agent' => 'curl/8.4.0']],
    'vista previa de whatsapp' => [['User-Agent' => 'WhatsApp/2.23.20.0 A']],
    'vista previa de facebook' => [['User-Agent' => 'facebookexternalhit/1.1']],
    'sin navegador' => [['User-Agent' => '']],
    'precarga' => [['Sec-Purpose' => 'prefetch']],
    'json' => [['Accept' => 'application/json']],
]);

test('visits are not recorded while the admin is logged in', function () {
    $this->withSession(['admin_logged_in' => true])->get(route('home'));

    expect(SiteEvent::count())->toBe(0);
});

test('admin pages and missing pages are not recorded as visits', function () {
    $this->get(route('admin.login'));
    $this->get('/pagina-que-no-existe');

    expect(SiteEvent::count())->toBe(0);
});

test('the same visitor gets the same code during a day and a new one the next day', function () {
    $this->travelTo('2026-12-02 15:00:00');
    $this->get(route('home'));
    $this->get(route('design'));
    $this->travelTo('2026-12-03 15:00:00');
    $this->get(route('home'));

    [$first, $second, $nextDay] = SiteEvent::orderBy('id')->pluck('visitor_hash')->all();
    expect($first)->toBe($second)->not->toBe($nextDay);
});

test('different visitors get different codes', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])->get(route('home'));
    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])->get(route('home'));

    [$first, $second] = SiteEvent::orderBy('id')->pluck('visitor_hash')->all();
    expect($first)->not->toBe($second);
});
