<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
{
    Schema::table('creators', function (Blueprint $table) {
        if (!Schema::hasColumn('creators','project_id')) {
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
        }
        if (!Schema::hasColumn('creators','name')) {
            $table->string('name', 100);
        }
        if (!Schema::hasColumn('creators','url')) {
            $table->string('url', 255)->nullable();
        }
        if (!Schema::hasColumn('creators','position')) {
            $table->unsignedInteger('position')->default(0);
        }
        // índice (só crie se precisar mesmo; evite duplicar)
        // $table->index(['project_id','position'], 'creators_project_id_position_index');
    });
}

public function down(): void
{
    Schema::table('creators', function (Blueprint $table) {
        // cheque antes de dropar
        if (Schema::hasColumn('creators','project_id')) {
            $table->dropConstrainedForeignId('project_id');
        }
        if (Schema::hasColumn('creators','position')) {
            // se criou o índice acima, drope pelo nome
            // $table->dropIndex('creators_project_id_position_index');
        }
        $cols = collect(['name','url','position'])->filter(fn($c)=>Schema::hasColumn('creators',$c))->all();
        if ($cols) $table->dropColumn($cols);
    });
}

};
