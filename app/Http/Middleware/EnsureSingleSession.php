<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSingleSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            $activeSessionId = $user->active_session_id;
            $currentSessionId = $request->session()->getId();

            if (
                !$activeSessionId ||
                !hash_equals($activeSessionId, $currentSessionId)
            ) {
                Auth::logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors([
                        'email' => 'Tu sesión se cerró porque iniciaste sesión desde otro dispositivo.',
                    ]);
            }
        }

        return $next($request);
    }
}