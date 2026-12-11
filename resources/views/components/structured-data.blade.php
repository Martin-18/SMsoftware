@php
    // Datos para buscadores. SMsoftware trabaja de forma remota: no se publica ninguna dirección.
    $siteUrl = rtrim(config('app.url'), '/');
    $path = trim(request()->path(), '/');

    $breadcrumbNames = [
        'diseno' => 'Diseño de páginas web',
        'ciberseguridad' => 'Ciberseguridad',
        'servicios-tecnicos' => 'Servicios técnicos',
        'contacto' => 'Contacto',
        'politica-de-datos' => 'Política de datos',
        'terminos' => 'Términos del servicio',
    ];

    $graph = [
        [
            '@type' => 'Organization',
            '@id' => $siteUrl.'/#organizacion',
            'name' => 'SMsoftware',
            'url' => $siteUrl.'/',
            'logo' => $siteUrl.'/images/logo-smsoftware.png',
            'telephone' => '+57 310 534 1232',
            'email' => config('mail.from.address'),
            'description' => 'Diseño de páginas web económicas para negocios de toda Colombia y soporte técnico a domicilio en Armenia, Quindío.',
            'areaServed' => ['@type' => 'Country', 'name' => 'Colombia'],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+57 310 534 1232',
                'contactType' => 'customer service',
                'areaServed' => 'CO',
                'availableLanguage' => 'es',
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $siteUrl.'/#sitio',
            'url' => $siteUrl.'/',
            'name' => 'SMsoftware',
            'inLanguage' => 'es-CO',
            'publisher' => ['@id' => $siteUrl.'/#organizacion'],
        ],
    ];

    if (isset($breadcrumbNames[$path])) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $siteUrl.'/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $breadcrumbNames[$path], 'item' => $siteUrl.'/'.$path],
            ],
        ];
    }
@endphp
<script type="application/ld+json">@json(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG)</script>
