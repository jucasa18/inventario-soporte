<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de registros de mantenimiento.
     */
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();

            // Equipo al que se realiza el mantenimiento.
            $table->foreignId('equipment_id')
                ->constrained('equipment')
                ->restrictOnDelete();

            // Usuario responsable del mantenimiento.
            $table->foreignId('technician_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Tipo de mantenimiento.
            // preventive: preventivo.
            // corrective: correctivo.
            $table->string('maintenance_type', 30);

            // Estado del mantenimiento.
            $table->string('status', 30)->default('scheduled');

            // Fechas programadas y ejecutadas.
            $table->date('scheduled_date')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->date('next_maintenance_date')->nullable();

            // Descripción del problema o motivo.
            $table->text('description')->nullable();

            // Actividades realizadas.
            $table->longText('work_performed')->nullable();

            // Refacciones y materiales utilizados.
            $table->json('parts_used')->nullable();

            // Costo total del mantenimiento.
            $table->decimal('cost', 12, 2)->nullable();

            // Observaciones adicionales.
            $table->text('observations')->nullable();

            // Fechas de creación y actualización.
            $table->timestamps();

            // Índices para consultas y reportes.
            $table->index(['equipment_id', 'maintenance_type']);
            $table->index(['status', 'scheduled_date']);
            $table->index('next_maintenance_date');
        });
    }

    /**
     * Eliminar la tabla de mantenimiento.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};