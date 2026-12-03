<?php

namespace App\Models;

use Database\Factories\SiteEventFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Visita o clic anónimo en el sitio público (sin IP ni cookies).
 */
class SiteEvent extends Model
{
    /** @use HasFactory<SiteEventFactory> */
    use HasFactory;

    public const TYPE_VISIT = 'visit';

    public const TYPE_WHATSAPP = 'whatsapp';

    public const TYPE_AVISAME = 'avisame';

    public const UPDATED_AT = null;

    protected $fillable = ['type', 'path', 'label', 'source', 'device', 'visitor_hash'];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
