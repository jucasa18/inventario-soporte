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
        // Validar los campos recibidos.
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Buscar al usuario y comprobar que esté activo.
        $credentials['is_active'] = true;

        // Intentar autenticar al usuario.
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {

            throw ValidationException::withMessages([
                'email' => 'Las credenciales son incorrectas o la cuenta está inactiva.',
            ]);
        }

        // Regenerar la sesión por seguridad.
        $request->session()->regenerate();

        // Redirigir al panel principal.
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Cerrar la sesión del usuario.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidar la sesión actual.
        $request->session()->invalidate();

        // Regenerar el token CSRF.
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'La sesión se cerró correctamente.');
    }
}