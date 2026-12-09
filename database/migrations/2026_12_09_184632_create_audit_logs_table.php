
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Usuario que realizó la operación.
            // Puede ser NULL para intentos de acceso fallidos.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Tipo de evento: login, logout, created,
            // updated, deleted, login_failed, etc.
            $table->string('event', 50);

            // Módulo donde ocurrió la operación.
            $table->string('module', 100);

            // Descripción de la actividad.
            $table->text('description')->nullable();

            // Registro afectado mediante relación polimórfica.
            $table->nullableMorphs('subject');

            // Valores anteriores y nuevos.
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            // Información de conexión.
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Información de la solicitud.
            $table->text('url')->nullable();
            $table->string('http_method', 10)->nullable();

            // Identificador ingresado en intentos fallidos.
            $table->string('identifier')->nullable();

            // Fecha y hora del evento.
            $table->timestamp('created_at')->useCurrent();

            // Índices para consultar el historial.
            $table->index(['user_id', 'created_at']);
            $table->index(['event', 'created_at']);
            $table->index(['module', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
