@props(['name', 'description', 'area', 'offers'])

@php
    // Un servicio con sus planes y precios en pesos colombianos, ofrecido por la organización.
    // Cada plan es un precio único (int) o un precio por mes (['price' => int, 'unit' => 'MON']).
    $siteUrl = rtrim(config('app.url'), '/');

    $offer = function (int|array $plan, string $offerName): array {
        $price = (string) (is_array($plan) ? $plan['price'] : $plan);
        $item = ['@type' => 'Offer', 'name' => $offerName, 'price' => $price, 'priceCurrency' => 'COP'];

        if (is_array($plan)) {
            $item['priceSpecification'] = [
                '@type' => 'UnitPriceSpecification',
                'price' => $price,
                'priceCurrency' => 'COP',
                'unitCode' => $plan['unit'],
                'referenceQuantity' => ['@type' => 'QuantitativeValue', 'value' => 1, 'unitCode' => $plan['unit']],
            ];
        }

        return $item;
    };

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
            'itemListElement' => collect($offers)->map($offer)->values()->all(),
        ],
    ];
@endphp
<script type="application/ld+json">@json($service, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)</script>
