<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NotaResource\Pages;
use App\Models\Nota;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;
use App\Models\Estudante;

class NotaResource extends Resource
{
    protected static ?string $model = Nota::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Gestão Acadêmica';
    protected static ?string $navigationLabel = 'Notas';
    protected static ?string $pluralModelLabel = 'Notas';
    protected static ?string $modelLabel = 'Nota';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('curso_id')
                    ->label('Curso')
                    ->options(\App\Models\Curso::pluck('nome_curso', 'id'))
                    ->reactive()
                    ->afterStateHydrated(function ($set, $record) {
                        if ($record && $record->avaliacao) {
                            $set('curso_id', $record->avaliacao->turmaDisciplina->turma->curso_id ?? null);
                        }
                    })
                    ->required(),


                Forms\Components\Select::make('turma_id')
                    ->label('Turma')
                    ->options(function (callable $get) {
                        $cursoId = $get('curso_id');
                        if (!$cursoId) return [];

                        return \App\Models\Turma::where('curso_id', $cursoId)
                            ->pluck('nome_turma', 'id');
                    })
                    ->afterStateHydrated(function ($set, $record) {
                        // Aqui sim podemos usar o $record
                        if ($record && $record->avaliacao) {
                            $set('turma_id', $record->avaliacao->turmaDisciplina->turma_id ?? null);
                        }
                    })
                    ->reactive()
                    ->required()
                    ->preload()
                    ->searchable(),


                Forms\Components\Select::make('disciplina_id')
                    ->label('Disciplina')
                    ->options(function (callable $get) {
                        $turmaId = $get('turma_id');
                        if (!$turmaId) return [];

                        return \App\Models\Disciplina::whereHas('turmaDisciplinas', function ($query) use ($turmaId) {
                            $query->where('turma_id', $turmaId);
                        })->pluck('nome_disciplina', 'id');
                    })
                    ->afterStateHydrated(function ($set, $record) {
                        if ($record && $record->avaliacao) {
                            // Se estiveres a editar, define automaticamente a disciplina ligada à turma_disciplina
                            $set('disciplina_id', $record->avaliacao->turmaDisciplina->disciplina_id ?? null);
                        }
                    })
                    ->reactive()
                    ->required()
                    ->disabled(fn (callable $get) => !$get('turma_id')) // só habilita quando a turma for selecionada
                    ->preload()
                    ->searchable(),


                Forms\Components\Select::make('avaliacao_id')
                    ->label('Avaliação')
                    ->options(function (callable $get) {
                        $disciplinaId = $get('disciplina_id');
                        if (!$disciplinaId) return [];
                        return \App\Models\Avaliacao::whereHas('turmaDisciplina', function ($query) use ($disciplinaId) {
                            $query->where('disciplina_id', $disciplinaId);
                        })->pluck('descricao', 'id');
                    })
                    ->reactive()
                    ->required()
                    ->searchable(),

                Forms\Components\Select::make('estudante_id')
                    ->label('Estudante')
                    ->options(function (callable $get, $record) {
                        $turmaId = $get('turma_id');
                        $avaliacaoId = $get('avaliacao_id');

                        $query = Estudante::query()->with('pessoa');

                        // 🔹 Filtra estudantes pela turma
                        if ($turmaId) {
                            $query->whereHas('matriculas', function ($q) use ($turmaId) {
                                $q->where('turma_id', $turmaId);
                            });
                        }

                        // 🔹 Evita mostrar estudantes que já têm nota nessa avaliação
                        if ($avaliacaoId) {
                            $estudantesComNota = \App\Models\Nota::where('avaliacao_id', $avaliacaoId)
                                ->pluck('estudante_id');
                            $query->whereNotIn('id', $estudantesComNota);
                        }

                        // 🔹 Se estiver editando, garante que o estudante atual apareça
                        if ($record && $record->estudante_id) {
                            $query->orWhere('id', $record->estudante_id);
                        }

                        // 🔹 Retorna [id => nome completo]
                        return $query->get()->mapWithKeys(fn ($estudante) => [
                            $estudante->id => $estudante->pessoa->nome_completo ?? "Estudante #{$estudante->id}",
                        ]);
                    })
                    ->afterStateHydrated(function ($set, $record) {
                        // 🔹 Garante que o campo apareça preenchido corretamente
                        if ($record && $record->estudante) {
                            $set('estudante_id', $record->estudante_id);
                        }
                    })
                    ->rules(function (callable $get, $record) {
                        $avaliacaoId = $get('avaliacao_id');

                        // ✅ corrigido: usa o builder correto e evita alias errado ("data.")
                        return [
                            Rule::unique('notas', 'estudante_id')
                                ->where(function ($query) use ($avaliacaoId) {
                                    return $query->where('avaliacao_id', $avaliacaoId);
                                })
                                ->ignore($record?->id),
                        ];
                    })
                    ->validationMessages([
                        'unique' => '⚠️ Este estudante já possui uma nota cadastrada para esta avaliação.',
                    ])
                    ->reactive()
                    ->searchable()
                    ->preload()
                    ->required()
                    ->helperText('Selecione o estudante correspondente à turma.'),

                Forms\Components\TextInput::make('nota')
                    ->label('Nota')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(20)
                    ->step(0.01)
                    ->helperText('Informe a nota de 0 a 20.'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('avaliacao.descricao')
                    ->label('Avaliação')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('estudante.pessoa.nome_completo')
                    ->label('Estudante')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nota')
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
            ->filters([])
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
            'index' => Pages\ListNotas::route('/'),
            'create' => Pages\CreateNota::route('/create'),
            'edit' => Pages\EditNota::route('/{record}/edit'),
        ];
    }
}
