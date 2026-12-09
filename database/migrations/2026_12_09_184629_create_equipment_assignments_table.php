<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de asignaciones de equipos.
     */
    public function up(): void
    {
        Schema::create('equipment_assignments', function (Blueprint $table) {
            $table->id();

            // Equipo que se entrega.
            $table->foreignId('equipment_id')
                ->constrained('equipment')
                ->restrictOnDelete();

            // Empleado que recibe el equipo.
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Usuario responsable de realizar la asignación.
            $table->foreignId('assigned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Datos del resguardo.
            $table->string('assignment_number', 50)->unique();
            $table->dateTime('assigned_at');

            // Estado de la asignación.
            $table->string('status', 30)->default('active');

            // Condiciones del equipo al momento de la entrega.
            $table->text('condition_on_delivery')->nullable();

            // Observaciones adicionales.
            $table->text('observations')->nullable();

            // Fechas de creación y actualización.
            $table->timestamps();

            // Índices para consultar asignaciones.
            $table->index(['employee_id', 'status']);
            $table->index(['equipment_id', 'status']);
            $table->index('assigned_at');
        });
    }

    /**
     * Eliminar la tabla de asignaciones.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment_assignments');
    }
};