<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PessoaResource\Pages;
use App\Models\Municipio;
use App\Models\Pais;
use App\Models\Provincia;
use App\Models\Pessoa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class PessoaResource extends Resource
{
    protected static ?string $model = Pessoa::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Pessoas';
    protected static ?string $navigationLabel = 'Pessoas';
    protected static ?string $pluralModelLabel = 'Pessoas';
    protected static ?string $modelLabel = 'Pessoa';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make([
                    Fieldset::make('Dados Pessoais')
                        ->schema([
                            TextInput::make('nome_completo')
                                ->label('Nome Completo')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('BI')
                                ->label('Bilhete de Identidade')
                                ->required()
                                ->maxLength(20)
                                ->unique(ignoreRecord:true)
                                ->disabled(fn ($record) => $record !== null)
                                ->dehydrated(fn ($record) => $record === null),

                            Select::make('genero')
                                ->label('Gênero')
                                ->options([
                                    'M' => 'Masculino',
                                    'F' => 'Feminino',
                                    'Outro' => 'Outro',
                                ])
                                ->required(),

                            DatePicker::make('data_nascimento')
                                ->label('Data de Nascimento')
                                ->required(),
                        ]),

                    Fieldset::make('Endereço')
                        ->schema([
                            // País -> filtra Províncias
                            Select::make('pais_id')
                                ->label('País')
                                ->options(Pais::pluck('nome', 'id')->toArray())
                                ->searchable()
                                ->reactive()
                                ->required()
                                ->afterStateUpdated(fn ($state, callable $set) => $set('provincia_id', null)),

                            // Província -> filtra Municípios
                            Select::make('provincia_id')
                                ->label('Província')
                                ->options(function (callable $get) {
                                    $paisId = $get('pais_id');
                                    if (! $paisId) {
                                        return Provincia::pluck('nome', 'id')->toArray();
                                    }
                                    return Provincia::where('pais_id', $paisId)->pluck('nome', 'id')->toArray();
                                })
                                ->searchable()
                                ->reactive()
                                ->required()
                                ->afterStateUpdated(fn ($state, callable $set) => $set('municipio_id', null)),

                            // Município (valor persistido no Endereço)
                            Select::make('municipio_id')
                                ->label('Município')
                                ->options(function (callable $get) {
                                    $provinciaId = $get('provincia_id');
                                    if (! $provinciaId) {
                                        return Municipio::pluck('nome', 'id')->toArray();
                                    }
                                    return Municipio::where('provincia_id', $provinciaId)->pluck('nome', 'id')->toArray();
                                })
                                ->searchable()
                                ->required(),

                            TextInput::make('logradouro')->label('Rua')->required(),
                            TextInput::make('numero')->label('Número')->nullable(),
                            TextInput::make('bairro')->label('Bairro')->required(),
                            TextInput::make('cep')->label('CEP')->nullable(),
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nome_completo')->label('Nome')->searchable(),
                TextColumn::make('BI')->label('BI')->searchable(),
                TextColumn::make('genero')->label('Gênero'),
                TextColumn::make('data_nascimento')->label('Nascimento')->date(),

                // Endereço e relações
                TextColumn::make('endereco.logradouro')->label('Rua'),
                TextColumn::make('endereco.bairro')->label('Bairro'),
                TextColumn::make('endereco.municipio.nome')->label('Município'),
                TextColumn::make('endereco.municipio.provincia.nome')->label('Província'),
                TextColumn::make('endereco.municipio.provincia.pais.nome')->label('País'),

                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index'  => Pages\ListPessoas::route('/'),
            'create' => Pages\CreatePessoa::route('/create'),
            'edit'   => Pages\EditPessoa::route('/{record}/edit'),
        ];
    }
}
