<?php

test('admin pages and the health check are hidden from search engines', function (string $path, bool $asAdmin) {
    $request = $asAdmin ? $this->withSession(['admin_logged_in' => true]) : $this;

    $response = $request->get($path);

    $response->assertHeader('X-Robots-Tag', 'noindex, nofollow');
})->with([
    'login del admin' => ['/admin', false],
    'panel de servicios' => ['/admin/services', true],
    'estadísticas' => ['/admin/estadisticas', true],
    'chequeo técnico' => ['/up', false],
]);

test('public pages can be indexed by search engines', function (string $routeName) {
    $response = $this->get(route($routeName));

    $response->assertOk()->assertHeaderMissing('X-Robots-Tag');
})->with(['home', 'design', 'cybersecurity', 'technical.services', 'contact', 'privacy']);

test('each public page has its own title and description', function () {
    $pages = collect(['home', 'design', 'cybersecurity', 'technical.services', 'contact', 'privacy'])
        ->map(function (string $routeName): array {
            $html = $this->get(route($routeName))->assertOk()->getContent();
            preg_match('/<title>(.*?)<\/title>/s', $html, $title);
            preg_match('/<meta name="description" content="([^"]*)"/', $html, $description);

            return ['title' => trim($title[1] ?? ''), 'description' => $description[1] ?? ''];
        });

    expect($pages->pluck('title')->filter()->unique())->toHaveCount(6)
        ->and($pages->pluck('description')->filter()->unique())->toHaveCount(6);
});

test('the home page title shows the starting price', function () {
    $response = $this->get(route('home'));

    $response->assertSee('<title>Páginas web desde $449.000 y soporte técnico | SMsoftware</title>', false);
});

test('the canonical url is the clean address of the page', function (string $path, string $canonical) {
    config(['app.url' => 'https://smsoftware.lat']);

    $response = $this->get($path);

    $response->assertOk()->assertSee('<link rel="canonical" href="'.$canonical.'">', false);
})->with([
    'inicio' => ['/', 'https://smsoftware.lat/'],
    'diseño' => ['/diseno', 'https://smsoftware.lat/diseno'],
    'con parámetros de campaña' => ['/diseno?utm_source=facebook', 'https://smsoftware.lat/diseno'],
    'servicios técnicos' => ['/servicios-tecnicos', 'https://smsoftware.lat/servicios-tecnicos'],
]);

test('public pages show a preview when shared', function () {
    config(['app.url' => 'https://smsoftware.lat']);

    $response = $this->get(route('design'));

    $response->assertOk()
        ->assertSee('<meta property="og:title" content="Diseño de páginas web económicas en Colombia | SMsoftware">', false)
        ->assertSee('<meta property="og:url" content="https://smsoftware.lat/diseno">', false)
        ->assertSee('<meta property="og:image" content="https://smsoftware.lat/images/og-smsoftware.png">', false)
        ->assertSee('<meta property="og:locale" content="es_CO">', false)
        ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
        ->assertSee('<meta property="og:description"', false);
});
