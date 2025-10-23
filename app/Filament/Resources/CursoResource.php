<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CursoResource\Pages;
use App\Models\Curso;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;

class CursoResource extends Resource
{
    protected static ?string $model = Curso::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Gestão Acadêmica';
    protected static ?string $modelLabel = 'Curso';
    protected static ?string $pluralModelLabel = 'Cursos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nome_curso')
                    ->label('Nome do Curso')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('sigla')
                    ->label('Sigla')
                    ->required()
                    ->maxLength(10),

                Forms\Components\TextInput::make('duracao_anos')
                    ->label('Duração do Curso')
                    ->maxLength(250),

                Forms\Components\Select::make('instituicao_id')
                    ->label('Instituição')
                    ->relationship('instituicao', 'nome_instituicao')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->reactive()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nome_curso')
                    ->label('Nome do Curso')
                    ->sortable(),
                Tables\Columns\TextColumn::make('sigla')
                    ->label('Sigla'),
                Tables\Columns\TextColumn::make('duracao_anos')
                    ->label('Duração do Curso')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('instituicao.nome_instituicao')
                    ->label('Instituição')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y')
                    ->label('Criado em'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCursos::route('/'),
            'create' => Pages\CreateCurso::route('/create'),
            'edit' => Pages\EditCurso::route('/{record}/edit'),
        ];
    }

   /* public static function canAccess(): bool
    {
        return auth()->user()->role === 'Admin';
    } */
}
