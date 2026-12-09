<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de equipos.
     */
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();

            // Identificadores del inventario.
            $table->string('inventory_number', 50)->unique();
            $table->string('serial_number', 100)->nullable()->unique();

            // Información general.
            $table->foreignId('category_id')
                ->constrained('equipment_categories')
                ->restrictOnDelete();

            $table->string('equipment_type', 50);
            $table->string('brand', 100)->nullable();
            $table->string('model', 150)->nullable();

            // Características técnicas.
            $table->string('processor', 150)->nullable();
            $table->string('ram', 50)->nullable();
            $table->string('storage', 100)->nullable();
            $table->string('operating_system', 100)->nullable();

            // Estado físico y operativo.
            $table->string('physical_condition', 30)->default('good');
            $table->string('status', 30)->default('available');

            // Ubicación del equipo.
            $table->string('location', 150)->nullable();

            // Información de adquisición.
            $table->date('purchase_date')->nullable();
            $table->date('warranty_expiration')->nullable();
            $table->string('supplier', 150)->nullable();
            $table->decimal('purchase_price', 12, 2)->nullable();

            // Información adicional.
            $table->text('description')->nullable();
            $table->text('observations')->nullable();

            // Fechas de creación y actualización.
            $table->timestamps();

            // Índices de consulta.
            $table->index(['status', 'category_id']);
            $table->index('equipment_type');
        });
    }

    /**
     * Eliminar la tabla de equipos.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};