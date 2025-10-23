<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contatos', function (Blueprint $table) {
            // adiciona a restrição única
            $table->unique(['instituicao_id', 'tipo']);
        });
    }

    public function down(): void
    {
        Schema::table('contatos', function (Blueprint $table) {
            // remove a restrição se der rollback
            $table->dropUnique(['instituicao_id', 'tipo']);
        });
    }
};
