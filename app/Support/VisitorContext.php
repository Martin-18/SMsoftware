<?php

namespace App\Support;

use Illuminate\Http\Request;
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
        'node-fetch', 'uptime', 'monitor',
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
     * @return 'directo'|'google'|'whatsapp'|'instagram'|'facebook'|'otro'
     */
    public function source(): string
    {
        $refererHost = Str::lower((string) parse_url((string) $this->request->headers->get('referer'), PHP_URL_HOST));

        if ($refererHost === '' || $refererHost === Str::lower($this->request->getHost())) {
            return 'directo';
        }

        foreach (self::SOURCES as $source => $hostFragments) {
            if (Str::contains($refererHost, $hostFragments)) {
                return $source;
            }
        }

        return 'otro';
    }

    /**
     * Código irreversible que identifica al mismo visitante solo durante un día de Bogotá.
     */
    public function visitorHash(): string
    {
        $day = now(self::TIMEZONE)->toDateString();

        return hash_hmac(
            'sha256',
            $this->request->ip().'|'.$this->request->userAgent().'|'.$day,
            (string) config('app.key'),
        );
    }

    private function userAgent(): string
    {
        return Str::lower(trim((string) $this->request->userAgent()));
    }
}
