<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear las categorías de tickets.
     */
    public function up(): void
    {
        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();

            // Nombre de la categoría.
            $table->string('name', 100)->unique();

            // Descripción de la categoría.
            $table->text('description')->nullable();

            // Tiempo objetivo de atención en horas.
            $table->unsignedInteger('response_time_hours')->nullable();

            // Estado de la categoría.
            $table->boolean('is_active')->default(true);

            // Fechas de creación y actualización.
            $table->timestamps();
        });
    }

    /**
     * Eliminar la tabla de categorías.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_categories');
    }
};