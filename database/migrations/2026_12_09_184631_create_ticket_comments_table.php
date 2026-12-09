<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla de comentarios de tickets.
     */
    public function up(): void
    {
        Schema::create('ticket_comments', function (Blueprint $table) {
            $table->id();

            // Ticket al que pertenece el comentario.
          $table->foreignId('ticket_id')
            ->constrained('tickets')
            ->restrictOnDelete();

            // Usuario que escribe el comentario.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Contenido del comentario.
            $table->longText('message');

            // Archivos adjuntos almacenados en storage.
            $table->json('attachments')->nullable();

            // Indica si el comentario es interno.
            $table->boolean('is_internal')->default(false);

            // Fechas de creación y actualización.
            $table->timestamps();

            // Índices para consultar conversaciones.
            $table->index(['ticket_id', 'created_at']);
            $table->index('user_id');
        });
    }

    /**
     * Eliminar la tabla de comentarios.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_comments');
    }
};