<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountEmailLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Throwable;

class PasswordResetController extends Controller
{
    /**
     * Mostrar el formulario para establecer una contraseña.
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.passwords.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Guardar la nueva contraseña.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect('/login')
                ->with(
                    'success',
                    'Tu contraseña fue establecida correctamente. Ya puedes iniciar sesión.'
                );
        }

        return back()
            ->withErrors(['email' => __($status)])
            ->withInput($request->only('email'));
    }

    /**
     * Mostrar formulario para solicitar recuperación.
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    /**
     * Solicitar un enlace de restablecimiento de contraseña.
     */
    public function sendResetLink(
        Request $request,
        AccountEmailLogger $emailLogger
    ) {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            if ($status === Password::RESET_LINK_SENT) {

                if ($user) {
                    $emailLogger->record(
                        user: $user,
                        subject: 'Restablecimiento de contraseña - RECAM LÁSER',
                        category: 'password_reset',
                        status: 'sent'
                    );
                }

                return back()->with(
                    'success',
                    'Se ha enviado un enlace para restablecer tu contraseña.'
                );
            }

            if ($user) {
                $emailLogger->record(
                    user: $user,
                    subject: 'Restablecimiento de contraseña - RECAM LÁSER',
                    category: 'password_reset',
                    status: 'failed',
                    errorMessage: $status
                );
            }

            return back()
                ->withErrors(['email' => __($status)])
                ->withInput($request->only('email'));

        } catch (Throwable $exception) {

            report($exception);

            if ($user) {
                $emailLogger->record(
                    user: $user,
                    subject: 'Restablecimiento de contraseña - RECAM LÁSER',
                    category: 'password_reset',
                    status: 'failed',
                    errorMessage: $exception->getMessage()
                );
            }

            return back()
                ->withErrors([
                    'email' => 'No fue posible enviar el correo. Inténtalo nuevamente más tarde.',
                ])
                ->withInput($request->only('email'));
        }
    }
}