<?php

// database/migrations/2025_10_15_000003_create_messages_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $t->text('body');
            $t->timestamps(); // created_at para ordenação

            // consultas mais comuns
            $t->index(['conversation_id','created_at']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('messages');
    }
};

