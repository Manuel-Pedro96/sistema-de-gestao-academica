<?php

namespace App\Filament\Widgets;

use App\Models\Estudante;
use App\Models\Curso;
use App\Models\Turma;
use App\Models\Matricula;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;


class EstatisticasGeraisWidget extends BaseWidget
{
    protected static ?int $sort = 1; // define a ordem de exibição

    protected function getStats(): array
    {
        $totalEstudantes = Estudante::count();
        $totalCursos = Curso::count();
        $totalTurmas = Turma::count();
        $matriculasConfirmadas = Matricula::whereHas('status', fn ($q) => 
            $q->where('descricao_status', 'Confirmada')
        )->count();

        return [
            Stat::make('Total de Estudantes', $totalEstudantes)
                ->icon('heroicon-o-users')
                ->color('primary'),

            Stat::make('Total de Cursos', $totalCursos)
                ->icon('heroicon-o-academic-cap')
                ->color('success'),

            Stat::make('Total de Turmas', $totalTurmas)
                ->icon('heroicon-o-rectangle-stack')
                ->color('info'),

            Stat::make('Matrículas Confirmadas', $matriculasConfirmadas)
                ->icon('heroicon-o-check-circle')
                ->color('warning'),
        ];
    }

   /* public static function canView(): bool
    {
        $user = Auth::user();
        // Exemplo : apenas usuários com role = 'admin' podem ver este widget
         return $user && $user->role === 'admin';
    }*/
}
