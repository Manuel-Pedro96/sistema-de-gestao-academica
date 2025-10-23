<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\ViewEstudantesInstituicao;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class RelatorioEstudantesPorInstituicao extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static ?string $navigationGroup = 'Relatórios';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static string $view = 'filament.pages.relatorio-estudantes-por-instituicao';

    public function table(Table $table): Table
    {
        return $table
            ->query(ViewEstudantesInstituicao::query())
            ->columns([
                
                TextColumn::make('instituicao')->label('Instituição')->searchable()->sortable(),
                TextColumn::make('total_estudantes')
                    ->label('Total de Estudantes')
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()->label('Total Geral')),
            ])
            ->filters([])
            ->headerActions([
                Action::make('exportar_pdf')
                    ->label('Exportar PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function () {
                        $dados = ViewEstudantesInstituicao::all();
                        $pdf = Pdf::loadView('pdf.relatorio-estudantes-instituicao', compact('dados'))
                            ->setPaper('a4', 'portrait');
                        $path = 'relatorios/relatorio_estudantes_instituicao.pdf';
                        Storage::disk('public')->put($path, $pdf->output());
                        return response()->download(storage_path('app/public/' . $path));
                    }),
            ]);
    }
}
