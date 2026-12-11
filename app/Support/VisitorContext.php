<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Datos anónimos de quien hace una petición: origen, dispositivo, si es un robot
 * y un código de visitante que cambia cada día. Nunca expone la IP ni el navegador.
 */
class VisitorContext
{
    /**
     * Fragmentos de user-agent de robots, vistas previas de enlaces y programas.
     *
     * @var list<string>
     */
    private const BOT_PATTERNS = [
        'bot', 'crawl', 'spider', 'slurp', 'curl', 'wget', 'python', 'headless', 'lighthouse',
        'facebookexternalhit', 'whatsapp/', 'go-http', 'java/', 'okhttp', 'guzzlehttp', 'axios',
        'node-fetch', 'uptime', 'monitor', 'google-', 'mediapartners', 'preview', 'pagespeed',
        'gtmetrix', 'pingdom', 'scanner', 'phantomjs', 'puppeteer', 'playwright', 'selenium',
        'electron', 'httpclient', 'libwww', 'scrapy', 'feedfetcher',
    ];

    /**
     * Fragmentos del dominio de referencia para cada origen conocido.
     *
     * @var array<string, list<string>>
     */
    private const SOURCES = [
        'google' => ['google.'],
        'whatsapp' => ['whatsapp.com', 'wa.me', 'l.wl.co'],
        'instagram' => ['instagram.com'],
        'facebook' => ['facebook.com', 'fb.me', 'fb.com'],
    ];

    private const TIMEZONE = 'America/Bogota';

    public function __construct(private Request $request) {}

    public static function fromRequest(Request $request): self
    {
        return new self($request);
    }

    public function isBot(): bool
    {
        $userAgent = $this->userAgent();

        return $userAgent === '' || Str::contains($userAgent, self::BOT_PATTERNS);
    }

    public function isAdmin(): bool
    {
        return $this->request->hasSession()
            && (bool) $this->request->session()->get('admin_logged_in');
    }

    /**
     * @return 'mobile'|'desktop'
     */
    public function device(): string
    {
        return Str::contains($this->userAgent(), ['mobile', 'android', 'iphone', 'ipad', 'ipod'])
            ? 'mobile'
            : 'desktop';
    }

    /**
     * Cómo entró el visitante al sitio; null cuando navega de una página propia a otra.
     *
     * Las visitas las avisa el navegador, así que su origen llega en $referrer (document.referrer);
     * sin él se usa la cabecera Referer de la petición.
     *
     * @return 'directo'|'google'|'whatsapp'|'instagram'|'facebook'|'otro'|null
     */
    public function source(?string $referrer = null): ?string
    {
        $referrer ??= (string) $this->request->headers->get('referer');
        $refererHost = Str::lower((string) parse_url($referrer, PHP_URL_HOST));

        if ($refererHost === '') {
            return 'directo';
        }

        if ($refererHost === Str::lower($this->request->getHost())) {
            return null;
        }

        foreach (self::SOURCES as $source => $hostFragments) {
            if (Str::contains($refererHost, $hostFragments)) {
                return $source;
            }
        }

        return 'otro';
    }

    /**
     * Código que identifica al mismo visitante solo durante un día de Bogotá.
     *
     * Usa una sal aleatoria por día que se descarta a los dos días: después nadie,
     * ni siquiera con la llave de la aplicación, puede relacionar el código con una IP.
     */
    public function visitorHash(): string
    {
        $day = now(self::TIMEZONE)->toDateString();

        $dailySalt = Cache::remember(
            'site-stats:visitor-salt:'.$day,
            now()->addDays(2),
            fn (): string => Str::random(40),
        );

        return hash('sha256', $dailySalt.'|'.$this->request->ip().'|'.$this->request->userAgent());
    }

    private function userAgent(): string
    {
        return Str::lower(trim((string) $this->request->userAgent()));
    }
}
