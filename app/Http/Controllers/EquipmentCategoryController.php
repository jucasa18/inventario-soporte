<?php

namespace App\Http\Controllers;

use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentCategoryController extends Controller
{
    /**
     * Mostrar las categorías de equipos.
     */
  public function index(Request $request)
    {
        $query = EquipmentCategory::withCount('equipment');

        // Buscar por nombre o descripción.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filtrar por estado.
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $categories = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('equipment-categories.index', compact('categories'));
    }

    /**
     * Mostrar el formulario para registrar una categoría.
     */
    public function create()
    {
        return view('equipment-categories.create');
    }

    /**
     * Guardar una nueva categoría.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:equipment_categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['is_active'] = true;

        EquipmentCategory::create($validated);

        return redirect()
            ->route('equipment-categories.index')
            ->with('success', 'Categoría de equipos registrada correctamente.');
    }

    /**
     * Mostrar el formulario para editar una categoría.
     */
    public function edit(EquipmentCategory $equipmentCategory)
    {
        return view('equipment-categories.edit', compact('equipmentCategory'));
    }

    /**
     * Actualizar una categoría.
     */
    public function update(Request $request, EquipmentCategory $equipmentCategory)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('equipment_categories', 'name')->ignore($equipmentCategory->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $equipmentCategory->update($validated);

        return redirect()
            ->route('equipment-categories.index')
            ->with('success', 'Categoría de equipos actualizada correctamente.');
    }

    /**
     * Activar o desactivar una categoría.
     */
    public function toggleStatus(EquipmentCategory $equipmentCategory)
    {
        $equipmentCategory->update([
            'is_active' => !$equipmentCategory->is_active,
        ]);

        $message = $equipmentCategory->is_active
            ? 'Categoría activada correctamente.'
            : 'Categoría desactivada correctamente.';

        return redirect()
            ->route('equipment-categories.index')
            ->with('success', $message);
    }
}