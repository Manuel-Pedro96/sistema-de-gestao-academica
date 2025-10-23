<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StatusMatriculaResource\Pages;
use App\Filament\Resources\StatusMatriculaResource\RelationManagers;
use App\Models\StatusMatricula;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StatusMatriculaResource extends Resource
{
    protected static ?string $model = StatusMatricula::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Gestão Acadêmica';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('descricao_status')
                    ->required()
                    ->options([
                        'Confirmada' => "Confirmada",
                        'Cancelada' => "Cancelada",
                        'Em Análise' => "Em Análise",
                    ])
                    ->required()
                    ->unique(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('descricao_status')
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
            'index' => Pages\ListStatusMatriculas::route('/'),
            'create' => Pages\CreateStatusMatricula::route('/create'),
            'edit' => Pages\EditStatusMatricula::route('/{record}/edit'),
        ];
    }
}
