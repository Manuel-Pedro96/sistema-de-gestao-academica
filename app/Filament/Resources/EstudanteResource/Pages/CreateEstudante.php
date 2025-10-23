<?php

namespace App\Filament\Resources\EstudanteResource\Pages;

use App\Filament\Resources\EstudanteResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Pessoa;
use App\Models\Endereco;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;

class CreateEstudante extends CreateRecord
{
    protected static string $resource = EstudanteResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        try {
            // ✅ 1. Criar Endereço
            $endereco = Endereco::create([
                'logradouro'   => $data['logradouro'],
                'numero'       => $data['numero'] ?? null,
                'bairro'       => $data['bairro'],
                'municipio_id' => $data['municipio_id'],
                'cep'          => $data['cep'] ?? null,
            ]);

            // ✅ 2. Verificar se já existe Pessoa com o mesmo BI
            $pessoa = Pessoa::firstOrCreate(
                ['BI' => $data['BI']], // critério de busca
                [
                    'nome_completo'   => $data['nome_completo'],
                    'genero'          => $data['genero'],
                    'data_nascimento' => $data['data_nascimento'],
                    'endereco_id'     => $endereco->id,
                ]
            );

            // ✅ 3. Atualiza endereço se a pessoa já existia
            if ($pessoa->wasRecentlyCreated === false) {
                $pessoa->update(['endereco_id' => $endereco->id]);
            }

            // ✅ 4. Associar Pessoa ao Estudante
            $data['pessoa_id'] = $pessoa->id;

            // ✅ 5. Remover campos que não pertencem à tabela de estudantes
            unset(
                $data['nome_completo'],
                $data['BI'],
                $data['genero'],
                $data['data_nascimento'],
                $data['logradouro'],
                $data['numero'],
                $data['bairro'],
                $data['municipio_id'],
                $data['cep']
            );

            return $data;

        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                Notification::make()
                    ->title('Erro ao cadastrar')
                    ->body('Já existe uma pessoa cadastrada com este BI.')
                    ->danger()
                    ->send();
            } else {
                Notification::make()
                    ->title('Erro inesperado')
                    ->body('Ocorreu um erro ao salvar o registro.')
                    ->danger()
                    ->send();
            }

            $this->halt();
        }
    }
}
