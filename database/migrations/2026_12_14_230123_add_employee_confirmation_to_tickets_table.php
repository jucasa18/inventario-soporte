<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->timestamp('employee_confirmed_at')->nullable()->after('closed_at');

            $table->foreignId('employee_confirmed_by')
                ->nullable()
                ->after('employee_confirmed_at')
                ->constrained('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['employee_confirmed_by']);

            $table->dropColumn([
                'employee_confirmed_at',
                'employee_confirmed_by',
            ]);
        });
    }
};