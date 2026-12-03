<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiteEventRequest;
use App\Models\SiteEvent;
use App\Support\VisitorContext;
use Illuminate\Http\Response;

class SiteEventController extends Controller
{
    /**
     * Guarda un clic anónimo en WhatsApp o en "Avísame" (lo envía el navegador con sendBeacon).
     */
    public function store(StoreSiteEventRequest $request): Response
    {
        $visitor = VisitorContext::fromRequest($request);

        if (! $visitor->isBot() && ! $visitor->isAdmin()) {
            SiteEvent::create([
                ...$request->safe()->only(['type', 'path', 'label']),
                'device' => $visitor->device(),
                'visitor_hash' => $visitor->visitorHash(),
            ]);
        }

        return response()->noContent();
    }
}
