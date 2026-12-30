<?php
namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EquipmentController extends Controller
{
    /**
     * Mostrar el inventario de equipos.
     */
    public function index(Request $request)
    {
        $query = Equipment::with('category');

        // Búsqueda general.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('inventory_number', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%")
                    ->orWhere('equipment_type', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%");
            });
        }

        // Filtro por categoría.
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filtro por estado.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Listado paginado.
        $equipment = $query
            ->orderBy('inventory_number')
            ->paginate(10)
            ->withQueryString();

        $categories = EquipmentCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Indicadores generales.
        $totalEquipment = Equipment::count();

        $availableEquipment = Equipment::where('status', 'available')
            ->count();

        $assignedEquipment = Equipment::where('status', 'assigned')
            ->count();

        $maintenanceEquipment = Equipment::where('status', 'maintenance')
            ->count();

        return view('equipment.index', compact(
            'equipment',
            'categories',
            'totalEquipment',
            'availableEquipment',
            'assignedEquipment',
            'maintenanceEquipment'
        ));
    }

    /**
     * Mostrar formulario de registro.
     */
    public function create()
    {
        $categories = EquipmentCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('equipment.create', compact('categories'));
    }

    /**
     * Registrar un equipo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'inventory_number' => [
                'required',
                'string',
                'max:50',
                'unique:equipment,inventory_number',
            ],

            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                'unique:equipment,serial_number',
            ],

            'category_id' => [
                'required',
                'exists:equipment_categories,id',
            ],

            'equipment_type' => [
                'required',
                'string',
                'max:50',
            ],

            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:150'],
            'processor' => ['nullable', 'string', 'max:150'],
            'ram' => ['nullable', 'string', 'max:50'],
            'storage' => ['nullable', 'string', 'max:100'],
            'operating_system' => ['nullable', 'string', 'max:100'],

            'physical_condition' => [
                'required',
                Rule::in(['new', 'good', 'regular', 'damaged']),
            ],

            'status' => [
                'required',
                Rule::in([
                    'available',
                    'maintenance',
                    'unavailable',
                    'retired',
                ]),
            ],

            'location' => ['nullable', 'string', 'max:150'],
            'purchase_date' => ['nullable', 'date'],
            'warranty_expiration' => ['nullable', 'date'],
            'supplier' => ['nullable', 'string', 'max:150'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'observations' => ['nullable', 'string'],
        ]);

        // Verificar que la categoría esté activa.
        $category = EquipmentCategory::findOrFail(
            $validated['category_id']
        );

        if (!$category->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'category_id' => 'La categoría seleccionada está inactiva.',
                ]);
        }

        // Registrar equipo.
        Equipment::create($validated);

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Equipo registrado correctamente.');
    }

    /**
     * Mostrar información de un equipo.
     */
    public function show(Equipment $equipment)
    {
        $equipment->load([
            'category',
            'assignments.employee',
            'assignments.assignedBy',
            'assignments.equipmentReturn.receivedBy',
        ]);

        return view('equipment.show', compact('equipment'));
    }

    /**
     * Mostrar formulario de edición.
     */
   public function edit(Equipment $equipment)
    {
        $categories = EquipmentCategory::where('is_active', true)
            ->orWhere('id', $equipment->category_id)
            ->orderBy('name')
            ->get();

        $hasActiveAssignment = $equipment->assignments()
            ->where('status', 'active')
            ->exists();

        return view('equipment.edit', compact(
            'equipment',
            'categories',
            'hasActiveAssignment'
        ));
    }

    /**
     * Actualizar información de un equipo.
     */
    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'inventory_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('equipment', 'inventory_number')
                    ->ignore($equipment->id),
            ],

            'serial_number' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('equipment', 'serial_number')
                    ->ignore($equipment->id),
            ],

            'category_id' => [
                'required',
                'exists:equipment_categories,id',
            ],

            'equipment_type' => ['required', 'string', 'max:50'],
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:150'],
            'processor' => ['nullable', 'string', 'max:150'],
            'ram' => ['nullable', 'string', 'max:50'],
            'storage' => ['nullable', 'string', 'max:100'],
            'operating_system' => ['nullable', 'string', 'max:100'],

            'physical_condition' => [
                'required',
                Rule::in(['new', 'good', 'regular', 'damaged']),
            ],

            'status' => [
                'required',
                Rule::in([
                    'available',
                    'assigned',
                    'maintenance',
                    'unavailable',
                    'retired',
                ]),
            ],

            'location' => ['nullable', 'string', 'max:150'],
            'purchase_date' => ['nullable', 'date'],
            'warranty_expiration' => ['nullable', 'date'],
            'supplier' => ['nullable', 'string', 'max:150'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'observations' => ['nullable', 'string'],
        ]);

        $category = EquipmentCategory::findOrFail(
            $validated['category_id']
        );

        if (!$category->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'category_id' => 'La categoría seleccionada está inactiva.',
                ]);
        }

            DB::transaction(function () use ($equipment, $validated) {

            $lockedEquipment = Equipment::whereKey($equipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            $hasActiveAssignment = $lockedEquipment->assignments()
                ->where('status', 'active')
                ->exists();

            // Impedir cambios de estado con una asignación activa.
            if (
                $hasActiveAssignment
                && $validated['status'] !== 'assigned'
            ) {

                throw ValidationException::withMessages([
                    'status' => 'El equipo tiene una asignación activa. '
                        . 'Primero debes registrar su devolución.',
                ]);
            }

            $hasActiveMaintenance = $lockedEquipment->maintenanceRecords()
                ->where('status', 'in_progress')
                ->exists();


         



            // Impedir asignaciones sin empleado relacionado.
            if (
                !$hasActiveAssignment
                && $validated['status'] === 'assigned'
            ) {

                throw ValidationException::withMessages([
                    'status' => 'Debes utilizar el módulo de asignaciones '
                        . 'para asignar este equipo a un empleado.',
                ]);
            }


               // Impedir cambios de disponibilidad durante el mantenimiento.
            if (
                $hasActiveMaintenance
                && !$hasActiveAssignment
                && $validated['status'] !== 'maintenance'
            ) {

                throw ValidationException::withMessages([
                    'status' =>
                        'Debes finalizar el mantenimiento antes de modificar el estado.',
                ]);
            }


            $lockedEquipment->update($validated);

        });

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    /**
     * Eliminar un equipo.
     */
    public function destroy(Equipment $equipment)
    {
        if (
            $equipment->assignments()->exists() ||
            $equipment->tickets()->exists() ||
            $equipment->maintenanceRecords()->exists()
        ) {
            return redirect()
                ->route('equipment.index')
                ->with(
                    'error',
                    'No se puede eliminar el equipo porque tiene historial relacionado.'
                );
        }

        $equipment->delete();

        return redirect()
            ->route('equipment.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}