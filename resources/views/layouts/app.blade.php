<!DOCTYPE html>
<html lang="es" class="scroll-smooth dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Las animaciones de entrada solo esconden contenido si el JavaScript corre --}}
    <script>document.documentElement.classList.add('js')</script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800&display=swap">

    @php
        // Blade ya escapa el texto de @section('title', '...') al guardarlo; se decodifica para escaparlo una sola vez abajo.
        $plainSection = fn (string $name): string => html_entity_decode(trim($__env->yieldContent($name)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $seoTitle = $plainSection('title') ?: 'Páginas web desde $499.000 y soporte técnico | SMsoftware';
        $seoDescription = $plainSection('description') ?: 'Diseñamos páginas web profesionales desde $499.000 para negocios de toda Colombia, 100 % remoto. Soporte técnico y mantenimiento de computadores en Armenia.';
    @endphp

    <title>{{ $seoTitle }}</title>
    <x-seo-meta :title="$seoTitle" :description="$seoDescription" />
    <x-structured-data />
    @stack('structured-data')

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-slate-950 text-slate-200 font-sans antialiased flex flex-col min-h-screen">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-lg focus:bg-blue-600 focus:px-4 focus:py-3 focus:font-semibold focus:text-white">Ir al contenido</a>

    <x-header />

    <main id="contenido" class="flex-grow" tabindex="-1">
        @yield('content')
    </main>

    {{-- ─── Footer ─────────────────────────────────────────────────────────── --}}
    <x-footer />

    {{-- Scroll animations --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
        });
    </script>

    {{-- WhatsApp Widget --}}
    <x-whatsapp-widget />

    {{-- Estadísticas anónimas: cuenta los clics en WhatsApp y en "Avísame" (sin cookies) --}}
    <script>
        document.addEventListener('click', function (event) {
            const link = event.target.closest('a[href^="https://wa.me/"]');

            if (!link || !navigator.sendBeacon) {
                return;
            }

            const data = new FormData();
            data.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            data.append('type', link.dataset.track || 'whatsapp');
            data.append('path', window.location.pathname);

            if (link.dataset.label) {
                data.append('label', link.dataset.label);
            }

            navigator.sendBeacon('{{ route('site-events.store', [], false) }}', data);
        });

        // Visita de una persona real: se avisa solo si la página estuvo visible 3 segundos o hubo
        // desplazamiento, toque o tecla. Los navegadores automatizados y los dispositivos que el
        // administrador marcó con "No contar este dispositivo" no envían nada.
        (function () {
            let noContar = false;
            try { noContar = localStorage.getItem('sm-no-contar') === '1'; } catch (error) {}

            if (navigator.webdriver || noContar || !navigator.sendBeacon) {
                return;
            }

            let enviada = false;
            let espera = null;
            const senales = ['scroll', 'pointerdown', 'keydown', 'touchstart'];

            const enviar = function () {
                if (enviada) {
                    return;
                }
                enviada = true;
                clearTimeout(espera);
                senales.forEach(function (senal) { window.removeEventListener(senal, enviar); });

                const data = new FormData();
                data.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                data.append('type', 'visit');
                data.append('path', window.location.pathname);
                data.append('referrer', document.referrer);
                navigator.sendBeacon('{{ route('site-events.store', [], false) }}', data);
            };

            const esperarSiEstaVisible = function () {
                clearTimeout(espera);
                if (document.visibilityState === 'visible') {
                    espera = setTimeout(enviar, 3000);
                }
            };

            senales.forEach(function (senal) { window.addEventListener(senal, enviar, { passive: true }); });
            document.addEventListener('visibilitychange', esperarSiEstaVisible);
            esperarSiEstaVisible();
        })();
    </script>

    @stack('scripts')
</body>
</html>