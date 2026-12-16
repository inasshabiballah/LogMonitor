<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('login_logs', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
              ->nullable()
              ->constrained()
              ->nullOnDelete();

        $table->string('username_tried')->nullable();
        $table->string('status');
        $table->string('ip_address', 45);
        $table->text('user_agent')->nullable();
        $table->string('failure_reason')->nullable();
        $table->timestamp('logged_at');

        $table->timestamps();

        $table->index(['ip_address', 'logged_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('login_logs');
    }
};
