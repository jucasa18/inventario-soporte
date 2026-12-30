<?php

namespace App\Http\Controllers;

use App\Models\EquipmentAssignment;
use App\Services\EquipmentReturnService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentReturnController extends Controller
{
    /**
     * Mostrar formulario de devolución.
     */
    public function create(EquipmentAssignment $equipmentAssignment)
    {
        $equipmentAssignment->load([
            'equipment.category',
            'employee.department',
            'equipmentReturn',
        ]);

        if (
            $equipmentAssignment->status !== 'active'
            || $equipmentAssignment->equipmentReturn
            || $equipmentAssignment->equipment?->status !== 'assigned'
        ) {

            return redirect()
                ->route(
                    'equipment-assignments.show',
                    $equipmentAssignment
                )
                ->with(
                    'error',
                    'La asignación no permite registrar una devolución.'
                );
        }

        return view('equipment-assignments.return', [
            'assignment' => $equipmentAssignment,
        ]);
    }

    /**
     * Registrar devolución.
     */
    public function store(
        Request $request,
        EquipmentAssignment $equipmentAssignment,
        EquipmentReturnService $service
    ) {

        $validated = $request->validate([

            'returned_at' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'physical_condition' => [
                'required',
                Rule::in([
                    'new',
                    'good',
                    'regular',
                    'damaged',
                ]),
            ],

            'equipment_status' => [
                'required',
                Rule::in([
                    'available',
                    'maintenance',
                    'unavailable',
                ]),
            ],

            'returned_accessories' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'damage_description' => [
                'required_if:physical_condition,damaged',
                'nullable',
                'string',
                'max:5000',
            ],

            'observations' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ], [

            'returned_at.required' =>
                'Debes indicar la fecha de devolución.',

            'physical_condition.required' =>
                'Selecciona la condición física del equipo.',

            'equipment_status.required' =>
                'Selecciona el nuevo estado del equipo.',

            'damage_description.required_if' =>
                'Debes describir los daños del equipo.',

        ]);

        // Convertir accesorios a un arreglo.
        $accessories = preg_split(
            '/\R/u',
            $validated['returned_accessories'] ?? ''
        );

        $validated['returned_accessories'] = array_values(
            array_filter(
                array_map('trim', $accessories),
                fn ($value) => $value !== ''
            )
        );

        // Registrar mediante el servicio.
        $service->returnEquipment(
            $equipmentAssignment,
            $validated,
            $request->user()->id
        );

        return redirect()
            ->route(
                'equipment-assignments.show',
                $equipmentAssignment
            )
            ->with(
                'success',
                'Devolución registrada correctamente.'
            );
    }
}