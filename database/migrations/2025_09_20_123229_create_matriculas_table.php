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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudante_id')
                  ->constrained('estudantes');
            $table->foreignId('turma_id')
                  ->constrained('turmas');
            $table->foreignId('status_matricula_id')
                  ->constrained('status_matriculas');
            $table->string('numero_matricula')->unique();
            $table->date('data_matricula');
            $table->date('data_encerramento')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['estudante_id', 'turma_id'], 'matricula_unica');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
