<?php

namespace App\Filament\Resources\EstudanteResponsavelResource\Pages;

use App\Filament\Resources\EstudanteResponsavelResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEstudanteResponsavel extends EditRecord
{
    protected static string $resource = EstudanteResponsavelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
