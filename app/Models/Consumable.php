<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consumable extends Model
{
    use HasFactory;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'code',
        'name',
        'category_id',
        'description',
        'unit',
        'stock',
        'minimum_stock',
        'unit_cost',
        'supplier',
        'location',
        'is_active',
    ];

    /**
     * Conversiones de atributos.
     */
    protected function casts(): array
    {
        return [
            'stock' => 'decimal:2',
            'minimum_stock' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Categoría del consumible.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ConsumableCategory::class, 'category_id');
    }

    /**
     * Historial de movimientos.
     */
    public function movements(): HasMany
    {
        return $this->hasMany(ConsumableMovement::class);
    }

    /**
     * Determinar si requiere reabastecimiento.
     */
    public function needsRestocking(): bool
    {
        return $this->stock <= $this->minimum_stock;
    }
}