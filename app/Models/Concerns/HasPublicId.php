<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Da a cada registro un código aleatorio (ULID) que se usa en las direcciones
 * en lugar del id numérico, para que no se puedan adivinar otros registros.
 */
trait HasPublicId
{
    public static function bootHasPublicId(): void
    {
        static::creating(function (self $model): void {
            $model->public_id ??= Str::lower((string) Str::ulid());
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }
}
