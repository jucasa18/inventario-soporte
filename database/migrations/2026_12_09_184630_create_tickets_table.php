<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla principal de tickets.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            // Folio único del ticket.
            $table->string('ticket_number', 30)->unique();

            // Usuario que registra el ticket.
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Empleado que solicita el soporte.
            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            // Equipo relacionado con el incidente.
            $table->foreignId('equipment_id')
                ->nullable()
                ->constrained('equipment')
                ->nullOnDelete();

            // Categoría del ticket.
            $table->foreignId('category_id')
                ->constrained('ticket_categories')
                ->restrictOnDelete();

            // Técnico responsable.
            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Información del problema.
            $table->string('title', 200);
            $table->longText('description');

            // Clasificación y prioridad.
            $table->string('priority', 20)->default('medium');

            // Estados: open, in_progress, pending,
            // resolved, closed y cancelled.
            $table->string('status', 30)->default('open');

            // Fechas de seguimiento.
            $table->timestamp('due_at')->nullable();
            $table->timestamp('first_response_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('closed_at')->nullable();

            // Solución aplicada.
            $table->longText('resolution')->nullable();

            // Fechas de creación y actualización.
            $table->timestamps();
            $table->softDeletes();

            // Índices para consultas y reportes.
            $table->index(['status', 'priority']);
            $table->index(['assigned_to', 'status']);
            $table->index(['employee_id', 'created_at']);
            $table->index('created_at');
        });
    }

    /**
     * Eliminar la tabla de tickets.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};