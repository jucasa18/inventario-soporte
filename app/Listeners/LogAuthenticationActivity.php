<?php
namespace App\Listeners;

use App\Services\AuditService;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\Failed;

class LogAuthenticationActivity
{
    /**
     * Registrar inicio de sesión exitoso.
     */
    public function login(Login $event): void
    {
        AuditService::log(
            event: 'login',
            module: 'authentication',
            description: 'Inicio de sesión exitoso del usuario: ' . $event->user->email
        );
    }

    /**
     * Registrar cierre de sesión.
     */
    public function logout(Logout $event): void
    {
        AuditService::log(
            event: 'logout',
            module: 'authentication',
            description: 'Cierre de sesión del usuario: ' . $event->user->email
        );
    }

    /**
     * Registrar intento fallido de acceso.
     */
    public function failed(Failed $event): void
    {
        $identifier = $event->credentials['email']
            ?? $event->credentials['username']
            ?? 'No identificado';

        AuditService::log(
            event: 'login_failed',
            module: 'authentication',
            description: 'Intento fallido de inicio de sesión.',
            identifier: $identifier
        );
    }
}