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
})->with(['home', 'design', 'cybersecurity', 'technical.services', 'contact', 'privacy', 'terms']);

test('each public page has its own title and description', function () {
    $pages = collect(['home', 'design', 'cybersecurity', 'technical.services', 'contact', 'privacy', 'terms'])
        ->map(function (string $routeName): array {
            $html = $this->get(route($routeName))->assertOk()->getContent();
            preg_match('/<title>(.*?)<\/title>/s', $html, $title);
            preg_match('/<meta name="description" content="([^"]*)"/', $html, $description);

            return ['title' => trim($title[1] ?? ''), 'description' => $description[1] ?? ''];
        });

    expect($pages->pluck('title')->filter()->unique())->toHaveCount(7)
        ->and($pages->pluck('description')->filter()->unique())->toHaveCount(7);
});

test('the home page title shows the starting price', function () {
    $response = $this->get(route('home'));

    $response->assertSee('<title>Páginas web desde $499.000 y soporte técnico | SMsoftware</title>', false);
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

/**
 * Datos estructurados (JSON-LD) de una página, ya decodificados.
 *
 * @return list<array<string, mixed>>
 */
function structuredDataItems(string $html): array
{
    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $blocks);

    return collect($blocks[1])
        ->map(fn (string $json): array => json_decode($json, true, flags: JSON_THROW_ON_ERROR))
        ->flatMap(fn (array $data): array => $data['@graph'] ?? [$data])
        ->all();
}

test('the site describes the company to search engines without an address', function () {
    config(['app.url' => 'https://smsoftware.lat']);

    $html = $this->get(route('home'))->assertOk()->getContent();

    $organization = collect(structuredDataItems($html))->firstWhere('@type', 'Organization');
    expect($organization)
        ->name->toBe('SMsoftware')
        ->url->toBe('https://smsoftware.lat/')
        ->and($organization['areaServed']['name'])->toBe('Colombia')
        ->and($html)->not->toContain('"address"');
});

test('the design page lists its plans with prices in pesos', function () {
    $html = $this->get(route('design'))->assertOk()->getContent();

    $service = collect(structuredDataItems($html))->firstWhere('@type', 'Service');
    $offers = collect($service['offers']['itemListElement']);
    expect($offers->pluck('price')->all())->toBe(['499000', '799000', '1199000', '150000'])
        ->and($offers->pluck('priceCurrency')->unique()->all())->toBe(['COP']);
});

test('the monthly plan is marked as a price per month for search engines', function () {
    $html = $this->get(route('design'))->assertOk()->getContent();

    $service = collect(structuredDataItems($html))->firstWhere('@type', 'Service');
    $offers = collect($service['offers']['itemListElement']);
    $monthly = $offers->firstWhere('price', '150000');

    expect($monthly['priceSpecification'])
        ->toMatchArray(['@type' => 'UnitPriceSpecification', 'price' => '150000', 'priceCurrency' => 'COP', 'unitCode' => 'MON'])
        ->and($offers->firstWhere('price', '499000'))->not->toHaveKey('priceSpecification');
});

test('the technical services page says it serves Armenia', function () {
    $html = $this->get(route('technical.services'))->assertOk()->getContent();

    $service = collect(structuredDataItems($html))->firstWhere('@type', 'Service');
    expect($service['areaServed']['name'])->toBe('Armenia')
        ->and(collect($service['offers']['itemListElement'])->pluck('price')->all())->toBe(['40000', '20000', '100000']);
});

test('subpages tell search engines where they are in the site', function () {
    config(['app.url' => 'https://smsoftware.lat']);

    $html = $this->get(route('technical.services'))->assertOk()->getContent();

    $breadcrumb = collect(structuredDataItems($html))->firstWhere('@type', 'BreadcrumbList');
    expect(collect($breadcrumb['itemListElement'])->pluck('item')->all())
        ->toBe(['https://smsoftware.lat/', 'https://smsoftware.lat/servicios-tecnicos']);
});

test('the sitemap lists every public page and nothing private', function () {
    config(['app.url' => 'https://smsoftware.lat']);

    $response = $this->get('/sitemap.xml');

    $response->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    preg_match_all('/<loc>(.*?)<\/loc>/', $response->getContent(), $locations);
    expect($locations[1])->toBe([
        'https://smsoftware.lat/',
        'https://smsoftware.lat/diseno',
        'https://smsoftware.lat/servicios-tecnicos',
        'https://smsoftware.lat/ciberseguridad',
        'https://smsoftware.lat/contacto',
        'https://smsoftware.lat/politica-de-datos',
        'https://smsoftware.lat/terminos',
    ])->and($response->getContent())->not->toContain('admin');
});

test('robots txt tells search engines where the sitemap is', function () {
    expect(file_get_contents(public_path('robots.txt')))
        ->toContain('Sitemap: https://smsoftware.lat/sitemap.xml');
});

test('the site has a real favicon and sharing image', function (string $file, int $width, int $height) {
    [$actualWidth, $actualHeight] = getimagesize(public_path($file));

    expect([$actualWidth, $actualHeight])->toBe([$width, $height]);
})->with([
    'imagen para compartir' => ['images/og-smsoftware.png', 1200, 630],
    'ícono para iPhone' => ['apple-touch-icon.png', 180, 180],
    'ícono Android grande' => ['icon-512.png', 512, 512],
    'favicon' => ['favicon.ico', 48, 48],
]);

test('pages link the icons and the web manifest', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('<link rel="icon" href="/favicon.ico" sizes="48x48">', false)
        ->assertSee('<link rel="apple-touch-icon" href="/apple-touch-icon.png">', false)
        ->assertSee('<link rel="manifest" href="/site.webmanifest">', false);
    expect(json_decode(file_get_contents(public_path('site.webmanifest')), true))
        ->name->toBe('SMsoftware');
});

