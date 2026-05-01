<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('category', ['Income', 'Savings', 'Bills', 'Transfers', 'Fees'])->default('Transfers');
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->enum('action_source', ['UI', 'API', 'System'])->default('System');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['category', 'ip_address', 'user_agent', 'action_source']);
        });
    }
};
