<?php

namespace App\Filament\Resources\StatusMatriculaResource\Pages;

use App\Filament\Resources\StatusMatriculaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListStatusMatriculas extends ListRecords
{
    protected static string $resource = StatusMatriculaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
