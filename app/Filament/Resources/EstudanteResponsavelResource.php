<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EstudanteResponsavelResource\Pages;
use App\Filament\Resources\EstudanteResponsavelResource\RelationManagers;
use App\Models\EstudanteResponsavel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EstudanteResponsavelResource extends Resource
{
    protected static ?string $model = EstudanteResponsavel::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Pessoas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('estudante_id')
                    ->label('Estudante')
                    ->relationship(
                        name: 'estudante',
                        titleAttribute: 'id', // precisa definir mas vamos sobrescrever via getOptionLabelFromRecordUsing
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record) => 
                        "{$record->pessoa->nome_completo} — {$record->pessoa->BI}"
                    )
                    ->searchable()
                    ->required()
                    ->preload(),
                Forms\Components\Select::make('responsavel_id')
                    ->label('Responsável')
                    ->relationship(
                        name: 'responsavel',
                        titleAttribute: 'id',
                    )
                    ->getOptionLabelFromRecordUsing(fn ($record) => 
                        "{$record->pessoa->nome_completo} — {$record->pessoa->BI}"
                    )
                    ->searchable()
                    ->required()
                    ->preload(),
                Forms\Components\TextInput::make('parentesco')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('estudante.pessoa.nome_completo')
                    ->label('Nome do Estudante')
                    ->sortable(),

                Tables\Columns\TextColumn::make('estudante.pessoa.BI')
                    ->label('BI do Estudante'),

                Tables\Columns\TextColumn::make('responsavel.pessoa.nome_completo')
                    ->label('Nome do Responsável')
                    ->sortable(),

                Tables\Columns\TextColumn::make('responsavel.pessoa.BI')
                    ->label('BI do Responsável'),
                Tables\Columns\TextColumn::make('parentesco')
                    ->searchable(),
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
            'index' => Pages\ListEstudanteResponsavels::route('/'),
            'create' => Pages\CreateEstudanteResponsavel::route('/create'),
            'edit' => Pages\EditEstudanteResponsavel::route('/{record}/edit'),
        ];
    }
}
