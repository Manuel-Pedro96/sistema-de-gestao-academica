<?php

namespace App\Filament\Resources\InstituicaoResource\Pages;

use App\Filament\Resources\InstituicaoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInstituicaos extends ListRecords
{
    protected static string $resource = InstituicaoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
