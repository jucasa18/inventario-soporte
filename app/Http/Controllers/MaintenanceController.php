<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\MaintenanceRecord;
use App\Models\User;
use App\Services\MaintenanceService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MaintenanceController extends Controller
{
    /**
     * Mostrar mantenimientos.
     */
    public function index(Request $request)
    {
        $query = MaintenanceRecord::query();

        // El técnico solo consulta sus mantenimientos.
        if (!$this->isManager($request)) {

            $query->where(
                'technician_id',
                $request->user()->id
            );
        }

        // Indicadores.
        $totalMaintenance = (clone $query)->count();

        $scheduledMaintenance = (clone $query)
            ->where('status', 'scheduled')
            ->count();

        $inProgressMaintenance = (clone $query)
            ->where('status', 'in_progress')
            ->count();

        $completedMaintenance = (clone $query)
            ->where('status', 'completed')
            ->count();

        $overdueMaintenance = (clone $query)
            ->where('status', 'scheduled')
            ->whereDate('scheduled_date', '<', today())
            ->count();

        $query->with([
            'equipment.category',
            'technician',
        ]);

        // Buscador.
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('description', 'like', "%{$search}%")

                    ->orWhereHas('equipment', function ($equipment) use ($search) {

                        $equipment
                            ->where('inventory_number', 'like', "%{$search}%")
                            ->orWhere('serial_number', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%")
                            ->orWhere('model', 'like', "%{$search}%");

                    })

                    ->orWhereHas('technician', function ($technician) use ($search) {

                        $technician->where(
                            'name',
                            'like',
                            "%{$search}%"
                        );

                    });
            });
        }

        // Filtros.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('maintenance_type')) {
            $query->where(
                'maintenance_type',
                $request->maintenance_type
            );
        }

        if ($request->boolean('overdue')) {

            $query->where('status', 'scheduled')
                ->whereDate('scheduled_date', '<', today());
        }

        $maintenanceRecords = $query
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('maintenance.index', compact(

            'maintenanceRecords',

            'totalMaintenance',
            'scheduledMaintenance',
            'inProgressMaintenance',
            'completedMaintenance',
            'overdueMaintenance'

        ));
    }

    /**
     * Mostrar formulario de programación.
     */
    public function create(Request $request)
    {
        abort_unless($this->isManager($request), 403);

        $equipment = Equipment::where('status', '!=', 'retired')

            ->whereDoesntHave('maintenanceRecords', function ($query) {

                $query->whereIn('status', [
                    'scheduled',
                    'in_progress',
                ]);

            })

            ->orderBy('inventory_number')
            ->get();

        $technicians = User::where('is_active', true)

            ->whereHas('role', function ($query) {

                $query->where('slug', 'tecnico-soporte')
                    ->where('is_active', true);

            })

            ->orderBy('name')
            ->get();

        $selectedEquipmentId = $request->input('equipment_id');

        return view('maintenance.create', compact(

            'equipment',
            'technicians',
            'selectedEquipmentId'

        ));
    }

    /**
     * Programar mantenimiento.
     */
    public function store(
        Request $request,
        MaintenanceService $service
    ) {

        abort_unless($this->isManager($request), 403);

        $validated = $request->validate([

            'equipment_id' => [
                'required',
                'integer',
                'exists:equipment,id',
            ],

            'technician_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],

            'maintenance_type' => [
                'required',
                Rule::in(['preventive', 'corrective']),
            ],

            'scheduled_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
            ],

            'description' => [
                'required',
                'string',
                'max:5000',
            ],

        ]);

        $record = $service->schedule($validated);

        return redirect()
            ->route('maintenance.show', $record)
            ->with(
                'success',
                'Mantenimiento programado correctamente.'
            );
    }

    /**
     * Consultar mantenimiento.
     */
    public function show(
        Request $request,
        MaintenanceRecord $maintenance
    ) {

        $this->authorizeRecord($request, $maintenance);

        $maintenance->load([
            'equipment.category',
            'technician',
        ]);

        return view('maintenance.show', compact('maintenance'));
    }

    /**
     * Iniciar mantenimiento.
     */
    public function start(
        Request $request,
        MaintenanceRecord $maintenance,
        MaintenanceService $service
    ) {

        $this->authorizeRecord($request, $maintenance);

        $service->start($maintenance);

        return redirect()
            ->route('maintenance.show', $maintenance)
            ->with(
                'success',
                'Mantenimiento iniciado correctamente.'
            );
    }

    /**
     * Mostrar formulario de finalización.
     */
    public function completeForm(
        Request $request,
        MaintenanceRecord $maintenance
    ) {

        $this->authorizeRecord($request, $maintenance);

        if ($maintenance->status !== 'in_progress') {

            return redirect()
                ->route('maintenance.show', $maintenance)
                ->with(
                    'error',
                    'El mantenimiento no se encuentra en proceso.'
                );
        }

        $maintenance->load([
            'equipment',
            'technician',
        ]);

        $hasActiveAssignment = $maintenance->equipment
            ->assignments()
            ->where('status', 'active')
            ->exists();

        return view('maintenance.complete', compact(

            'maintenance',
            'hasActiveAssignment'

        ));
    }

    /**
     * Finalizar mantenimiento.
     */
    public function complete(
        Request $request,
        MaintenanceRecord $maintenance,
        MaintenanceService $service
    ) {

        $this->authorizeRecord($request, $maintenance);

        $validated = $request->validate([

            'work_performed' => [
                'required',
                'string',
                'max:10000',
            ],

            'parts_used' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'cost' => [
                'nullable',
                'numeric',
                'min:0',
                'max:9999999999.99',
                'decimal:0,2',
            ],

            'next_maintenance_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after:today',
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
                'nullable',
                Rule::in([
                    'available',
                    'unavailable',
                ]),
            ],

            'observations' => [
                'nullable',
                'string',
                'max:5000',
            ],

        ]);

        // Convertir refacciones en arreglo JSON.
        $parts = preg_split(
            '/\R/u',
            $validated['parts_used'] ?? ''
        );

        $validated['parts_used'] = array_values(

            array_filter(
                array_map('trim', $parts ?: []),
                fn ($value) => $value !== ''
            )

        );

        $service->complete($maintenance, $validated);

        return redirect()
            ->route('maintenance.show', $maintenance)
            ->with(
                'success',
                'Mantenimiento finalizado correctamente.'
            );
    }

    /**
     * Cancelar mantenimiento programado.
     */
    public function cancel(
        Request $request,
        MaintenanceRecord $maintenance,
        MaintenanceService $service
    ) {

        abort_unless($this->isManager($request), 403);

        $service->cancel($maintenance);

        return redirect()
            ->route('maintenance.show', $maintenance)
            ->with(
                'success',
                'Mantenimiento cancelado correctamente.'
            );
    }

    /**
     * Verificar permisos administrativos.
     */
    private function isManager(Request $request): bool
    {
        return in_array(

            $request->user()->role?->slug,

            ['administrador', 'supervisor'],

            true

        );
    }

    /**
     * Verificar acceso a un mantenimiento.
     */
    private function authorizeRecord(
        Request $request,
        MaintenanceRecord $maintenance
    ): void {

        if ($this->isManager($request)) {
            return;
        }

        abort_unless(

            $request->user()->role?->slug === 'tecnico-soporte'
            && (int) $maintenance->technician_id
                === (int) $request->user()->id,

            404

        );
    }
}