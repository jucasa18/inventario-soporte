<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_email_logs', function (Blueprint $table) {
            // Permitir correos que no pertenecen a un ticket.
            $table->dropForeign(['ticket_id']);

            $table->foreignId('ticket_id')
                ->nullable()
                ->change();

            $table->foreign('ticket_id')
                ->references('id')
                ->on('tickets')
                ->restrictOnDelete();

            // Clasificar el origen del correo.
            $table->string('email_category')
                ->default('ticket');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_email_logs', function (Blueprint $table) {
            $table->dropForeign(['ticket_id']);
            $table->dropColumn('email_category');

            $table->foreignId('ticket_id')
                ->nullable(false)
                ->change();

            $table->foreign('ticket_id')
                ->references('id')
                ->on('tickets')
                ->restrictOnDelete();
        });
    }
};