<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Dropar a foreign key primeiro
        DB::statement('ALTER TABLE contatos DROP FOREIGN KEY contatos_instituicao_id_foreign');

        // 2. Dropar o índice único
        DB::statement('ALTER TABLE contatos DROP INDEX contatos_instituicao_id_tipo_unique');

        // 3. Recriar a foreign key (sem o UNIQUE)
        DB::statement('ALTER TABLE contatos ADD CONSTRAINT contatos_instituicao_id_foreign FOREIGN KEY (instituicao_id) REFERENCES instituicaos(id) ON DELETE CASCADE');
    }

    public function down(): void
    {
        // Se quiser voltar atrás:
        DB::statement('ALTER TABLE contatos DROP FOREIGN KEY contatos_instituicao_id_foreign');
        DB::statement('ALTER TABLE contatos ADD UNIQUE contatos_instituicao_id_tipo_unique (instituicao_id, tipo)');
        DB::statement('ALTER TABLE contatos ADD CONSTRAINT contatos_instituicao_id_foreign FOREIGN KEY (instituicao_id) REFERENCES instituicaos(id) ON DELETE CASCADE');
    }
};
