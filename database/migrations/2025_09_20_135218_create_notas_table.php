<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('avaliacao_id')->constrained('avaliacoes')->onDelete('cascade');
            $table->foreignId('estudante_id')->constrained('estudantes')->onDelete('cascade');
            $table->decimal('nota', 5, 2); // ex: 15.50
            $table->timestamps();

            $table->unique(['avaliacao_id', 'estudante_id']); // 1 nota por avaliação/estudante
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
