<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de devoluciones.
     */
    public function up(): void
    {
        Schema::create('equipment_returns', function (Blueprint $table) {
            $table->id();

            // Asignación que se está devolviendo.
            $table->foreignId('assignment_id')
                ->constrained('equipment_assignments')
                ->restrictOnDelete();

            // Usuario que recibe el equipo.
            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Fecha y hora de devolución.
            $table->dateTime('returned_at');

            // Condiciones físicas del equipo.
            $table->string('physical_condition', 30)->default('good');

            // Accesorios entregados junto con el equipo.
            $table->json('returned_accessories')->nullable();

            // Daños o faltantes detectados.
            $table->text('damage_description')->nullable();

            // Observaciones adicionales.
            $table->text('observations')->nullable();

            // Fechas de creación y actualización.
            $table->timestamps();

            // Índice para consultar devoluciones.
            $table->index('returned_at');
        });
    }

    /**
     * Eliminar la tabla de devoluciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment_returns');
    }
};