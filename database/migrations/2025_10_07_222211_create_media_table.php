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
        Schema::create('media', function (Blueprint $table) {
        $table->id();

        $table->foreignId('project_id')->constrained()->onDelete('cascade');

        $table->string('type', 20);            // image | document | video
        $table->string('path');                // caminho (ou URL)
        $table->boolean('is_external')->default(false);
        $table->string('original_name')->nullable();
        $table->string('mime', 100)->nullable();
        $table->unsignedBigInteger('size')->default(0);
        $table->unsignedInteger('position')->default(0);

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
