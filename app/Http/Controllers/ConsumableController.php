<?php

namespace App\Http\Controllers;

use App\Models\Consumable;
use App\Models\ConsumableCategory;
use App\Models\ConsumableMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ConsumableController extends Controller
{
    /**
     * Mostrar el inventario de consumibles.
     */
    public function index(Request $request)
    {
        $query = Consumable::with('category');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('supplier', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->stock_status === 'low') {
            $query->whereColumn('stock', '<=', 'minimum_stock');
        } elseif ($request->stock_status === 'available') {
            $query->whereColumn('stock', '>', 'minimum_stock');
        }

        $consumables = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $categories = ConsumableCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        $totalConsumables = Consumable::where('is_active', true)->count();

        $lowStockCount = Consumable::where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->count();

        return view('consumables.index', compact(
            'consumables',
            'categories',
            'totalConsumables',
            'lowStockCount'
        ));
    }

    /**
     * Mostrar formulario de registro.
     */
    public function create()
    {
        $categories = ConsumableCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('consumables.create', compact('categories'));
    }

    /**
     * Registrar un consumible y sus existencias iniciales.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:consumables,code',
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:consumable_categories,id',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:30',
            'stock' => 'required|numeric|min:0',
            'minimum_stock' => 'required|numeric|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:150',
            'location' => 'nullable|string|max:150',
        ]);

        $validated['is_active'] = true;

        DB::transaction(function () use ($validated) {
            $consumable = Consumable::create($validated);

            if ((float) $consumable->stock > 0) {
                ConsumableMovement::create([
                    'consumable_id' => $consumable->id,
                    'user_id' => Auth::id(),
                    'type' => 'entrada',
                    'quantity' => $consumable->stock,
                    'previous_stock' => 0,
                    'new_stock' => $consumable->stock,
                    'unit_cost' => $consumable->unit_cost,
                    'reference' => 'Existencia inicial',
                    'description' => 'Registro inicial de existencias del consumible.',
                ]);
            }
        });

        return redirect()
            ->route('consumables.index')
            ->with('success', 'Consumible registrado correctamente.');
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Consumable $consumable)
    {
        $categories = ConsumableCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('consumables.edit', compact(
            'consumable',
            'categories'
        ));
    }

    /**
     * Actualizar información del consumible.
     */
    public function update(Request $request, Consumable $consumable)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('consumables', 'code')->ignore($consumable->id),
            ],
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:consumable_categories,id',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:30',
            'minimum_stock' => 'required|numeric|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:150',
            'location' => 'nullable|string|max:150',
            'is_active' => 'required|boolean',
        ]);

        $consumable->update($validated);

        return redirect()
            ->route('consumables.index')
            ->with('success', 'Consumible actualizado correctamente.');
    }

    /**
     * Eliminar un consumible sin movimientos.
     */
    public function destroy(Consumable $consumable)
    {
        if ($consumable->movements()->exists()) {
            return redirect()
                ->route('consumables.index')
                ->with('error', 'No se puede eliminar este consumible porque tiene movimientos registrados. Puedes desactivarlo.');
        }

        $consumable->delete();

        return redirect()
            ->route('consumables.index')
            ->with('success', 'Consumible eliminado correctamente.');
    }
}