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
        Schema::table('users', function (Blueprint $table) {
            // Adiciona o campo 'role' para diferenciar os tipos de usuário
            $table->string('role')->default('collaborator')->after('password');
            
            // Adiciona o campo para a intenção de colaboração, que pode ser nulo
            $table->string('collab_intention')->nullable()->after('role');
            
            // Adiciona o timestamp para o aceite dos termos (importante para LGPD)
            $table->timestamp('terms_accepted_at')->nullable()->after('remember_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'collab_intention', 'terms_accepted_at']);
        });
    }
};
