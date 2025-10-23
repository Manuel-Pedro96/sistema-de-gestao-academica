<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResponsavelResource\Pages;
use App\Models\Responsavel;
use App\Models\Municipio;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ResponsavelResource extends Resource
{
    protected static ?string $model = Responsavel::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Pessoas';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Card::make([
                // ============================
                // DADOS PESSOAIS
                // ============================
                Fieldset::make('Dados do Responsável')
                    ->schema([
                        TextInput::make('nome_completo')
                            ->label('Nome Completo')
                            ->required(),

                        TextInput::make('BI')
                            ->label('Bilhete de Identidade')
                            ->required()
                            ->rule(function ($record) {
                                return \Illuminate\Validation\Rule::unique('pessoas', 'BI')
                                    ->ignore($record?->pessoa?->id);
                            }),

                        DatePicker::make('data_nascimento')
                            ->label('Data de Nascimento')
                            ->required(),

                        Select::make('genero')
                            ->label('Gênero')
                            ->options([
                                'M' => 'Masculino',
                                'F' => 'Feminino',
                                'Outro' => 'Outro',
                            ])
                            ->required(),
                    ]),

                // ============================
                // ENDEREÇO
                // ============================
                Fieldset::make('Endereço')
                    ->schema([
                        // País
                        Select::make('pais_id')
                            ->label('País')
                            ->options(\App\Models\Pais::pluck('nome', 'id'))
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateHydrated(function ($set, $record) {
                                if ($record && $record->pessoa?->endereco?->municipio?->provincia?->pais_id) {
                                    $set('pais_id', $record->pessoa->endereco->municipio->provincia->pais_id);
                                }
                            }),

                        // Província
                        Select::make('provincia_id')
                            ->label('Província')
                            ->options(function (callable $get, $record) {
                                $paisId = $get('pais_id')
                                    ?? $record?->pessoa?->endereco?->municipio?->provincia?->pais_id;

                                if (!$paisId) {
                                    return [];
                                }

                                return \App\Models\Provincia::where('pais_id', $paisId)
                                    ->pluck('nome', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateHydrated(function ($set, $record) {
                                if ($record && $record->pessoa?->endereco?->municipio?->provincia_id) {
                                    $set('provincia_id', $record->pessoa->endereco->municipio->provincia_id);
                                }
                            }),

                        // Município
                        Select::make('municipio_id')
                            ->label('Município')
                            ->options(function (callable $get, $record) {
                                $provinciaId = $get('provincia_id')
                                    ?? $record?->pessoa?->endereco?->municipio?->provincia_id;

                                if (!$provinciaId) {
                                    return [];
                                }

                                return \App\Models\Municipio::where('provincia_id', $provinciaId)
                                    ->pluck('nome', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateHydrated(function ($set, $record) {
                                if ($record && $record->pessoa?->endereco?->municipio_id) {
                                    $set('municipio_id', $record->pessoa->endereco->municipio_id);
                                }
                            }),

                        TextInput::make('logradouro')
                            ->label('Rua')
                            ->required(),

                        TextInput::make('numero')
                            ->label('Número')
                            ->nullable(),

                        TextInput::make('bairro')
                            ->label('Bairro')
                            ->required(),

                        TextInput::make('cep')
                            ->label('CEP')
                            ->nullable(),
                    ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pessoa.nome_completo')->label('Nome')->searchable(),
                TextColumn::make('pessoa.BI')->label('BI')->searchable(),
                TextColumn::make('pessoa.endereco.municipio.nome')->label('Município')->sortable(),
                TextColumn::make('pessoa.endereco.municipio.provincia.nome')->label('Província')->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResponsavels::route('/'),
            'create' => Pages\CreateResponsavel::route('/create'),
            'edit' => Pages\EditResponsavel::route('/{record}/edit'),
        ];
    }
}
