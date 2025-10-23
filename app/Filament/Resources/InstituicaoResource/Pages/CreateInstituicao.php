<?php

namespace App\Filament\Resources\InstituicaoResource\Pages;

use App\Filament\Resources\InstituicaoResource;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Endereco;

class CreateInstituicao extends CreateRecord
{
    protected static string $resource = InstituicaoResource::class;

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

        // Vincular endereço à instituição
        $data['endereco_id'] = $endereco->id;

        // Remover campos que não pertencem à instituição
        unset(
            $data['logradouro'],
            $data['numero'],
            $data['bairro'],
            $data['municipio_id'],
            $data['cep'],
            $data['provincia_id']
        );

        return $data;
    }
}
