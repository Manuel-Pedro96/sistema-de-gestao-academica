<?php

namespace App\Filament\Resources\InstituicaoResource\Pages;

use App\Filament\Resources\InstituicaoResource;
use Filament\Resources\Pages\EditRecord;

class EditInstituicao extends EditRecord
{
    protected static string $resource = InstituicaoResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $endereco = $this->record->endereco;

        if ($endereco) {
            $data['logradouro']   = $endereco->logradouro;
            $data['numero']       = $endereco->numero;
            $data['bairro']       = $endereco->bairro;
            $data['municipio_id'] = $endereco->municipio_id;
            $data['cep']          = $endereco->cep;
            $data['provincia_id'] = $endereco->municipio->provincia_id ?? null;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $endereco = $this->record->endereco;

        if ($endereco) {
            $endereco->update([
                'logradouro'   => $data['logradouro'],
                'numero'       => $data['numero'] ?? null,
                'bairro'       => $data['bairro'],
                'municipio_id' => $data['municipio_id'],
                'cep'          => $data['cep'] ?? null,
            ]);
        }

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
