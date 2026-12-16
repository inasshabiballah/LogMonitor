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
        Schema::create('ip_scores', function (Blueprint $table) {
        $table->id();
        $table->string('ip_address', 45)->unique();
        $table->unsignedInteger('score')->default(0);
        $table->string('status')->default('normal');
        $table->timestamp('blocked_at')->nullable();
        $table->timestamp('last_event_at')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip_scores');
    }
};
