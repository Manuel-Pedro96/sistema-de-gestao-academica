<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('turma_disciplina_id')->constrained('turma_disciplinas')->onDelete('cascade');
            $table->string('descricao'); // Prova 1, Trabalho Final, etc.
            $table->date('data_avaliacao');
            $table->decimal('peso', 5, 2)->default(1.0); // peso da nota, ex: 0.3 = 30%
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};
