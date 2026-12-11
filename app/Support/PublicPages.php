<?php

namespace App\Support;

/**
 * Páginas públicas del sitio: van en el mapa del sitio y son las únicas que cuentan visitas.
 */
final class PublicPages
{
    /**
     * Ruta de cada página y la vista de la que sale su fecha de última modificación.
     *
     * @var array<string, string>
     */
    public const VIEWS = [
        '/' => 'main',
        '/diseno' => 'design',
        '/servicios-tecnicos' => 'technical-services',
        '/ciberseguridad' => 'ciberseguridad',
        '/contacto' => 'contact',
        '/politica-de-datos' => 'privacy',
        '/terminos' => 'terms',
    ];

    public static function contains(string $path): bool
    {
        return array_key_exists($path, self::VIEWS);
    }
}