test('headings never skip a level', function (string $routeName) {
    $html = $this->get(route($routeName))->assertOk()->getContent();
    preg_match_all('/<h([1-6])[\s>]/', $html, $levels);

    $previous = 0;
    foreach (array_map('intval', $levels[1]) as $level) {
        expect($level)->toBeLessThanOrEqual($previous + 1, "Un h{$level} viene después de un h{$previous} en {$routeName}");
        $previous = $level;
    }
})->with(['home', 'design', 'cybersecurity', 'technical.services', 'contact', 'privacy', 'terms']);

test('the whatsapp chat buttons have accessible names', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('id="whatsapp-toggle" aria-label="Abrir chat de WhatsApp"', false)
        ->assertSee('id="whatsapp-close" aria-label="Cerrar chat de WhatsApp"', false);
});

test('home page service links say where they lead', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Ver planes de páginas web →')
        ->assertSee('Ver planes de ciberseguridad →')
        ->assertSee('Ver servicios técnicos →');
});

test('team photos are light webp images with fixed size', function () {
    $response = $this->get(route('home'));

    foreach (['martin', 'samuel'] as $person) {
        $file = public_path("images/team/{$person}-smsoftware.webp");
        expect(filesize($file))->toBeLessThan(30 * 1024);
        $response->assertSee("images/team/{$person}-smsoftware.webp\" width=\"112\" height=\"112\" loading=\"lazy\"", false);
    }
});

test('titles and descriptions with special characters are escaped only once', function () {
    $view = $this->blade(<<<'BLADE'
        @extends('layouts.app')
        @section('title', 'Diseño & SEO "rápido" | SMsoftware')
        @section('description', 'Planes & precios "claros"')
        @section('content')
        @endsection
        BLADE);

    $view->assertSee('<title>Diseño &amp; SEO &quot;rápido&quot; | SMsoftware</title>', false)
        ->assertSee('<meta name="description" content="Planes &amp; precios &quot;claros&quot;">', false)
        ->assertDontSee('&amp;amp;', false)
        ->assertDontSee('&amp;quot;', false);
});

test('the index.php redirect never sends visitors to another site', function (string $requestLine, string $expectedTarget) {
    $htaccess = file_get_contents(public_path('.htaccess'));
    preg_match('/RewriteCond %\{THE_REQUEST\} (\S+)\s*\n\s*RewriteRule \^ (\S+) /', $htaccess, $rule);
    preg_match('#'.str_replace('#', '\#', $rule[1]).'#', $requestLine, $match);

    $target = str_replace('%1', $match[1] ?? '', $rule[2]);

    expect($target)->toBe($expectedTarget);
})->with([
    'página interna' => ['GET /index.php/diseno HTTP/1.1', '/diseno'],
    'solo index.php' => ['GET /index.php HTTP/1.1', '/'],
    'con parámetros' => ['GET /index.php/diseno?utm_source=x HTTP/1.1', '/diseno'],
    'intento de enviar a otro sitio' => ['GET /index.php//sitio-malo.example HTTP/1.1', '/sitio-malo.example'],
]);

test('the technical services description does not promise home visits from 20.000', function () {
    $html = $this->get(route('technical.services'))->assertOk()->getContent();
    preg_match('/<meta name="description" content="([^"]*)"/', $html, $description);

    expect(html_entity_decode($description[1]))
        ->not->toContain('a domicilio en Armenia, Quindío: instalación de programas, formateo y actualización de software desde')
        ->toContain('+ domicilio');
});
