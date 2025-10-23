<?php

namespace App\Filament\Widgets;

use App\Models\Matricula;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EntradasPorAnoChart extends ChartWidget
{
    protected static ?string $heading = 'Entradas por Ano Letivo';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $dados = Matricula::query()
            ->join('turmas', 'matriculas.turma_id', '=', 'turmas.id')
            ->join('ano_letivos', 'turmas.ano_letivo_id', '=', 'ano_letivos.id')
            ->join('status_matriculas', 'matriculas.status_matricula_id', '=', 'status_matriculas.id')
            ->where('status_matriculas.descricao_status', 'Confirmada')
            ->select('ano_letivos.ano', DB::raw('COUNT(matriculas.id) AS total'))
            ->groupBy('ano_letivos.ano')
            ->orderBy('ano_letivos.ano')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Entradas Confirmadas',
                    'data' => $dados->pluck('total'),
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => $dados->pluck('ano'),
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // bar ser 'line', 'pie', 'bar' etc.
    }
    /*public static function canView(): bool
    {
        $user = Auth::user();
        // Exemplo : apenas usuários com role = 'admin' podem ver este widget
         return $user && $user->role === 'admin';
    }*/
}
