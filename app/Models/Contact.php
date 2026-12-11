<?php

namespace App\Models;

use App\Models\Concerns\HasPublicId;
use Database\Factories\ContactFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class Contact extends Model
{
    /** @use HasFactory<ContactFactory> */
    use HasFactory, HasPublicId, Prunable;

    /**
     * Meses que se guarda un mensaje del formulario (política de datos, punto 6).
     */
    public const RETENTION_MONTHS = 12;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'service_interest',
        'message',
        'read',
        'privacy_accepted_at',
    ];

    protected $casts = [
        'read' => 'boolean',
        'privacy_accepted_at' => 'datetime',
    ];

    // Label legible para la categoría de interés
    public function getServiceLabelAttribute(): string
    {
        return match ($this->service_interest) {
            'diseno' => 'Diseño Web',
            'diseno_basico' => 'Diseño Web: Plan Básico',
            'diseno_intermedio' => 'Diseño Web: Plan Intermedio',
            'diseno_premium' => 'Diseño Web: Plan Premium',
            'ciberseguridad' => 'Ciberseguridad',
            'servicios_tecnicos' => 'Servicios Técnicos',
            default => 'Otro',
        };
    }

    /**
     * Mensajes que "php artisan model:prune" borra: los de más de 12 meses (tarea diaria en cPanel).
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::where('created_at', '<=', now()->subMonths(self::RETENTION_MONTHS));
    }
}
