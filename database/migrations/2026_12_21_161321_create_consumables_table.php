<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de consumibles.
     */
    public function up(): void
    {
        Schema::create('consumables', function (Blueprint $table) {
            $table->id();

            // Identificación.
            $table->string('code', 50)->unique();
            $table->string('name', 150);

            // Clasificación.
            $table->foreignId('category_id')
                ->constrained('consumable_categories')
                ->restrictOnDelete();

            // Información general.
            $table->text('description')->nullable();
            $table->string('unit', 30)->default('pieza');

            // Control de existencias.
            $table->decimal('stock', 12, 2)->default(0);
            $table->decimal('minimum_stock', 12, 2)->default(0);

            // Información de adquisición.
            $table->decimal('unit_cost', 12, 2)->nullable();
            $table->string('supplier', 150)->nullable();

            // Ubicación y estado.
            $table->string('location', 150)->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Índices para consultas y alertas.
            $table->index(['is_active', 'category_id']);
            $table->index(['stock', 'minimum_stock']);
        });
    }

    /**
     * Eliminar la tabla de consumibles.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumables');
    }
};