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
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;

class RelatorioEstudantesPorTurma extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationGroup = 'Relatórios';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $title = 'Relatório de Estudantes por Turma';
    protected static string $view = 'filament.pages.relatorio-estudantes-por-turma';

    // 🔹 1. Query principal
    public function getTableQuery()
    {
        return Matricula::query()->with(['estudante.pessoa', 'turma', 'status']);
    }

    // 🔹 2. Colunas
    public function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('estudante.pessoa.nome_completo')
                ->label('Nome do Estudante'),
            Tables\Columns\TextColumn::make('turma.nome_turma')
                ->label('Turma'),
            Tables\Columns\TextColumn::make('status.descricao_status')
                ->label('Estado'),
            Tables\Columns\TextColumn::make('data_matricula')
                ->label('Data da Matrícula')
                ->date(),
        ];
    }

    // 🔹 3. Filtros
    public function getTableFilters(): array
    {
        return [
            Tables\Filters\SelectFilter::make('turma_id')
                ->label('Filtrar por Turma')
                ->options(Turma::pluck('nome_turma', 'id')->toArray()),
        ];
    }

    // ✅ 4. Ação no TOPO da tabela (com formulário de seleção)
    public function getTableHeaderActions(): array
    {
        return [
            Action::make('exportar_pdf')
                ->label('Exportar Relatório em PDF')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->form([
                    Select::make('turma_id')
                        ->label('Selecione a Turma')
                        ->options(Turma::pluck('nome_turma', 'id'))
                        ->required(),

                    Select::make('estado')
                        ->label('Estado da Matrícula')
                        ->options([
                            'Todos' => 'Todos',
                            'Confirmada' => 'Confirmada',
                            'Em análise' => 'Em análise',
                            'Cancelado' => 'Cancelado',
                        ])
                        ->default('Todos'),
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

                    // 🔹 Filtro por estado (opcional)
                    $matriculas = Matricula::with(['estudante.pessoa', 'turma.curso', 'turma.anoLetivo', 'status'])
                        ->where('turma_id', $turma->id)
                        ->when($data['estado'] !== 'Todos', function ($query) use ($data) {
                            $query->whereHas('status', fn($q) =>
                                $q->whereRaw('LOWER(descricao_status) LIKE ?', [strtolower($data['estado']) . '%'])
                            );
                        })
                        ->get()
                        ->sortBy(fn($m) => $m->estudante->pessoa->nome_completo ?? '')
                        ->values();

                    if ($matriculas->isEmpty()) {
                        Notification::make()
                            ->title('Nenhum estudante encontrado para este estado.')
                            ->warning()
                            ->send();
                        return;
                    }

                    $pdf = Pdf::loadView('pdf.relatorio-turma', [
                        'turma' => $turma,
                        'matriculas' => $matriculas,
                        'estadoSelecionado' => $data['estado'],
                        'emitidoEm' => now()->format('d/m/Y H:i'),
                    ]);

                    return response()->streamDownload(
                        fn() => print($pdf->output()),
                        'relatorio_turma_' . str_replace(' ', '_', strtolower($turma->nome_turma)) . '.pdf'
                    );
                }),
        ];
    }
}
