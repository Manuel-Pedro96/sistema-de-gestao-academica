<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use App\Models\Curso;
use App\Models\Matricula;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class RelatorioEstudantesPorCurso extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationGroup = 'Relatórios';
    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';
    protected static ?string $title = 'Relatório de Estudantes por Curso';
    protected static string $view = 'filament.pages.relatorio-estudantes-por-curso';

    // 🔹 Query principal
    public function getTableQuery()
    {
        return Matricula::query()
            ->select(
                DB::raw('ROW_NUMBER() OVER (ORDER BY cursos.nome_curso ASC) AS id'),
                'cursos.nome_curso AS curso',
                DB::raw('COUNT(matriculas.id) AS total_estudantes')
            )
            ->join('turmas', 'matriculas.turma_id', '=', 'turmas.id')
            ->join('cursos', 'turmas.curso_id', '=', 'cursos.id')
            ->join('status_matriculas', 'matriculas.status_matricula_id', '=', 'status_matriculas.id')
            ->where('status_matriculas.descricao_status', 'Confirmada')
            ->groupBy('cursos.nome_curso')
            ->orderBy('cursos.nome_curso', 'asc');
    }

    // 🔹 Colunas da tabela
    public function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('curso')->label('Curso')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('total_estudantes')
                ->label('Total de Estudantes')
                ->sortable()
                ->alignCenter(),
        ];
    }

    // 🔹 Ações de cabeçalho (no topo)
    public function getTableHeaderActions(): array
    {
        return [
            Action::make('exportar_pdf')
                ->label('Exportar PDF')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->action(function () {
                    $dados = Matricula::query()
                        ->select(
                            DB::raw('ROW_NUMBER() OVER (ORDER BY cursos.nome_curso ASC) AS id'),
                            'cursos.nome_curso AS curso',
                            DB::raw('COUNT(matriculas.id) AS total_estudantes')
                        )
                        ->join('turmas', 'matriculas.turma_id', '=', 'turmas.id')
                        ->join('cursos', 'turmas.curso_id', '=', 'cursos.id')
                        ->join('status_matriculas', 'matriculas.status_matricula_id', '=', 'status_matriculas.id')
                        ->where('status_matriculas.descricao_status', 'Confirmada')
                        ->groupBy('cursos.nome_curso')
                        ->orderBy('cursos.nome_curso', 'asc')
                        ->get();

                    if ($dados->isEmpty()) {
                        \Filament\Notifications\Notification::make()
                            ->title('Nenhum dado encontrado!')
                            ->warning()
                            ->send();
                        return;
                    }

                    $pdf = Pdf::loadView('pdf.relatorio-estudantes-por-curso', [
                        'dados' => $dados,
                        'emitidoEm' => now()->format('d/m/Y H:i'),
                    ]);

                    return response()->streamDownload(
                        fn() => print($pdf->output()),
                        'relatorio_estudantes_por_curso.pdf'
                    );
                }),
        ];
    }
}
