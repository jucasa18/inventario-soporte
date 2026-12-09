<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    use HasFactory;

    // La tabla solo utiliza created_at; no tiene updated_at.
    public const UPDATED_AT = null;

    // Campos que pueden asignarse de manera masiva.
    protected $fillable = [
        'user_id',
        'event',
        'module',
        'description',
        'subject_type',
        'subject_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'url',
        'http_method',
        'identifier',
    ];

    // Conversión automática de los campos JSON.
    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    // Usuario que realizó la acción.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Registro afectado: equipo, empleado, ticket, etc.
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }
}