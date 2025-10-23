<?php

namespace App\Filament\Widgets;

use App\Models\Matricula;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class EstudantesPorCursoChart extends ChartWidget
{
    protected static ?string $heading = 'Estudantes Confirmados por Curso';
    
    protected static ?int $sort = 3; // posição no dashboard

    protected function getData(): array
    {
        $dados = Matricula::query()
            ->join('turmas', 'matriculas.turma_id', '=', 'turmas.id')
            ->join('cursos', 'turmas.curso_id', '=', 'cursos.id')
            ->join('status_matriculas', 'matriculas.status_matricula_id', '=', 'status_matriculas.id')
            ->where('status_matriculas.descricao_status', 'Confirmada')
            ->select('cursos.nome_curso', DB::raw('COUNT(matriculas.id) AS total'))
            ->groupBy('cursos.nome_curso')
            ->orderBy('cursos.nome_curso')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Total de Estudantes',
                    'data' => $dados->pluck('total'),
                    'backgroundColor' => [
                        '#3b82f6', // azul
                        '#10b981', // verde
                        '#f59e0b', // amarelo
                        '#ef4444', // vermelho
                        '#8b5cf6', // roxo
                        '#ec4899', // rosa
                        '#14b8a6', // turquesa
                    ],
                ],
            ],
            'labels' => $dados->pluck('nome_curso'),
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // gráfico de pizza 🍕
    }
   /* public static function canView(): bool
    {
        $user = Auth::user();
        // Exemplo : apenas usuários com role = 'admin' podem ver este widget
         return $user && $user->role === 'admin';
    }*/
}
