<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use App\Models\ViewMatriculaAno;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables\Actions\Action;

class RelatorioEntradasPorAno extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationGroup = 'Relatórios';
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $title = 'Relatório de Entradas por Ano Letivo';
    protected static string $view = 'filament.pages.relatorio-entradas-por-ano';

    public function getTableQuery()
    {
        // ✅ A view retorna um Eloquent Builder automaticamente
        return ViewMatriculaAno::query();
    }

    public function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('ano')->label('Ano Letivo')->sortable(),
            Tables\Columns\TextColumn::make('total_estudantes')->label('Total de Estudantes')->sortable(),
        ];
    }

    public function getTableHeaderActions(): array
    {
        return [
            Action::make('exportar_pdf')
                ->label('Exportar PDF')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->action(function () {
                    $dados = ViewMatriculaAno::all();

                    if ($dados->isEmpty()) {
                        \Filament\Notifications\Notification::make()
                            ->title('Nenhum dado encontrado!')
                            ->warning()
                            ->send();
                        return;
                    }

                    $pdf = Pdf::loadView('pdf.relatorio-entradas-por-ano', [
                        'dados' => $dados,
                        'emitidoEm' => now()->format('d/m/Y H:i'),
                    ]);

                    return response()->streamDownload(
                        fn() => print($pdf->output()),
                        'relatorio_entradas_por_ano.pdf'
                    );
                }),
        ];
    }
}
