<?php

namespace App\Filament\Resources\PessoaResource\Pages;

use App\Filament\Resources\PessoaResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Endereco;

class CreatePessoa extends CreateRecord
{
    protected static string $resource = PessoaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Criar Endereço
        $endereco = Endereco::create([
            'logradouro'   => $data['logradouro'],
            'numero'       => $data['numero'] ?? null,
            'bairro'       => $data['bairro'],
            'municipio_id' => $data['municipio_id'],
            'cep'          => $data['cep'] ?? null,
        ]);

        // Vincular Endereço à Pessoa
        $data['endereco_id'] = $endereco->id;

        // Remover campos extras que não pertencem à tabela pessoas
        unset(
            $data['logradouro'],
            $data['numero'],
            $data['bairro'],
            $data['municipio_id'],
            $data['cep'],
            $data['provincia_id'],
            $data['pais_id'],
        );

        return $data;
    }
}
