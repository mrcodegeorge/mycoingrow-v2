<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sub_accounts', function (Blueprint $table) {
            $table->date('target_date')->nullable();
            $table->enum('type', ['Savings', 'Travel Fund', 'Rent Fund', 'Education', 'Emergency Fund', 'Custom'])->default('Savings');
            $table->date('projected_completion_date')->nullable();
            $table->decimal('velocity_score', 8, 2)->nullable();
            $table->enum('risk_level', ['Low', 'Medium', 'High'])->default('Low');
            $table->timestamp('unlock_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sub_accounts', function (Blueprint $table) {
            $table->dropColumn(['target_date', 'type', 'projected_completion_date', 'velocity_score', 'risk_level', 'unlock_at']);
        });
    }
};
