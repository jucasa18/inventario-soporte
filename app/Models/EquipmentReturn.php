<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipmentReturn extends Model
{
    use HasFactory;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'assignment_id',
        'received_by',
        'returned_at',
        'physical_condition',
        'returned_accessories',
        'damage_description',
        'observations',
    ];

    /**
     * Conversiones de atributos.
     */
    protected function casts(): array
    {
        return [
            'returned_at' => 'datetime',
            'returned_accessories' => 'array',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relaciones
    |--------------------------------------------------------------------------
    */

    /**
     * Asignación a la que pertenece esta devolución.
     */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(
            EquipmentAssignment::class,
            'assignment_id'
        );
    }

    /**
     * Usuario que recibió el equipo.
     */
    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}