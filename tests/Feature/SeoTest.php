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
