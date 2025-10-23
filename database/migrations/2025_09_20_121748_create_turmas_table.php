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
        Schema::create('turmas', function (Blueprint $table) {
                $table->id();
                $table->string('nome_turma');
                $table->enum('turno', ['Manhã', 'Tarde', 'Noite']);
                $table->integer('capacidade_maxima');
                $table->foreignId('curso_id')->constrained('cursos');
                $table->foreignId('ano_letivo_id')->constrained('ano_letivos');
                $table->foreignId('instituicao_id')->constrained('instituicaos');
                $table->timestamps();

                $table->unique(['nome_turma', 'curso_id', 'ano_letivo_id', 'instituicao_id'], 'turma_unica');
            });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turmas');
    }
};
