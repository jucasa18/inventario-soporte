<?php

namespace App\Http\Controllers;

use App\Models\EquipmentAssignment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class EmployeeEquipmentController extends Controller
{
    /**
     * Mostrar los equipos del empleado autenticado.
     */
    public function index(Request $request)
    {
        $employee = $request->user()->employee;

        abort_unless(
            $employee && $employee->status === 'active',
            403
        );

        $assignments = EquipmentAssignment::where(
            'employee_id',
            $employee->id
        )
            ->with([
                'equipment.category',
                'equipmentReturn',
            ])
            ->orderByDesc('assigned_at')
            ->paginate(10);

        $activeAssignments = EquipmentAssignment::where(
            'employee_id',
            $employee->id
        )
            ->where('status', 'active')
            ->count();

        $returnedAssignments = EquipmentAssignment::where(
            'employee_id',
            $employee->id
        )
            ->where('status', 'returned')
            ->count();

        return view('empleado.equipment.index', compact(
            'assignments',
            'activeAssignments',
            'returnedAssignments'
        ));
    }

    /**
     * Consultar únicamente el resguardo del propio empleado.
     */
    public function pdf(
        Request $request,
        EquipmentAssignment $equipmentAssignment
    ) {

        $employee = $request->user()->employee;

        abort_unless(
            $employee && $employee->status === 'active',
            403
        );

        // Impedir el acceso a resguardos de otros empleados.
        abort_unless(
            (int) $equipmentAssignment->employee_id === (int) $employee->id,
            404
        );

        $equipmentAssignment->load([
            'equipment.category',
            'employee.department',
            'assignedBy',
        ]);

        return Pdf::loadView('equipment-assignments.pdf', [
            'assignment' => $equipmentAssignment,
        ])
            ->setPaper('letter', 'portrait')
            ->stream(
                'Resguardo-'
                . $equipmentAssignment->assignment_number
                . '.pdf'
            );
    }
}