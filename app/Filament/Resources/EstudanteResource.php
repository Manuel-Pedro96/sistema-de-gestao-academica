<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EstudanteResource\Pages;
use App\Models\Estudante;
use App\Models\Curso;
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
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;

class EstudanteResource extends Resource
{
    protected static ?string $model = Estudante::class;
    protected static ?string $navigationGroup = 'Pessoas';
    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Forms\Form $form): Forms\Form
{
    return $form
        ->schema([
            Card::make([
                Fieldset::make('Dados do Estudante')
                    ->schema([
                        TextInput::make('nome_completo')
                            ->label('Nome Completo')
                            ->required(),

                        TextInput::make('BI')
                            ->label('BI')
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

                        Fieldset::make('Endereço')
                            ->schema([
                                // ✅ País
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

                                // ✅ Província (filtrada por país)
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

                                // ✅ Município (filtrado por província)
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
                                    ->label('Número da Rua')
                                    ->nullable(),

                                TextInput::make('bairro')
                                    ->required(),

                                TextInput::make('cep')
                                    ->nullable(),
                            ]),
                    ]),

                Fieldset::make('Informações Acadêmicas')
                    ->schema([
                        // ✅ Instituição
                        Select::make('instituicao_id')
                            ->label('Instituição')
                            ->options(\App\Models\Instituicao::pluck('nome_instituicao', 'id'))
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateHydrated(function ($set, $record) {
                                if ($record && $record->curso?->instituicao_id) {
                                    $set('instituicao_id', $record->curso->instituicao_id);
                                }
                            })
                            ->afterStateUpdated(fn (callable $set) => $set('curso_id', null)),

                        // ✅ Curso (filtrado por instituição)
                        Select::make('curso_id')
                            ->label('Curso')
                            ->options(function (callable $get, $record) {
                                $instituicaoId = $get('instituicao_id')
                                    ?? $record?->curso?->instituicao_id;

                                if (!$instituicaoId) {
                                    return [];
                                }

                                return \App\Models\Curso::where('instituicao_id', $instituicaoId)
                                    ->pluck('nome_curso', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateHydrated(function ($set, $record) {
                                if ($record && $record->curso_id) {
                                    $set('curso_id', $record->curso_id);
                                }
                            }),

                        TextInput::make('registro_academico')
                            ->label('RA')
                            ->disabled(),

                        DatePicker::make('data_entrada')
                            ->label('Data da Entrada')
                            ->default(now())
                            ->disabled(fn ($record) => $record !== null)
                            ->dehydrated(fn ($record) => $record === null)
                            ->required(),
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
                    TextColumn::make('registro_academico')->searchable()->sortable(),
                    TextColumn::make('curso.nome_curso')->label('Curso')->sortable(),
                    TextColumn::make('pessoa.endereco.municipio.provincia.nome')->label('Província')->sortable(),
                    TextColumn::make('curso.instituicao.nome_instituicao')->label('Instituição')->sortable(),

                    TextColumn::make('data_entrada')->date()->sortable(),
                    TextColumn::make('created_at')->dateTime()->sortable()->toggleable(),
                    TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(),
                    ])
                ->headerActions([
    Action::make('export_pdf')
        ->label('Exportar Relatório PDF')
        ->icon('heroicon-o-printer')
        ->color('primary')
        ->action(fn() => static::gerarPDF()),
])
                ->actions([
                    Tables\Actions\EditAction::make(),
                    Action::make('export_pdf')
                        ->label('Exportar PDF')
                        ->icon('heroicon-o-printer')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($record) {
                        // Aqui você pode gerar o PDF individual do estudante, por exemplo
                        $pdf = Pdf::loadView('pdf.estudante', ['estudante' => $record]);
                        return response()->streamDownload(fn() => print($pdf->output()), 'estudante.pdf');
                        }),
                ])
                ->bulkActions([
                    Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    ]),
                ]);
            }

        public static function gerarPDF()
                {
                // Obtem todos os estudantes com suas relações
                $estudantes = \App\Models\Estudante::with([
                        'pessoa.endereco.municipio.provincia.pais',
                        'curso.instituicao'
                ])->get();

                // Gera o PDF usando uma view Blade
                if (! $record) {
                        throw new \Exception('Nenhum estudante encontrado para gerar PDF.');
                        }

                        $pdf = Pdf::loadView('pdf.estudante', ['estudante' => $record]);


                // Faz o download
                return response()->streamDownload(
                        fn() => print($pdf->output()),
                        'relatorio_estudantes.pdf'
                );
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
            'index' => Pages\ListEstudantes::route('/'),
            'create' => Pages\CreateEstudante::route('/create'),
            'edit' => Pages\EditEstudante::route('/{record}/edit'),
            ];
    }
}