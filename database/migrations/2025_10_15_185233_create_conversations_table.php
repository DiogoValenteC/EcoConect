<?php

// database/migrations/2025_10_15_000001_create_conversations_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('conversations', function (Blueprint $t) {
            $t->id();
            $t->boolean('is_direct')->default(true);
            $t->timestamps(); // updated_at = última atividade
        });
    }
    public function down(): void {
        Schema::dropIfExists('conversations');
    }
};
