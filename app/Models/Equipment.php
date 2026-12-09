<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    use HasFactory;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'inventory_number',
        'serial_number',
        'category_id',
        'equipment_type',
        'brand',
        'model',
        'processor',
        'ram',
        'storage',
        'operating_system',
        'physical_condition',
        'status',
        'location',
        'purchase_date',
        'warranty_expiration',
        'supplier',
        'purchase_price',
        'description',
        'observations',
    ];

    /**
     * Conversiones de atributos.
     */
    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'warranty_expiration' => 'date',
            'purchase_price' => 'decimal:2',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relaciones
    |--------------------------------------------------------------------------
    */

    /**
     * Categoría del equipo.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(
            EquipmentCategory::class,
            'category_id'
        );
    }

    /**
     * Historial de asignaciones del equipo.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(EquipmentAssignment::class);
    }

    /**
     * Historial de mantenimientos del equipo.
     */
    public function maintenanceRecords(): HasMany
    {
        return $this->hasMany(MaintenanceRecord::class);
    }

    /**
     * Tickets relacionados con el equipo.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}