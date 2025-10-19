<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // status: draft|published (usar string simples por enquanto)
            if (! Schema::hasColumn('projects', 'status')) {
                $table->string('status', 20)
                      ->default('published')   // pode trocar para 'draft' se preferir
                      ->index()
                      ->after('slug');
            }

            // opcional: contador para ordenar por popularidade no futuro
            if (! Schema::hasColumn('projects', 'views_count')) {
                $table->unsignedBigInteger('views_count')->default(0)->after('status');
            }
        });

        // índice composto para listagem por "recentes" com filtro de status
        // (nome explícito para facilitar o down)
        DB::statement('CREATE INDEX IF NOT EXISTS projects_status_created_idx ON projects (status, created_at DESC)');

        // garantir slug único (remova se já for unique)
        // OBS: se já existir esse índice, o migrate acusará; nesse caso, comente a linha abaixo.
       
        // garantir que linhas existentes tenham status
        DB::table('projects')->whereNull('status')->update(['status' => 'published']);
    }

    public function down(): void
    {
        // remover índices nomeados
        DB::statement('DROP INDEX IF EXISTS projects_status_created_idx');

        Schema::table('projects', function (Blueprint $table) {
            // dropar unique do slug se foi criado aqui
            $table->dropUnique('projects_slug_unique');

            if (Schema::hasColumn('projects', 'views_count')) {
                $table->dropColumn('views_count');
            }
            if (Schema::hasColumn('projects', 'status')) {
                $table->dropIndex(['status']); // índice simples da coluna
                $table->dropColumn('status');
            }
        });
    }
};
