@props(['name', 'description', 'area', 'offers'])

@php
    // Un servicio con sus planes y precios en pesos colombianos, ofrecido por la organización.
    $siteUrl = rtrim(config('app.url'), '/');

    $service = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $name,
        'description' => $description,
        'provider' => ['@id' => $siteUrl.'/#organizacion'],
        'areaServed' => $area,
        'offers' => [
            '@type' => 'OfferCatalog',
            'name' => $name,
            'itemListElement' => collect($offers)->map(fn (int $price, string $offerName): array => [
                '@type' => 'Offer',
                'name' => $offerName,
                'price' => (string) $price,
                'priceCurrency' => 'COP',
            ])->values()->all(),
        ],
    ];
@endphp
<script type="application/ld+json">@json($service, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)</script>
