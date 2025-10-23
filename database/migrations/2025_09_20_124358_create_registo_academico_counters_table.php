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
        Schema::create('registro_academico_counters', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('curso_id')
                          ->constrained('cursos');
                    $table->string('ano');
                    $table->integer('sequencia')
                          ->default(0);
                    $table->timestamps();

                    $table->unique(['curso_id', 'ano']); // garante 1 contador por curso/ano
                });
            }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registo_academico_counters');
    }
};
