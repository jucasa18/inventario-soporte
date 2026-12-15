<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_email_logs', function (Blueprint $table) {
            $table->id();

            // Ticket relacionado con la notificación.
            $table->foreignId('ticket_id')
                ->constrained('tickets')
                ->restrictOnDelete();

            // Datos del destinatario.
            $table->string('recipient_name')->nullable();
            $table->string('recipient_email');
            $table->string('recipient_type');

            // Información del correo.
            $table->string('subject');
            $table->string('status')->default('pending');

            // Resultado del envío.
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();

            $table->timestamps();

            $table->index(['ticket_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_email_logs');
    }
};