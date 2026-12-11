<?php

namespace App\Http\Controllers;

use App\Support\PublicPages;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Mapa del sitio para buscadores, solo con las páginas públicas.
     */
    public function __invoke(): Response
    {
        $siteUrl = rtrim(config('app.url'), '/');

        $pages = collect(PublicPages::VIEWS)->map(fn (string $view, string $path): array => [
            'loc' => $path === '/' ? $siteUrl.'/' : $siteUrl.$path,
            'lastmod' => date('Y-m-d', (int) filemtime(resource_path("views/{$view}.blade.php"))),
        ])->values();

        return response()
            ->view('sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
