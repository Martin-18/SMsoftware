<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiteEventRequest;
use App\Models\SiteEvent;
use App\Support\PublicPages;
use App\Support\VisitorContext;
use Illuminate\Http\Response;

class SiteEventController extends Controller
{
    /**
     * Minutos en los que recargar la misma página no cuenta otra visita.
     */
    private const REPEAT_VISIT_MINUTES = 30;

    /**
     * Guarda una visita o un clic anónimo (lo envía el navegador con sendBeacon).
     *
     * Las visitas solo llegan cuando el navegador mostró que hay una persona:
     * la página estuvo visible unos segundos o hubo desplazamiento, toque o tecla.
     */
    public function store(StoreSiteEventRequest $request): Response
    {
        $visitor = VisitorContext::fromRequest($request);

        if ($visitor->isBot() || $visitor->isAdmin()) {
            return response()->noContent();
        }

        $data = $request->safe()->only(['type', 'path', 'label']);

        if ($data['type'] === SiteEvent::TYPE_VISIT) {
            // Solo cuentan las páginas públicas: nunca el panel, el portafolio privado ni rutas inventadas.
            if (! PublicPages::contains($data['path'])) {
                return response()->noContent();
            }

            $data['source'] = $visitor->source((string) $request->safe()->input('referrer', ''));

            if ($this->isRepeatVisit($visitor->visitorHash(), $data['path'])) {
                return response()->noContent();
            }
        }

        SiteEvent::create([
            ...$data,
            'device' => $visitor->device(),
            'visitor_hash' => $visitor->visitorHash(),
        ]);

        return response()->noContent();
    }

    private function isRepeatVisit(string $visitorHash, string $path): bool
    {
        return SiteEvent::query()
            ->where('type', SiteEvent::TYPE_VISIT)
            ->where('visitor_hash', $visitorHash)
            ->where('path', $path)
            ->where('created_at', '>=', now()->subMinutes(self::REPEAT_VISIT_MINUTES))
            ->exists();
    }
}
