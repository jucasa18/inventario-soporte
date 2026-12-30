<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Employee;
use App\Models\EquipmentAssignment;
use App\Services\EquipmentAssignmentService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EquipmentAssignmentController extends Controller
{
    /**
     * Mostrar historial de asignaciones.
     */
    public function index(Request $request)
    {
        $query = EquipmentAssignment::with([
            'equipment',
            'employee',
            'assignedBy',
        ]);

        // Búsqueda general.
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'assignment_number',
                    'like',
                    "%{$search}%"
                )

                ->orWhereHas('equipment', function ($equipment) use ($search) {

                    $equipment
                        ->where('inventory_number', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%")
                        ->orWhere('brand', 'like', "%{$search}%")
                        ->orWhere('model', 'like', "%{$search}%");

                })

                ->orWhereHas('employee', function ($employee) use ($search) {

                    $employee
                        ->where('employee_code', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");

                });
            });
        }

        // Filtro por estado.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assignments = $query
            ->orderByDesc('assigned_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // Indicadores.
        $totalAssignments = EquipmentAssignment::count();

        $activeAssignments = EquipmentAssignment::where(
            'status',
            'active'
        )->count();

        $returnedAssignments = EquipmentAssignment::where(
            'status',
            'returned'
        )->count();

        return view('equipment-assignments.index', compact(
            'assignments',
            'totalAssignments',
            'activeAssignments',
            'returnedAssignments'
        ));
    }

    /**
     * Mostrar formulario de asignación.
     */
    public function create(Request $request)
    {
        $equipment = Equipment::where('status', 'available')

            ->whereDoesntHave('assignments', function ($query) {
                $query->where('status', 'active');
            })

            ->orderBy('inventory_number')
            ->get();

        $employees = Employee::where('status', 'active')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $selectedEquipmentId = $request->input('equipment_id');

        return view('equipment-assignments.create', compact(
            'equipment',
            'employees',
            'selectedEquipmentId'
        ));
    }

    /**
     * Registrar asignación.
     */
    public function store(
        Request $request,
        EquipmentAssignmentService $service
    ) {
        $validated = $request->validate([

            'equipment_id' => [
                'required',
                'integer',
                'exists:equipment,id',
            ],

            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'assigned_at' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'condition_on_delivery' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'observations' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ]);

        $assignment = $service->assign(
            $validated,
            $request->user()->id
        );

        return redirect()
            ->route('equipment-assignments.show', $assignment)
            ->with(
                'success',
                'Equipo asignado correctamente.'
            );
    }

    /**
     * Consultar detalle de una asignación.
     */
    public function show(EquipmentAssignment $equipmentAssignment)
    {
        $equipmentAssignment->load([
            'equipment.category',
            'employee.department',
            'assignedBy',
            'equipmentReturn.receivedBy',
        ]);

        return view('equipment-assignments.show', [
            'assignment' => $equipmentAssignment,
        ]);
    }

        /**
     * Generar comprobante PDF de asignación.
     */
    public function pdf(EquipmentAssignment $equipmentAssignment)
    {
        $equipmentAssignment->load([
            'equipment.category',
            'employee.department',
            'assignedBy',
            'equipmentReturn.receivedBy',
        ]);

        $pdf = Pdf::loadView('equipment-assignments.pdf', [
            'assignment' => $equipmentAssignment,
        ])->setPaper('letter', 'portrait');

        return $pdf->stream(
            'Resguardo-'
            . $equipmentAssignment->assignment_number
            . '.pdf'
        );
    }

}