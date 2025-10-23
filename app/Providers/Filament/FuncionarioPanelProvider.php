<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;

class FuncionarioPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('funcionario')
            ->path('funcionario')
            ->login()
            ->colors([
                'primary' => Color::hex('#F59E0B'),
            ])
            ->discoverResources(in: app_path('Filament/Funcionario/Resources'), for: 'App\\Filament\\Funcionario\\Resources')
            ->discoverPages(in: app_path('Filament/Funcionario/Pages'), for: 'App\\Filament\\Funcionario\\Pages')
            ->authMiddleware([Authenticate::class])
            ->bootUsing(function () {
                if (auth()->check() && auth()->user()->role !== 'funcionario') {
                    abort(403, 'Acesso negado.');
                }
            });
    }
}
