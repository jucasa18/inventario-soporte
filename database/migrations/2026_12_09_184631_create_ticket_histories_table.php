
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear el historial de seguimiento de tickets.
     */
    public function up(): void
    {
        Schema::create('ticket_histories', function (Blueprint $table) {
            $table->id();

            // Ticket al que pertenece el movimiento.
            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->restrictOnDelete();

            // Usuario que realizó el cambio.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Tipo de acción realizada.
            $table->string('event', 50);

            // Valores anteriores y nuevos.
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            // Descripción del movimiento.
            $table->text('description')->nullable();

            // Fechas de creación y actualización.
            $table->timestamps();

            // Índices para consultas del historial.
            $table->index(['ticket_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index('event');
        });
    }

    /**
     * Eliminar el historial de tickets.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_histories');
    }
};