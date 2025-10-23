<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InstituicaoResource\Pages;
use App\Models\Instituicao;
use App\Models\Provincia;
use App\Models\Municipio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;

class InstituicaoResource extends Resource
{
    protected static ?string $model = Instituicao::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?string $navigationGroup = 'Gestão Acadêmica';
    protected static ?string $modelLabel = 'Instituição';
    protected static ?string $pluralModelLabel = 'Instituições';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nome_instituicao')
                    ->label('Nome da Instituição')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Section::make('Endereço')
                    ->schema([
                        Forms\Components\TextInput::make('logradouro')
                            ->label('Rua / Logradouro')
                            ->required(),

                        Forms\Components\TextInput::make('numero')
                            ->label('Número')
                            ->nullable(),

                        Forms\Components\TextInput::make('bairro')
                            ->label('Bairro')
                            ->required(),

                        Forms\Components\Select::make('provincia_id')
                            ->label('Província')
                            ->options(Provincia::pluck('nome', 'id'))
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->required(),

                        Forms\Components\Select::make('municipio_id')
                            ->label('Município')
                            ->options(function (callable $get) {
                                $provinciaId = $get('provincia_id');
                                if (!$provinciaId) {
                                    return [];
                                }
                                return Municipio::where('provincia_id', $provinciaId)
                                    ->pluck('nome', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\TextInput::make('cep')
                            ->label('CEP')
                            ->nullable(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Contatos')
                    ->schema([
                        Forms\Components\Repeater::make('contatos')
                            ->relationship('contatos')
                            ->schema([
                                Forms\Components\Select::make('tipo')
                                    ->label('Tipo de Contato')
                                    ->options([
                                        'telefone' => 'Telefone',
                                        'email'    => 'E-mail',
                                        'whatsapp' => 'WhatsApp',
                                    ])
                                    ->required(),

                                Forms\Components\TextInput::make('valor')
                                    ->label('Valor')
                                    ->required()
                                    ->rules(function (callable $get, $record) {
                                        $tipo = $get('tipo');

                                        return [
                                            match ($tipo) {
                                                'telefone', 'whatsapp' => 'regex:/^[0-9]{9}$/',
                                                'email' => 'email',
                                                default => 'string',
                                            },
                                            Rule::unique('contatos', 'valor')
                                                ->ignore($record?->id),
                                        ];
                                    })
                                    ->placeholder(fn (callable $get) => match ($get('tipo')) {
                                        'telefone' => 'Ex: 934883403',
                                        'whatsapp' => 'Ex: 934883403',
                                        'email'    => 'exemplo@email.com',
                                        default    => '',
                                    }),
                            ])
                            ->columns(2)
                            ->createItemButtonLabel('Adicionar Contato'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nome_instituicao')
                    ->label('Nome da Instituição')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('endereco.bairro')
                    ->label('Bairro')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('endereco.municipio.nome')
                    ->label('Município')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('endereco.municipio.provincia.nome')
                    ->label('Província')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('Criado em')
                    ->sortable(),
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
            'index' => Pages\ListInstituicaos::route('/'),
            'create' => Pages\CreateInstituicao::route('/create'),
            'edit' => Pages\EditInstituicao::route('/{record}/edit'),
        ];
    }
}
