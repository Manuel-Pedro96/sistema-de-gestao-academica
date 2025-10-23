<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TurmaResource\Pages;
use App\Models\Turma;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TurmaResource extends Resource
{
    protected static ?string $model = Turma::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Gestão Acadêmica';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Dados da Turma')
                    ->schema([
                            Forms\Components\Select::make('ano_letivo_id')
                                ->label('Ano Letivo')
                                ->relationship('anoLetivo', 'ano')
                                ->required()
                                ->reactive(),

                            Forms\Components\Select::make('instituicao_id')
                                ->label('Instituição')
                                ->relationship('instituicao', 'nome_instituicao')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->reactive(),

                            Forms\Components\Select::make('curso_id')
                                ->label('Curso')
                                ->options(function (callable $get) {
                                    $instituicaoId = $get('instituicao_id');

                                    if (!$instituicaoId) {
                                        return [];
                                    }

                                    // Filtra os cursos pela instituição selecionada
                                    return \App\Models\Curso::where('instituicao_id', $instituicaoId)
                                        ->pluck('nome_curso', 'id');
                                })
                                ->searchable()
                                ->preload()
                                ->required()
                                ->reactive(),

                            Forms\Components\TextInput::make('nome_turma')
                                ->label('Nome da Turma')
                                ->required()
                                ->maxLength(255)
                                ->reactive(),

                            Forms\Components\Select::make('turno')
                                ->label('Turno')
                                ->options([
                                    'Manhã' => 'Manhã',
                                    'Tarde' => 'Tarde',
                                    'Noite' => 'Noite',
                                ])
                                ->required(),

                            Forms\Components\TextInput::make('capacidade_maxima')
                                ->label('Capacidade Máxima')
                                ->numeric()
                                ->minValue(0)
                                ->default(50)
                                ->required(),

                            Forms\Components\Placeholder::make('duplicata_alert')
                                ->content(function (callable $get) {
                                    $nome = $get('nome_turma');
                                    $curso = $get('curso_id');
                                    $ano = $get('ano_letivo_id');
                                    $inst = $get('instituicao_id');

                                    if ($nome && $curso && $ano && $inst) {
                                        $existe = \App\Models\Turma::where('nome_turma', $nome)
                                            ->where('curso_id', $curso)
                                            ->where('ano_letivo_id', $ano)
                                            ->where('instituicao_id', $inst)
                                            ->exists();

                                        if ($existe) {
                                            return '⚠️ Já existe uma turma com este nome, curso, instituição e ano letivo.';
                                        }
                                    }

                                    return null;
                                })
                                ->visible(fn (callable $get) =>
                                    $get('nome_turma') && $get('curso_id') && $get('ano_letivo_id') && $get('instituicao_id')
                                )
                                ->columnSpanFull(),
                        ])
                        ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nome_turma')
                    ->label('Turma')
                    ->searchable(),

                Tables\Columns\TextColumn::make('turno')
                    ->label('Turno'),

                Tables\Columns\TextColumn::make('capacidade_maxima')
                    ->label('Capacidade')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('curso.nome_curso')
                    ->label('Curso')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('anoLetivo.ano')
                    ->label('Ano Letivo')
                    ->sortable(),

                Tables\Columns\TextColumn::make('instituicao.nome_instituicao')
                    ->label('Instituição')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTurmas::route('/'),
            'create' => Pages\CreateTurma::route('/create'),
            'edit' => Pages\EditTurma::route('/{record}/edit'),
        ];
    }
}
