<?php

namespace App\Filament\Widgets;

use App\Models\Matricula;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class EvolucaoMensalMatriculasChart extends ChartWidget
{
    protected static ?string $heading = '📈 Evolução Mensal de Matrículas Confirmadas';
    protected static ?int $sort = 4;

    protected function getData(): array
    {
        // 🔹 Buscar dados agrupados por mês (apenas "Confirmada")
        $dados = Matricula::query()
            ->join('status_matriculas', 'matriculas.status_matricula_id', '=', 'status_matriculas.id')
            ->where('status_matriculas.descricao_status', 'Confirmada')
            ->select(
                DB::raw('MONTH(matriculas.created_at) as mes'),
                DB::raw('COUNT(matriculas.id) as total')
            )
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        // 🔹 Gerar meses (1–12)
        $meses = collect(range(1, 12))
            ->map(fn($m) => Carbon::create()->month($m)->translatedFormat('M')); // abreviação tipo "Jan", "Fev"

        // 🔹 Garantir que meses sem dados retornem 0
        $totais = $meses->map(function ($nomeMes, $index) use ($dados) {
            $registro = $dados->firstWhere('mes', $index + 1);
            return $registro->total ?? 0;
        });

        // 🔹 Cores dinâmicas (azul → verde)
        $gradiente = [
            '#3b82f6', // azul inicial
            '#10b981', // verde final
        ];

        return [
            'datasets' => [
                [
                    'label' => 'Matrículas Confirmadas',
                    'data' => $totais,
                    'borderColor' => $gradiente[0],
                    'backgroundColor' => 'rgba(59,130,246,0.2)',
                    'pointBackgroundColor' => $gradiente[1],
                    'pointRadius' => 5,
                    'pointHoverRadius' => 7,
                    'fill' => true,
                    'tension' => 0.35, // curva suave
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $meses,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'font' => [
                            'size' => 12,
                        ],
                        'color' => '#374151', // cinza escuro
                    ],
                ],
                'title' => [
                    'display' => true,
                    'text' => 'Evolução Mensal de Matrículas Confirmadas',
                    'color' => '#111827',
                    'font' => [
                        'size' => 16,
                        'weight' => 'bold',
                    ],
                    'padding' => ['top' => 10, 'bottom' => 20],
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['color' => 'rgba(0,0,0,0.05)'],
                    'ticks' => ['color' => '#6b7280'],
                ],
                'x' => [
                    'grid' => ['color' => 'rgba(0,0,0,0.02)'],
                    'ticks' => ['color' => '#6b7280'],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
    
    /*public static function canView(): bool
    {
        $user = Auth::user();
        // Exemplo : apenas usuários com role = 'admin' podem ver este widget
         return $user && $user->role === 'admin';
    } */
}
