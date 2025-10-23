<?php

namespace App\Filament\Resources\ResponsavelResource\Pages;

use App\Filament\Resources\ResponsavelResource;
use App\Models\Pessoa;
use App\Models\Endereco;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;

class CreateResponsavel extends CreateRecord
{
    protected static string $resource = ResponsavelResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        try {
            // ✅ Cria o endereço
            $endereco = Endereco::create([
                'logradouro'   => $data['logradouro'],
                'numero'       => $data['numero'] ?? null,
                'bairro'       => $data['bairro'],
                'municipio_id' => $data['municipio_id'],
                'cep'          => $data['cep'] ?? null,
            ]);

            // ✅ Verifica se já existe uma pessoa com o mesmo BI
            $pessoa = Pessoa::firstOrCreate(
                ['BI' => $data['BI']], // condição de busca
                [ // dados usados se for uma nova pessoa
                    'nome_completo'   => $data['nome_completo'],
                    'genero'          => $data['genero'],
                    'data_nascimento' => $data['data_nascimento'],
                    'endereco_id'     => $endereco->id,
                ]
            );

            // ✅ Atualiza o endereço se já existia, mas foi alterado
            if ($pessoa->wasRecentlyCreated === false) {
                $pessoa->update(['endereco_id' => $endereco->id]);
            }

            // ✅ Associa a pessoa ao responsável
            $data['pessoa_id'] = $pessoa->id;

            // 🔹 Remove os campos que não pertencem à tabela de responsáveis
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
            // ⚠️ Trata erros inesperados
            Notification::make()
                ->title('Erro ao cadastrar')
                ->body('Ocorreu um problema ao salvar o registro: ' . $e->getMessage())
                ->danger()
                ->send();

            $this->halt();
        }
    }
}
