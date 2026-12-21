<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de categorías de consumibles.
     */
    public function up(): void
    {
        Schema::create('consumable_categories', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Eliminar la tabla de categorías.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumable_categories');
    }
};