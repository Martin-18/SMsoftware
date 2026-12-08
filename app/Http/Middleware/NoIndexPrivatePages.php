<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NoIndexPrivatePages
{
    /**
     * Rutas que nunca deben aparecer en buscadores (panel, chequeo técnico y portafolio mientras sea privado).
     *
     * @var list<string>
     */
    private const PRIVATE_PATHS = ['admin', 'admin/*', 'up', 'portafolio'];

    /**
     * Ask search engines not to index or follow private pages.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->is(...self::PRIVATE_PATHS)) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
