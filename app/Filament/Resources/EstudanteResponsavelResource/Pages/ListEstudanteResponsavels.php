<?php

namespace App\Filament\Resources\EstudanteResponsavelResource\Pages;

use App\Filament\Resources\EstudanteResponsavelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEstudanteResponsavels extends ListRecords
{
    protected static string $resource = EstudanteResponsavelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
