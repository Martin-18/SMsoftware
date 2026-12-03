<?php

namespace App\Http\Middleware;

use App\Models\SiteEvent;
use App\Support\VisitorContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RecordPageVisit
{
    /**
     * Record an anonymous visit after a public page is served successfully.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $visitor = VisitorContext::fromRequest($request);

        if ($this->shouldRecord($request, $response, $visitor)) {
            // Las estadísticas nunca deben tumbar la página.
            try {
                SiteEvent::create([
                    'type' => SiteEvent::TYPE_VISIT,
                    'path' => '/'.ltrim($request->path(), '/'),
                    'source' => $visitor->source(),
                    'device' => $visitor->device(),
                    'visitor_hash' => $visitor->visitorHash(),
                ]);
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return $response;
    }

    private function shouldRecord(Request $request, Response $response, VisitorContext $visitor): bool
    {
        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200 || $request->expectsJson()) {
            return false;
        }

        $purpose = Str::lower((string) ($request->headers->get('Sec-Purpose') ?? $request->headers->get('Purpose')));

        if (Str::contains($purpose, 'prefetch')) {
            return false;
        }

        return ! $visitor->isBot() && ! $visitor->isAdmin();
    }
}
