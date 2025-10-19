<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('verification_codes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('code_hash');                // Hash do código (não guardar em texto puro)
            $t->timestamp('expires_at');            // expira em X minutos
            $t->unsignedTinyInteger('attempts')->default(0);
            $t->timestamp('last_sent_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('verification_codes');
    }
};