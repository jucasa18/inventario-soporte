<?php

namespace App\Http\Controllers;

use App\Models\Consumable;
use App\Models\ConsumableMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ConsumableMovementController extends Controller
{
    public function index(Consumable $consumable)
    {
        $movements = $consumable->movements()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('consumables.movements.index', compact(
            'consumable',
            'movements'
        ));
    }

    public function create(Consumable $consumable)
        {
            return view('consumables.movements.create', compact('consumable'));
        }

   public function store(Request $request, Consumable $consumable)
    {
        $user = Auth::user();
        $role = $user->role?->slug;

        if (
            $role === 'tecnico-soporte' &&
            $request->input('type') !== 'salida'
        ) {
            abort(403, 'Los técnicos solamente pueden registrar salidas de consumibles.');
        }

        if (!in_array($role, ['administrador', 'supervisor', 'tecnico-soporte'])) {
            abort(403, 'No tienes permisos para registrar movimientos.');
        }

        $validated = $request->validate([
            'type' => [
                'required',
                Rule::in(['entrada', 'salida', 'ajuste']),
            ],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'reference' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $consumable) {
            $lockedConsumable = Consumable::whereKey($consumable->id)
                ->lockForUpdate()
                ->firstOrFail();

            $previousStock = (float) $lockedConsumable->stock;
            $quantity = (float) $validated['quantity'];

            switch ($validated['type']) {
                case 'entrada':
                    $newStock = $previousStock + $quantity;
                    break;

                case 'salida':
                    if ($quantity > $previousStock) {
                        throw ValidationException::withMessages([
                            'quantity' => 'La cantidad de salida supera las existencias disponibles.',
                        ]);
                    }

                    $newStock = $previousStock - $quantity;
                    break;

                case 'ajuste':
                    $newStock = $quantity;
                    break;

                default:
                    throw ValidationException::withMessages([
                        'type' => 'El tipo de movimiento no es válido.',
                    ]);
            }

            $lockedConsumable->update([
                'stock' => $newStock,
            ]);

            ConsumableMovement::create([
                'consumable_id' => $lockedConsumable->id,
                'user_id' => Auth::id(),
                'type' => $validated['type'],
                'quantity' => $quantity,
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
                'unit_cost' => $validated['unit_cost'] ?? null,
                'reference' => $validated['reference'] ?? null,
                'description' => $validated['description'] ?? null,
            ]);
        });

        return redirect()
            ->route('consumables.movements.index', $consumable)
            ->with('success', 'Movimiento de inventario registrado correctamente.');
    }
}