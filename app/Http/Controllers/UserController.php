<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Mostrar todos los usuarios registrados.
     */
    public function index()
    {
        $users = User::with(['role', 'employee'])
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    /**
     * Mostrar formulario para editar un usuario.
     */
    public function edit(User $user)
    {
        $roles = Role::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Actualizar el rol y estado de un usuario.
     */
    public function update(
        Request $request,
        User $user,
        AuditService $audit
    ) {
        $validated = $request->validate([
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')
                    ->where('is_active', true),
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        // Evitar que el administrador se quite su propio acceso.
        if (
            $user->id === auth()->id() &&
            (
                (int) $validated['role_id'] !== (int) $user->role_id ||
                ! $request->boolean('is_active')
            )
        ) {
            return back()->withErrors([
                'role_id' => 'No puedes cambiar tu propio rol ni desactivar tu cuenta.',
            ])->withInput();
        }

        $oldValues = $user->only([
            'role_id',
            'is_active',
        ]);

        $user->update([
            'role_id' => $validated['role_id'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $audit->log(
            event: 'updated',
            module: 'users',
            description: 'Usuario actualizado: '.$user->email,
            subject: $user,
            oldValues: $oldValues,
            newValues: $user->only([
                'role_id',
                'is_active',
            ])
        );

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }
}