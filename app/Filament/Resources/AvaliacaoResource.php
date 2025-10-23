<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AvaliacaoResource\Pages;
use App\Filament\Resources\AvaliacaoResource\RelationManagers;
use App\Models\Avaliacao;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AvaliacaoResource extends Resource
{
    protected static ?string $model = Avaliacao::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Gestão Acadêmica';
     protected static ?string $modelLabel = 'Avaliação';

    protected static ?string $pluralModelLabel = 'Avaliações';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('curso_id')
                    ->label('Curso')
                    ->options(\App\Models\Curso::pluck('nome_curso', 'id'))
                    ->searchable()
                    ->required()
                    ->reactive()
                    ->afterStateHydrated(function ($set, $record) {
                        if ($record && $record->turmaDisciplina) {
                            $set('curso_id', $record->turmaDisciplina->turma->curso_id);
                        }
                    }),

                Forms\Components\Select::make('turma_disciplina_id')
                    ->label('Turma / Disciplina')
                    ->options(function (callable $get, $record) {
                        $cursoId = $get('curso_id');

                        // Se estiver editando e ainda não houver curso_id carregado:
                        if (!$cursoId && $record && $record->turmaDisciplina) {
                            $cursoId = $record->turmaDisciplina->turma->curso_id;
                        }

                        if (!$cursoId) {
                            return [];
                        }

                        return \App\Models\TurmaDisciplina::whereHas('turma', function ($query) use ($cursoId) {
                                $query->where('curso_id', $cursoId);
                            })
                            ->get()
                            ->mapWithKeys(fn ($td) => [
                                $td->id => "{$td->turma->nome_turma} - {$td->disciplina->nome_disciplina}",
                            ]);
                    })
                    ->searchable()
                    ->required()
                    ->reactive()
                    ->afterStateHydrated(function ($set, $record) {
                        if ($record && $record->turma_disciplina_id) {
                            $set('turma_disciplina_id', $record->turma_disciplina_id);
                        }
                    })
                    ->disabled(fn (callable $get) => !$get('curso_id')),

                Forms\Components\TextInput::make('descricao')
                    ->label('Descrição')
                    ->required()
                    ->maxLength(255),

                Forms\Components\DatePicker::make('data_avaliacao')
                    ->label('Data da Avaliação')
                    ->required(),

                Forms\Components\TextInput::make('peso')
                    ->label('Peso')
                    ->required()
                    ->numeric()
                    ->default(1.00)
                    ->minValue(0),
            ]);
    }




    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('turmaDisciplina.nome_completo')
                    ->label('Turma / Disciplina')
                    ->searchable(),


                Tables\Columns\TextColumn::make('descricao')
                    ->searchable(),
                Tables\Columns\TextColumn::make('data_avaliacao')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('peso')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAvaliacaos::route('/'),
            'create' => Pages\CreateAvaliacao::route('/create'),
            'edit' => Pages\EditAvaliacao::route('/{record}/edit'),
        ];
    }
   /* public static function canAccess(): bool
    {
        return auth()->user()->role === 'Admin';
    }*/
}
