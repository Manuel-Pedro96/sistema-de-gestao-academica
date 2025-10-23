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
        Schema::create('responsavel_telefones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('responsavel_id')
                ->constrained('responsavels')
                ->onDelete('cascade');
            $table->string('tipo')->nullable(); // ex: "móvel", "fixo", "whatsapp"
            $table->string('numero');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('responsavel_telefones');
    }
};
