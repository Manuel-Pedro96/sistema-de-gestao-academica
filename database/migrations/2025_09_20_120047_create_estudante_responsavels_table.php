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
        Schema::create('estudante_responsavels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudante_id')
                  ->constrained('estudantes')
                  ->onDelete('cascade');
            $table->foreignId('responsavel_id')
                  ->constrained('responsavels')
                  ->onDelete('cascade');
            $table->string('parentesco');
            $table->timestamps();
            $table->unique(['estudante_id', 'responsavel_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudante_responsavels');
    }
};
