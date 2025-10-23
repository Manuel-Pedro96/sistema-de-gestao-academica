<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('estudantes', function (Blueprint $table) {
            $table->foreign('municipio_id')->references('id')->on('municipios');
        });
    }

    public function down(): void
    {
        Schema::table('estudantes', function (Blueprint $table) {
            $table->dropForeign(['municipio_id']);
        });
    }
};
