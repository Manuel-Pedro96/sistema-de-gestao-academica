<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MatriculaResource\Pages;
use App\Models\Matricula;
use App\Models\Estudante;
use App\Models\Turma;
use App\Models\StatusMatricula;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rule;
use Filament\Tables\Filters\TrashedFilter;


class MatriculaResource extends Resource
{
    protected static ?string $model = Matricula::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Gestão Acadêmica';
    protected static ?string $modelLabel = 'Matrícula';
    protected static ?string $pluralModelLabel = 'Matrículas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('estudante_id')
                    ->label('Estudante')
                    ->relationship('estudante', 'registro_academico')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->registro_academico} - {$record->pessoa->nome_completo}")
                    ->searchable()
                    ->required()
                    ->preload()
                    ->helperText('Selecione o estudante pelo RA ou nome.')
                    ->reactive(),

                Forms\Components\Select::make('turma_id')
                    ->label('Turma')
                    ->relationship('turma', 'nome_turma')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nome_turma} ({$record->curso->nome_curso})")
                    ->searchable()
                    ->required()
                    ->preload()
                    ->reactive()
                    ->rule(function (callable $get, $record) {
                        $estudanteId = $get('estudante_id');
                        $turmaId = $get('turma_id');

                        if (!$estudanteId || !$turmaId) {
                            return null;
                        }

                        $recordId = $record?->id ?? null; // garante que o ID seja reconhecido na edição

                        $turma = \App\Models\Turma::find($turmaId);
                        if (!$turma) {
                            return null;
                        }

                        $totalMatriculados = \App\Models\Matricula::where('turma_id', $turmaId)
                            ->whereNull('deleted_at')
                            ->count();

                        if ($turma->capacidade && $totalMatriculados >= $turma->capacidade) {
                            return function ($attribute, $value, $fail) use ($turma) {
                                $fail("A turma {$turma->nome_turma} já atingiu a capacidade máxima de {$turma->capacidade} alunos.");
                            };
                        }

                        $turmasMesmoCurso = \App\Models\Turma::where('curso_id', $turma->curso_id)->pluck('id');
                        $matriculaExistente = \App\Models\Matricula::where('estudante_id', $estudanteId)
                            ->whereIn('turma_id', $turmasMesmoCurso)
                            ->where('id', '!=', $recordId) // ignora a matrícula atual!
                            ->whereNull('deleted_at')
                            ->first();

                        if ($matriculaExistente) {
                            $turmaExistente = $matriculaExistente->turma;
                            $cursoNome = $turmaExistente->curso->nome_curso ?? 'desconhecido';
                            $turmaNome = $turmaExistente->nome_turma ?? 'desconhecida';

                            return function ($attribute, $value, $fail) use ($cursoNome, $turmaNome) {
                                $fail("Este estudante já está matriculado no curso {$cursoNome} (Turma {$turmaNome}).");
                            };
                        }

                        return \Illuminate\Validation\Rule::unique('matriculas', 'turma_id')
                            ->where(fn ($query) => $query
                                ->where('estudante_id', $estudanteId)
                                ->whereNull('deleted_at')
                            )
                            ->ignore($recordId);
                    })
                    ->validationMessages([
                        'unique' => 'Este estudante já foi matriculado nesta turma.',
                    ]),


                Forms\Components\Select::make('status_matricula_id')
                    ->label('Status da Matrícula')
                    ->relationship('status', 'descricao_status')
                    ->getOptionLabelFromRecordUsing(fn ($record) => strtoupper($record->descricao_status))
                    ->required()
                    ->preload(),

                Forms\Components\TextInput::make('numero_matricula')
                    ->label('Número da Matrícula')
                    ->disabled()
                    ->dehydrated(false)
                    ->visibleOn('edit')
                    ->hint('Gerado Automaticamente')
                    ->validationMessages([
                        'unique' => 'Já existe uma matrícula com este número.',
                    ]),


                Forms\Components\DatePicker::make('data_matricula')
                    ->label('Data de Matrícula')
                    ->default(now())
                    ->disabled(fn ($record) => $record !== null)
                    ->dehydrated(fn ($record) => $record === null)
                    ->required(),

                Forms\Components\DatePicker::make('data_encerramento')
                    ->label('Data de Encerramento')
                    ->after('data_matricula')
                    ->nullable()
                    ->rules(['after_or_equal:data_matricula']),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('estudante')
                    ->label('Estudante')
                    ->getStateUsing(fn ($record) => "{$record->estudante->registro_academico} - {$record->estudante->pessoa->nome_completo}")
                    ->searchable(['estudante.registro_academico', 'estudante.pessoa.nome_completo'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('turma')
                    ->label('Turma')
                    ->getStateUsing(fn ($record) => "{$record->turma->nome_turma} ({$record->turma->curso->nome_curso})")
                    ->searchable(['turma.nome_turma', 'turma.curso.nome_curso'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('status.descricao_status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => strtoupper($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('numero_matricula')
                    ->label('Número Matrícula')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('data_matricula')
                    ->date('d/m/Y')
                    ->label('Data Matrícula')
                    ->sortable(),

                Tables\Columns\TextColumn::make('data_encerramento')
                    ->date('d/m/Y')
                    ->label('Encerramento')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('Criado em')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->relationship('status', 'descricao_status')
                    ->label('Status'),
                    TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListMatriculas::route('/'),
            'create' => Pages\CreateMatricula::route('/create'),
            'edit' => Pages\EditMatricula::route('/{record}/edit'),
        ];
    }
}
