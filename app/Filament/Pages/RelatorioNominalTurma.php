<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use App\Models\Turma;
use App\Models\Matricula;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables\Actions\Action;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Select;

class RelatorioNominalTurma extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationGroup = 'Relatórios';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $title = 'Relatório Nominal da Turma';
    protected static string $view = 'filament.pages.relatorio-nominal-turma';

    public function getTableQuery()
    {
        return Matricula::query()->with(['estudante.pessoa', 'turma.curso', 'turma.anoLetivo', 'status']);
    }

    public function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('estudante.pessoa.nome_completo')->label('Nome do Estudante'),
            Tables\Columns\TextColumn::make('estudante.pessoa.genero')->label('Sexo'),
            Tables\Columns\TextColumn::make('estudante.pessoa.data_nascimento')
                ->label('Idade')
                ->formatStateUsing(function ($state) {
                    if (!$state) return '—';
                    $data = \Carbon\Carbon::parse($state);
                    return $data->isPast() ? $data->age . ' anos' : '—';
                }),
            Tables\Columns\TextColumn::make('turma.regime')->label('Regime'),
            Tables\Columns\TextColumn::make('observacao')->label('Observação')->default('—'),
        ];
    }

    public function getTableFilters(): array
    {
        return [
            Tables\Filters\SelectFilter::make('turma_id')
                ->label('Filtrar por Turma')
                ->options(Turma::pluck('nome_turma', 'id')->toArray()),
        ];
    }

    // ✅ Cabeçalho com seleção de turma e status antes de exportar
    public function getTableHeaderActions(): array
    {
        return [
            Action::make('exportar_pdf')
                ->label('Exportar Lista Nominal')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->form([
                    Select::make('turma_id')
                        ->label('Selecione a Turma')
                        ->options(Turma::pluck('nome_turma', 'id'))
                        ->required(),

                    Select::make('status')
                        ->label('Estado da Matrícula')
                        ->options([
                            'Confirmada' => 'Confirmada',
                            'Em análise' => 'Em análise',
                            'Cancelada' => 'Cancelada',
                            'Todos' => 'Todos',
                        ])
                        ->default('Confirmado')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $turma = Turma::with(['curso', 'anoLetivo'])->find($data['turma_id']);

                    if (!$turma) {
                        Notification::make()
                            ->title('Turma não encontrada.')
                            ->danger()
                            ->send();
                        return;
                    }

                    $matriculas = Matricula::with(['estudante.pessoa', 'turma.curso', 'turma.anoLetivo', 'status'])
                        ->where('turma_id', $turma->id)
                        ->when($data['status'] !== 'Todos', function ($query) use ($data) {
                            $query->whereHas('status', fn($q) =>
                                $q->whereRaw('LOWER(descricao_status) LIKE ?', [strtolower($data['status']) . '%'])
                            );
                        })
                        ->get()
                        ->sortBy(fn($m) => $m->estudante->pessoa->nome_completo ?? '')
                        ->values();

                    if ($matriculas->isEmpty()) {
                        Notification::make()
                            ->title('Nenhum estudante encontrado com o estado selecionado.')
                            ->warning()
                            ->send();
                        return;
                    }

                    $pdf = Pdf::loadView('pdf.relatorio-nominal-turma', [
                        'turma' => $turma,
                        'matriculas' => $matriculas,
                        'emitidoEm' => now()->format('d/m/Y H:i'),
                        'statusSelecionado' => $data['status'],
                    ]);

                    return response()->streamDownload(
                        fn() => print($pdf->output()),
                        'lista_nominal_' . str_replace(' ', '_', strtolower($turma->nome_turma)) . '.pdf'
                    );
                }),
        ];
    }
}
