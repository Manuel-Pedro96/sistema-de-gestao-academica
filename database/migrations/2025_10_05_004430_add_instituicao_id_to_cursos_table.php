<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->foreignId('instituicao_id')
                ->nullable()
                ->constrained('instituicaos')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('cursos', function (Blueprint $table) {
            $table->dropForeign(['instituicao_id']);
            $table->dropColumn('instituicao_id');
        });
    }
};
