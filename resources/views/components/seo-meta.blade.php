@props(['title', 'description'])

@php
    // Siempre desde APP_URL: así /index.php/... o ?utm_source=... no generan otra versión de la página.
    $siteUrl = rtrim(config('app.url'), '/');
    $path = trim(request()->path(), '/');
    $canonical = $path === '' ? $siteUrl.'/' : $siteUrl.'/'.$path;
    $image = $siteUrl.'/images/og-smsoftware.png';
@endphp

<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">

{{-- Íconos (pestaña, Google, celulares) --}}
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="192x192" href="/icon-192.png">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<meta name="theme-color" content="#0f172a">

{{-- Vista previa al compartir (WhatsApp, Facebook, LinkedIn, X) --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="SMsoftware">
<meta property="og:locale" content="es_CO">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="SMsoftware: páginas web y soporte técnico">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
