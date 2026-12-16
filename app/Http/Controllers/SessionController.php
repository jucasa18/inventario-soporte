<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionController extends Controller
{
    /**
     * Mostrar las sesiones activas.
     */
    public function index()
    {
        $activeSince = now()
            ->subMinutes(config('session.lifetime'))
            ->timestamp;

        $sessions = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->whereColumn('sessions.id', 'users.active_session_id')
            ->where('sessions.last_activity', '>=', $activeSince)
            ->select([
                'sessions.id',
                'sessions.ip_address',
                'sessions.user_agent',
                'sessions.last_activity',
                'users.name',
                'users.email',
                'roles.name as role_name',
            ])
            ->orderByDesc('sessions.last_activity')
            ->paginate(15);

        return view('sessions.index', compact('sessions'));
    }

    /**
     * Cerrar una sesión manualmente.
     */
    public function destroy(string $sessionId)
    {
        DB::transaction(function () use ($sessionId) {

            $session = DB::table('sessions')
                ->where('id', $sessionId)
                ->lockForUpdate()
                ->first();

            if (!$session) {
                return;
            }

            // Eliminar la sesión almacenada.
            DB::table('sessions')
                ->where('id', $sessionId)
                ->delete();

            // Liberar el identificador si corresponde a esta sesión.
            if ($session->user_id) {
                DB::table('users')
                    ->where('id', $session->user_id)
                    ->where('active_session_id', $sessionId)
                    ->update([
                        'active_session_id' => null,
                    ]);
            }
        });

        return redirect()
            ->route('sessions.index')
            ->with('success', 'La sesión seleccionada se cerró correctamente.');
    }
}