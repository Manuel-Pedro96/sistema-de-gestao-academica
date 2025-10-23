<?php

namespace App\Filament\Resources\ResponsavelResource\Pages;

use App\Filament\Resources\ResponsavelResource;
use Filament\Resources\Pages\EditRecord;

class EditResponsavel extends EditRecord
{
    protected static string $resource = ResponsavelResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $pessoa = $this->record->pessoa;
        $endereco = $pessoa->endereco;

        // Dados da pessoa
        $data['nome_completo']   = $pessoa->nome_completo;
        $data['BI']              = $pessoa->BI;
        $data['genero']          = $pessoa->genero;
        $data['data_nascimento'] = $pessoa->data_nascimento;

        // Dados do endereço
        if ($endereco) {
            $data['logradouro']   = $endereco->logradouro;
            $data['numero']       = $endereco->numero;
            $data['bairro']       = $endereco->bairro;
            $data['municipio_id'] = $endereco->municipio_id;
            $data['cep']          = $endereco->cep;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $pessoa = $this->record->pessoa;
        $endereco = $pessoa->endereco;

        // Atualiza Pessoa
        $pessoa->update([
            'nome_completo'   => $data['nome_completo'],
            'BI'              => $data['BI'],
            'genero'          => $data['genero'],
            'data_nascimento' => $data['data_nascimento'],
        ]);

        // Atualiza Endereço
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
    }
}
