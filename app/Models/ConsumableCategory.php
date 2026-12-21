<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsumableCategory extends Model
{
    use HasFactory;

    /**
     * Campos que pueden asignarse masivamente.
     */
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    /**
     * Conversiones de atributos.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Consumibles registrados en esta categoría.
     */
    public function consumables(): HasMany
    {
        return $this->hasMany(Consumable::class, 'category_id');
    }
}