<?php

namespace App\Filament\Resources\TurmaResource\Pages;

use App\Filament\Resources\TurmaResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;

class CreateTurma extends CreateRecord
{
    protected static string $resource = TurmaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $data;
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        try {
            return static::getModel()::create($data);
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                Notification::make()
                    ->title('Erro ao Cadastrar Turma')
                    ->body('Já existe uma turma com esses mesmos dados.')
                    ->danger()
                    ->send();

                $this->halt(); // impede o Filament de continuar
            }

            Notification::make()
                ->title('Erro inesperado')
                ->body('Ocorreu um erro ao salvar a turma.')
                ->danger()
                ->send();

            $this->halt();
        }
    }
}
