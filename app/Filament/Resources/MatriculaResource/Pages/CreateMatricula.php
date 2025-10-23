<?php

namespace App\Filament\Resources\MatriculaResource\Pages;

use App\Filament\Resources\MatriculaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CreateMatricula extends CreateRecord
{
    protected static string $resource = MatriculaResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        try {
            return parent::handleRecordCreation($data);

        } catch (QueryException $e) {
            if (Str::contains($e->getMessage(), 'matriculas_numero_matricula_unique')) {
                Notification::make()
                    ->title('Erro ao criar matrícula')
                    ->body('Já existe uma matrícula com este número.')
                    ->danger()
                    ->send();

                throw ValidationException::withMessages([
                'numero_matricula' => 'Já existe uma matrícula com este número.',
            ]);
            }

            throw $e; // outros erros continuam normais
        }
    }
}
