<?php

// database/migrations/2025_10_15_000002_create_conversation_user_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('conversation_user', function (Blueprint $t) {
            $t->unsignedBigInteger('conversation_id');
            $t->unsignedBigInteger('user_id');
            $t->timestamp('last_read_at')->nullable();
            $t->primary(['conversation_id','user_id']);
            $t->foreign('conversation_id')->references('id')->on('conversations')->cascadeOnDelete();
            $t->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            // Ajuda em WHERE user_id / ORDER BY conversation_id
            $t->index(['user_id','conversation_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('conversation_user');
    }
};
