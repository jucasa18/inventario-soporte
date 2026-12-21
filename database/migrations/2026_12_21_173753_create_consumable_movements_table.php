<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consumable_movements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('consumable_id')
                ->constrained('consumables')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('type', [
                'entrada',
                'salida',
                'ajuste',
            ]);

            $table->decimal('quantity', 12, 2);
            $table->decimal('previous_stock', 12, 2);
            $table->decimal('new_stock', 12, 2);

            $table->decimal('unit_cost', 12, 2)->nullable();

            $table->string('reference', 100)->nullable();
            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['consumable_id', 'type']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consumable_movements');
    }
};