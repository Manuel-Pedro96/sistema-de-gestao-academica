<?php

namespace App\Listeners;

use Filament\Events\Auth\Login;
use Filament\Facades\Filament;

class RedirectAfterFilamentLogin
{
    /**
     * Manipula o evento de login do Filament.
     */
    public function handle(Login $event): void
    {
        $user = $event->getUser();

        if (! $user) {
            return;
        }

        // Verifica o painel correto de acordo com o role do usuário
        $redirectUrl = match ($user->role) {
            'admin' => Filament::getPanel('admin')?->getUrl() ?? '/admin',
            'gestor' => Filament::getPanel('gestor')?->getUrl() ?? '/gestor',
            'funcionario' => Filament::getPanel('funcionario')?->getUrl() ?? '/funcionario',
            default => '/',
        };

        // Redireciona o utilizador imediatamente
        redirect()->to($redirectUrl)->send();

        // Importante: termina a execução após o redirecionamento
        exit;
    }
}
