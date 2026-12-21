<?php

namespace App\Http\Controllers;

use App\Models\ConsumableCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConsumableCategoryController extends Controller
{
    /**
     * Mostrar las categorías.
     */
    public function index(Request $request)
    {
        $query = ConsumableCategory::withCount('consumables');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $categories = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('consumable-categories.index', compact('categories'));
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        return view('consumable-categories.create');
    }

    /**
     * Registrar una categoría.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:consumable_categories,name',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = true;

        ConsumableCategory::create($validated);

        return redirect()
            ->route('consumable-categories.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(ConsumableCategory $consumableCategory)
    {
        return view('consumable-categories.edit', compact('consumableCategory'));
    }

    /**
     * Actualizar una categoría.
     */
    public function update(Request $request, ConsumableCategory $consumableCategory)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('consumable_categories', 'name')
                    ->ignore($consumableCategory->id),
            ],
            'description' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $consumableCategory->update($validated);

        return redirect()
            ->route('consumable-categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    /**
     * Eliminar una categoría sin consumibles asociados.
     */
    public function destroy(ConsumableCategory $consumableCategory)
    {
        if ($consumableCategory->consumables()->exists()) {
            return redirect()
                ->route('consumable-categories.index')
                ->with('error', 'No se puede eliminar esta categoría porque tiene consumibles asociados.');
        }

        $consumableCategory->delete();

        return redirect()
            ->route('consumable-categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}