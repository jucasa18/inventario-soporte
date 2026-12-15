<?php

namespace App\Providers;

use App\Listeners\LogAuthenticationActivity;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Registra los servicios de la aplicación.
     */
    public function register(): void
    {
        \Illuminate\Pagination\Paginator::useBootstrapFive();
    }

    /**
     * Inicializa los servicios y registra los eventos.
     */
    public function boot(): void
    {
        // Registrar inicio de sesión exitoso.
        Event::listen(
            Login::class,
            [LogAuthenticationActivity::class, 'login']
        );

        // Registrar cierre de sesión.
        Event::listen(
            Logout::class,
            [LogAuthenticationActivity::class, 'logout']
        );

        // Registrar intentos fallidos de autenticación.
        Event::listen(
            Failed::class,
            [LogAuthenticationActivity::class, 'failed']
        );
    }
}