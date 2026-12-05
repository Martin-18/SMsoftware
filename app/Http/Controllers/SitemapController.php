<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Páginas públicas: ruta y vista de la que sale su fecha de última modificación.
     *
     * @var array<string, string>
     */
    private const PAGES = [
        '/' => 'main',
        '/diseno' => 'design',
        '/servicios-tecnicos' => 'technical-services',
        '/ciberseguridad' => 'ciberseguridad',
        '/contacto' => 'contact',
        '/politica-de-datos' => 'privacy',
    ];

    /**
     * Mapa del sitio para buscadores, solo con las páginas públicas.
     */
    public function __invoke(): Response
    {
        $siteUrl = rtrim(config('app.url'), '/');

        $pages = collect(self::PAGES)->map(fn (string $view, string $path): array => [
            'loc' => $path === '/' ? $siteUrl.'/' : $siteUrl.$path,
            'lastmod' => date('Y-m-d', (int) filemtime(resource_path("views/{$view}.blade.php"))),
        ])->values();

        return response()
            ->view('sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
