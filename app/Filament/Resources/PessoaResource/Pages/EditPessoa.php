<?php

namespace App\Filament\Resources\PessoaResource\Pages;

use App\Filament\Resources\PessoaResource;
use Filament\Resources\Pages\EditRecord;
use App\Models\Municipio;

class EditPessoa extends EditRecord
{
    protected static string $resource = PessoaResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $endereco = $this->record->endereco;

        if ($endereco) {
            $municipio = $endereco->municipio;
            if ($municipio) {
                $provincia = $municipio->provincia;
                if ($provincia) {
                    $pais = $provincia->pais;
                    $data['pais_id'] = $pais->id ?? null;
                    $data['provincia_id'] = $provincia->id;
                }
                $data['municipio_id'] = $municipio->id;
            }

            $data['logradouro'] = $endereco->logradouro;
            $data['numero']     = $endereco->numero;
            $data['bairro']     = $endereco->bairro;
            $data['cep']        = $endereco->cep;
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

        // remover campos extras antes de salvar pessoa
        unset(
            $data['logradouro'],
            $data['numero'],
            $data['bairro'],
            $data['municipio_id'],
            $data['cep'],
            $data['provincia_id'],
            $data['pais_id']
        );

        return $data;
    }
}
