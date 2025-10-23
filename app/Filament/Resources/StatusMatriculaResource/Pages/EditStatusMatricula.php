<?php

namespace App\Filament\Resources\StatusMatriculaResource\Pages;

use App\Filament\Resources\StatusMatriculaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStatusMatricula extends EditRecord
{
    protected static string $resource = StatusMatriculaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
