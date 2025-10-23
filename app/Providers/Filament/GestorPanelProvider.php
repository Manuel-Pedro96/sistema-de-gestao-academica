<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;

class GestorPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('gestor')
            ->path('gestor')
            ->login()
            ->colors([
                'primary' => Color::hex('#10B981'),
            ])
            ->discoverResources(in: app_path('Filament/Gestor/Resources'), for: 'App\\Filament\\Gestor\\Resources')
            ->discoverPages(in: app_path('Filament/Gestor/Pages'), for: 'App\\Filament\\Gestor\\Pages')
            ->authMiddleware([Authenticate::class])
            ->bootUsing(function () {
                if (auth()->check() && auth()->user()->role !== 'gestor') {
                    abort(403, 'Acesso negado.');
                }
            });
    }
}
