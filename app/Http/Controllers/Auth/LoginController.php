<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Mostrar el formulario de inicio de sesión.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Procesar el inicio de sesión.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['is_active'] = true;

        if (! Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'email' => 'Las credenciales son incorrectas o la cuenta está inactiva.',
            ]);
        }

        // Regenerar la sesión por seguridad.
        $request->session()->regenerate();

        // Registrar el identificador de la sesión activa.
        $user = Auth::user();

        $user->forceFill([
            'active_session_id' => $request->session()->getId(),
        ])->save();

        // Obtener el rol del usuario autenticado.
        $role = $user->role?->slug;

        // Definir el panel correspondiente a cada rol.
        $routes = [
            'administrador' => 'dashboard',
            'supervisor' => 'supervisor.dashboard',
            'tecnico-soporte' => 'tecnico.dashboard',
            'empleado' => 'empleado.dashboard',
        ];

        // Comprobar que el usuario tenga un rol válido.
        if (! isset($routes[$role])) {
            $user->forceFill([
                'active_session_id' => null,
            ])->save();

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Tu cuenta no tiene un rol válido.',
                ]);
        }

        return redirect()->route($routes[$role]);
    }

    /**
     * Cerrar la sesión del usuario.
     */
    public function logout(Request $request)
    {
        $user = Auth::user();

        // Liberar el identificador de la sesión activa.
        if ($user) {
            $user->forceFill([
                'active_session_id' => null,
            ])->save();
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'La sesión se cerró correctamente.');
    }
}