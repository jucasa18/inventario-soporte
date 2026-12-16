<?php

namespace App\Http\Controllers;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketHistory;
use App\Models\User;
use App\Models\Employee;
use App\Models\Equipment;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Mail\TicketAssignedToTechnician;
use App\Mail\TicketAssignedToEmployee;
use App\Mail\TicketCreatedConfirmation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\TicketEmailLog;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TicketComment;
use Illuminate\Support\Facades\Storage;
use App\Mail\TicketSolutionRejected;
use App\Mail\TicketSolutionReady;
use App\Mail\TicketSolutionConfirmed;

class TicketController extends Controller
{
   /**
 * Mostrar listado de tickets según el rol del usuario.
 */
       public function index(Request $request)
        {
            $user = auth()->user();

            $query = Ticket::with([
                'creator',
                'employee',
                'category',
                'assignedUser',
                'equipment',
            ]);

            // El empleado solamente consulta sus propios tickets.
            if ($user->role?->slug === 'empleado') {
                $query->where('employee_id', $user->employee_id ?? 0);
            }

            // El técnico solamente consulta los tickets asignados a él.
            if ($user->role?->slug === 'tecnico-soporte') {
                $query->where('assigned_to', $user->id);
            }

            // Buscar por folio, asunto o descripción.
            if ($request->filled('search')) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('ticket_number', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                       ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                    $employeeQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                });
                });
            }

            // Filtrar por estado.
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filtrar por prioridad.
            if ($request->filled('priority')) {
                $query->where('priority', $request->priority);
            }

            $tickets = $query
                ->latest()
                ->paginate(15)
                ->withQueryString();

            return view('tickets.index', compact('tickets'));
        }

    /**
     * Mostrar formulario para crear un ticket.
     */
    public function create()
    {
        $categories = TicketCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        $employees = Employee::where('status', 'active')
            ->orderBy('first_name')
            ->get();

        $technicians = User::where('is_active', true)
            ->whereHas('role', function ($query) {
                $query->where('slug', 'tecnico-soporte')
                    ->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        $equipment = Equipment::orderBy('inventory_number')
            ->get();

        return view('tickets.create', compact(
            'categories',
            'employees',
            'technicians',
            'equipment'
        ));
    }

    /**
     * Guardar un nuevo ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => [
                'nullable',
                'exists:employees,id',
            ],
            'equipment_id' => [
                'nullable',
                'exists:equipment,id',
            ],
            'category_id' => [
                'required',
                Rule::exists('ticket_categories', 'id')
                    ->where('is_active', true),
            ],
            'assigned_to' => [
                'nullable',
                Rule::exists('users', 'id')
                    ->where('is_active', true),
            ],
            'priority' => [
                'required',
                Rule::in(array_keys(config('tickets.priorities'))),
            ],
            'title' => [
                'required',
                'string',
                'max:200',
            ],
            'description' => [
                'required',
                'string',
            ],
        ]);

        $role = auth()->user()->role?->slug;

        // Los empleados solo pueden registrar tickets a su nombre.
        if ($role === 'empleado') {
            if (! auth()->user()->employee_id) {
                return back()->withErrors([
                    'employee_id' => 'Tu cuenta no tiene un empleado relacionado.',
                ])->withInput();
            }

            $validated['employee_id'] = auth()->user()->employee_id;
            $validated['assigned_to'] = null;
        }

        // Verificar que el usuario asignado sea un técnico activo.
        if (! empty($validated['assigned_to'])) {
            $technicianExists = User::where('id', $validated['assigned_to'])
                ->where('is_active', true)
                ->whereHas('role', function ($query) {
                    $query->where('slug', 'tecnico-soporte')
                        ->where('is_active', true);
                })
                ->exists();

            if (! $technicianExists) {
                return back()->withErrors([
                    'assigned_to' => 'El usuario seleccionado no es un técnico activo.',
                ])->withInput();
            }
        }

        $category = TicketCategory::findOrFail($validated['category_id']);

        $ticket = DB::transaction(function () use (
            $validated,
            $category
        ) {
            $assigned = ! empty($validated['assigned_to']);

            $ticket = Ticket::create([
                'ticket_number' => 'TKT-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'created_by' => auth()->id(),
                'employee_id' => $validated['employee_id'] ?? null,
                'equipment_id' => $validated['equipment_id'] ?? null,
                'category_id' => $validated['category_id'],
                'assigned_to' => $validated['assigned_to'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'priority' => $validated['priority'],
                'status' => $assigned ? 'assigned' : 'open',
                'due_at' => now()->addHours(
                    $category->response_time_hours
                ),
            ]);

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'user_id' => auth()->id(),
                'event' => 'created',
                'old_values' => null,
                'new_values' => $ticket->only([
                    'ticket_number',
                    'category_id',
                    'priority',
                    'status',
                    'assigned_to',
                ]),
                'description' => 'Ticket registrado correctamente.',
            ]);

            AuditService::log(
                event: 'created',
                module: 'tickets',
                description: 'Ticket creado: '.$ticket->ticket_number,
                subject: $ticket,
                newValues: $ticket->only([
                    'ticket_number',
                    'employee_id',
                    'equipment_id',
                    'category_id',
                    'assigned_to',
                    'priority',
                    'status',
                    'due_at',
                ])
            );

            return $ticket;
        });

        // NUEVO: cargar información necesaria para el correo.
        $ticket->load([
            'employee.department',
            'category',
            'equipment',
        ]);

        // NUEVO: enviar confirmación al empleado y registrar el resultado.
        $employee = $ticket->employee;

        if ($employee && $employee->email) {

            $emailLog = TicketEmailLog::create([
                'ticket_id' => $ticket->id,
                'recipient_name' => $employee->first_name.' '.$employee->last_name,
                'recipient_email' => $employee->email,
                'recipient_type' => 'empleado',
                'subject' => 'Confirmación de registro de ticket: '.$ticket->ticket_number,
                'status' => 'pending',
                'email_category' => 'ticket',
            ]);

            try {
                Mail::to($employee->email)
                    ->send(new TicketCreatedConfirmation($ticket));

                $emailLog->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);

            } catch (\Throwable $e) {
                $emailLog->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);

                Log::error('Error al enviar la confirmación de registro del ticket.', [
                    'ticket_id' => $ticket->id,
                    'email' => $employee->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('tickets.pdf', $ticket)
            ->with('success', 'Ticket registrado correctamente.');
    }

/**
 * Mostrar el detalle de un ticket.
 */
public function show(Ticket $ticket)
{
    $user = auth()->user();

    // El empleado solamente puede consultar sus propios tickets.
    if ($user->role?->slug === 'empleado' &&
        $ticket->employee_id !== $user->employee_id) {

        abort(403, 'No tienes permiso para consultar este ticket.');
    }

    // El técnico solamente puede consultar tickets asignados a él.
    if ($user->role?->slug === 'tecnico-soporte' &&
        $ticket->assigned_to !== $user->id) {

        abort(403, 'No tienes permiso para consultar este ticket.');
    }

    $ticket->load([
        'creator',
        'employee',
        'category',
        'equipment',
        'assignedUser',
        'comments.user',
        'histories.user',
    ]);

    return view('tickets.show', compact('ticket'));
}

/**
 * Asignar un ticket a un técnico y enviar notificaciones.
 */
public function assign(Request $request, Ticket $ticket)
{
    // Solo administradores y supervisores pueden asignar tickets.
    $role = auth()->user()->role?->slug;

    abort_unless(
        in_array($role, ['administrador', 'supervisor']),
        403,
        'No tienes permiso para asignar tickets.'
    );

    // Validar el técnico seleccionado.
    $validated = $request->validate([
        'assigned_to' => [
            'required',
            Rule::exists('users', 'id')->where('is_active', true),
        ],
    ]);

    // Verificar que sea un técnico activo.
    $technician = User::where('id', $validated['assigned_to'])
        ->where('is_active', true)
        ->whereHas('role', function ($query) {
            $query->where('slug', 'tecnico-soporte')
                ->where('is_active', true);
        })
        ->first();

    if (! $technician) {
        return back()->withErrors([
            'assigned_to' => 'El usuario seleccionado no es un técnico activo.',
        ]);
    }

    // Guardar los valores anteriores.
    $oldValues = [
        'assigned_to' => $ticket->assigned_to,
        'status' => $ticket->status,
    ];

    // Actualizar ticket, historial y auditoría.
    DB::transaction(function () use ($ticket, $technician, $oldValues) {

        $ticket->update([
            'assigned_to' => $technician->id,
            'status' => 'assigned',
        ]);

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'event' => 'assigned',
            'old_values' => $oldValues,
            'new_values' => [
                'assigned_to' => $technician->id,
                'status' => 'assigned',
            ],
            'description' => 'Ticket asignado al técnico '.$technician->name.'.',
        ]);

        AuditService::log(
            event: 'assigned',
            module: 'tickets',
            description: 'Ticket '.$ticket->ticket_number.' asignado a '.$technician->name,
            subject: $ticket,
            oldValues: $oldValues,
            newValues: [
                'assigned_to' => $technician->id,
                'status' => 'assigned',
            ]
        );
    });

    // Cargar información necesaria para los correos.
    $ticket->load(['employee', 'category', 'assignedUser']);

   // Registrar y enviar el correo al técnico.
        if ($technician->email) {
            $emailLog = TicketEmailLog::create([
                'ticket_id' => $ticket->id,
                'recipient_name' => $technician->name,
                'recipient_email' => $technician->email,
                'recipient_type' => 'tecnico',
                'subject' => 'Nuevo ticket asignado: '.$ticket->ticket_number,
                'status' => 'pending',
            ]);

            try {
                Mail::to($technician->email)
                    ->send(new TicketAssignedToTechnician($ticket));

                $emailLog->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);

            } catch (\Throwable $e) {
                $emailLog->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);

                Log::error('Error al notificar al técnico.', [
                    'ticket_id' => $ticket->id,
                    'email' => $technician->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    // Registrar y enviar el correo al empleado solicitante.
        $employee = $ticket->employee;

        if ($employee && $employee->email) {
            $emailLog = TicketEmailLog::create([
                'ticket_id' => $ticket->id,
                'recipient_name' => $employee->first_name.' '.$employee->last_name,
                'recipient_email' => $employee->email,
                'recipient_type' => 'empleado',
                'subject' => 'Tu ticket ha sido asignado: '.$ticket->ticket_number,
                'status' => 'pending',
            ]);

            try {
                Mail::to($employee->email)
                    ->send(new TicketAssignedToEmployee($ticket));

                $emailLog->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);

            } catch (\Throwable $e) {
                $emailLog->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);

                Log::error('Error al notificar al empleado.', [
                    'ticket_id' => $ticket->id,
                    'email' => $employee->email,
                    'error' => $e->getMessage(),
                ]);
                }
            }

            // Regresar al detalle del ticket.
            return redirect()
                ->route('tickets.show', $ticket)
                ->with('success', 'Ticket asignado correctamente. Las notificaciones fueron procesadas.');
        }

        /**
         * Actualizar el estatus de un ticket y enviar la solución
         * al empleado para su validación.
         */
        public function updateStatus(Request $request, Ticket $ticket)
        {
            $user = auth()->user();

            // Solo el técnico asignado puede cambiar el estatus.
            abort_unless(
                $user->role?->slug === 'tecnico-soporte'
                && $ticket->assigned_to === $user->id,
                403,
                'No tienes permiso para modificar este ticket.'
            );

            $validated = $request->validate([
                'status' => [
                    'required',
                    Rule::in(['in_progress', 'pending', 'pending_confirmation']),
                ],
                'resolution' => [
                    'required_if:status,pending_confirmation',
                    'nullable',
                    'string',
                    'max:5000',
                ],
                'evidence' => [
                    'nullable',
                    'array',
                    'max:5',
                ],
                'evidence.*' => [
                    'file',
                    'mimes:jpg,jpeg,png,webp,pdf,doc,docx,xls,xlsx,txt',
                    'max:10240',
                ],
            ]);

            $newStatus = $validated['status'];
            $evidenceFiles = $request->file('evidence', []);

            $updated = DB::transaction(function () use (
                $ticket,
                $newStatus,
                $validated,
                $evidenceFiles
            ) {
                $ticket = Ticket::whereKey($ticket->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldStatus = $ticket->status;

                $allowedTransitions = [
                    'assigned' => ['in_progress'],
                    'in_progress' => ['pending', 'pending_confirmation'],
                    'pending' => ['in_progress'],
                ];

                if (!in_array(
                    $newStatus,
                    $allowedTransitions[$oldStatus] ?? [],
                    true
                )) {
                    return false;
                }

                $oldValues = ['status' => $oldStatus];

                $changes = ['status' => $newStatus];

                if ($newStatus === 'in_progress' && !$ticket->first_response_at) {
                    $changes['first_response_at'] = now();
                }

                if ($newStatus === 'pending_confirmation') {
                    $changes['resolved_at'] = now();
                    $changes['resolution'] = $validated['resolution'];
                }

                $ticket->update($changes);

                // Registrar solución y evidencias.
                if ($newStatus === 'pending_confirmation') {

                    $attachments = [];

                    foreach ($evidenceFiles as $file) {
                        $path = $file->store(
                            "tickets/{$ticket->id}",
                            'local'
                        );

                        $attachments[] = [
                            'path' => $path,
                            'name' => $file->getClientOriginalName(),
                            'mime' => $file->getMimeType(),
                            'size' => $file->getSize(),
                        ];
                    }

                    TicketComment::create([
                        'ticket_id' => $ticket->id,
                        'user_id' => auth()->id(),
                        'message' => $validated['resolution'],
                        'attachments' => $attachments,
                        'is_internal' => false,
                    ]);
                }

                TicketHistory::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => auth()->id(),
                    'event' => 'status_changed',
                    'old_values' => $oldValues,
                    'new_values' => ['status' => $newStatus],
                    'description' => 'Estatus cambiado de '
                        . (config('tickets.statuses')[$oldStatus] ?? $oldStatus)
                        . ' a '
                        . (config('tickets.statuses')[$newStatus] ?? $newStatus)
                        . '.',
                ]);

                AuditService::log(
                    event: 'status_changed',
                    module: 'tickets',
                    description: 'Cambio de estatus del ticket '
                        . $ticket->ticket_number,
                    subject: $ticket,
                    oldValues: $oldValues,
                    newValues: ['status' => $newStatus]
                );

                return true;
            });

            if (!$updated) {
                return back()->with(
                    'error',
                    'No está permitido realizar ese cambio de estatus.'
                );
            }
            if ($newStatus === 'pending_confirmation') {

            $ticket->refresh();
            $ticket->load(['employee', 'assignedUser']);

            $employee = $ticket->employee;

            if ($employee && $employee->email) {

                $emailLog = TicketEmailLog::create([
                    'ticket_id' => $ticket->id,
                    'recipient_name' => $employee->full_name,
                    'recipient_email' => $employee->email,
                    'recipient_type' => 'empleado',
                    'subject' => 'Solución lista para validar: '.$ticket->ticket_number,
                    'status' => 'pending',
                ]);

                try {
                    Mail::to($employee->email)
                        ->send(new TicketSolutionReady($ticket));

                    $emailLog->update([
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);

                } catch (\Throwable $e) {
                    $emailLog->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);

                    Log::error('Error al notificar al empleado sobre la solución.', [
                        'ticket_id' => $ticket->id,
                        'email' => $employee->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

            return redirect()
                ->route('tickets.show', $ticket)
                ->with(
                    'success',
                    $newStatus === 'pending_confirmation'
                        ? 'La solución y sus evidencias fueron enviadas al empleado para validación.'
                        : 'El estatus del ticket se actualizó correctamente.'
                );
        }

        /**
         * Cancelar un ticket propio del empleado.
         */
        public function cancel(Ticket $ticket)
        {
            $user = auth()->user();

            // Solo los empleados pueden cancelar desde esta opción.
            abort_unless(
                $user->role?->slug === 'empleado',
                403,
                'No tienes permiso para cancelar tickets.'
            );

            // Verificar que el ticket pertenezca al empleado.
            abort_unless(
                $ticket->employee_id === $user->employee_id,
                403,
                'No tienes permiso para cancelar este ticket.'
            );

            $cancelled = DB::transaction(function () use ($ticket) {

                $ticket = Ticket::whereKey($ticket->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Solo se pueden cancelar tickets abiertos y sin técnico.
                if ($ticket->status !== 'open' || $ticket->assigned_to !== null) {
                    return false;
                }

                $oldValues = [
                    'status' => $ticket->status,
                    'assigned_to' => $ticket->assigned_to,
                ];

                $ticket->update([
                    'status' => 'cancelled',
                ]);

                TicketHistory::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => auth()->id(),
                    'event' => 'cancelled',
                    'old_values' => $oldValues,
                    'new_values' => [
                        'status' => 'cancelled',
                    ],
                    'description' => 'Ticket cancelado por el empleado solicitante.',
                ]);

                AuditService::log(
                    event: 'cancelled',
                    module: 'tickets',
                    description: 'Ticket cancelado: '.$ticket->ticket_number,
                    subject: $ticket,
                    oldValues: $oldValues,
                    newValues: [
                        'status' => 'cancelled',
                    ]
                );

                return true;
            });

            if (! $cancelled) {
                return redirect()
                    ->route('tickets.show', $ticket)
                    ->with('error', 'Solo puedes cancelar tickets abiertos que aún no tengan técnico asignado.');
            }

            return redirect()
                ->route('tickets.show', $ticket)
                ->with('success', 'Tu ticket fue cancelado correctamente.');
        }

        /**
         * Generar y descargar el comprobante PDF del ticket.
         */
        public function pdf(Ticket $ticket)
        {
            $user = auth()->user();

            // El empleado solo puede descargar sus propios tickets.
            if ($user->role?->slug === 'empleado'
                && $ticket->employee_id !== $user->employee_id) {
                abort(403, 'No tienes permiso para descargar este ticket.');
            }

            // El técnico solo puede descargar los tickets asignados a él.
            if ($user->role?->slug === 'tecnico-soporte'
                && $ticket->assigned_to !== $user->id) {
                abort(403, 'No tienes permiso para descargar este ticket.');
            }

            $ticket->load([
                'employee.department',
                'category',
                'equipment',
            ]);

            $pdf = Pdf::loadView('tickets.pdf.ticket', compact('ticket'))
                ->setPaper('a4', 'portrait');

            return $pdf->download('Ticket-' . $ticket->ticket_number . '.pdf');
        }

        public function confirmByEmployee(Ticket $ticket)
        {
            $user = auth()->user();

            // Solo el empleado que solicitó el ticket puede confirmarlo.
            abort_unless(
                $user->role?->slug === 'empleado'
                && $user->employee_id === $ticket->employee_id,
                403,
                'No tienes permiso para confirmar este ticket.'
            );

            $confirmed = DB::transaction(function () use ($ticket, $user) {

                $ticket = Ticket::whereKey($ticket->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($ticket->status !== 'pending_confirmation') {
                    return false;
                }

                $oldStatus = $ticket->status;

                $ticket->status = 'closed';
                $ticket->closed_at = now();
                $ticket->employee_confirmed_at = now();
                $ticket->employee_confirmed_by = $user->id;
                $ticket->save();

                TicketHistory::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $user->id,
                    'event' => 'employee_confirmed',
                    'old_values' => ['status' => $oldStatus],
                    'new_values' => ['status' => 'closed'],
                    'description' => 'El empleado confirmó que la solución resolvió el problema. El ticket fue cerrado.',
                ]);

                AuditService::log(
                    event: 'employee_confirmed',
                    module: 'tickets',
                    description: 'El empleado confirmó la solución del ticket '
                        . $ticket->ticket_number,
                    subject: $ticket,
                    oldValues: ['status' => $oldStatus],
                    newValues: ['status' => 'closed']
                );

                return true;
            });

            if (!$confirmed) {
                return back()->with(
                    'error',
                    'Este ticket ya no está pendiente de confirmación.'
                );
            }
            $ticket->refresh();
            $ticket->load(['assignedUser', 'employee']);

            $technician = $ticket->assignedUser;

            if ($technician && $technician->email) {

                $emailLog = TicketEmailLog::create([
                    'ticket_id' => $ticket->id,
                    'recipient_name' => $technician->name,
                    'recipient_email' => $technician->email,
                    'recipient_type' => 'tecnico',
                    'subject' => 'Ticket cerrado y solución confirmada: '.$ticket->ticket_number,
                    'status' => 'pending',
                ]);

                try {
                    Mail::to($technician->email)
                        ->send(new TicketSolutionConfirmed($ticket));

                    $emailLog->update([
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);

                } catch (\Throwable $e) {
                    $emailLog->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);

                    Log::error('Error al notificar al técnico sobre el cierre del ticket.', [
                        'ticket_id' => $ticket->id,
                        'email' => $technician->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return redirect()
                ->route('tickets.show', $ticket)
                ->with('success', 'Has confirmado la solución. El ticket quedó cerrado.');
        }

        public function rejectByEmployee(Request $request, Ticket $ticket)
        {
            $user = auth()->user();

            abort_unless(
                $user->role?->slug === 'empleado'
                && $user->employee_id === $ticket->employee_id,
                403,
                'No tienes permiso para rechazar esta solución.'
            );

            $validated = $request->validate([
                'reason' => ['required', 'string', 'max:2000'],
            ]);

            $rejected = DB::transaction(function () use ($ticket, $user, $validated) {

                $ticket = Ticket::whereKey($ticket->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($ticket->status !== 'pending_confirmation') {
                    return false;
                }

                $oldStatus = $ticket->status;

                $ticket->update([
                    'status' => 'in_progress',
                    'resolved_at' => null,
                    'employee_confirmed_at' => null,
                    'employee_confirmed_by' => null,
                ]);

                TicketComment::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $user->id,
                    'message' => 'El empleado rechazó la solución: ' . $validated['reason'],
                    'is_internal' => false,
                ]);

                TicketHistory::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $user->id,
                    'event' => 'employee_rejected',
                    'old_values' => ['status' => $oldStatus],
                    'new_values' => ['status' => 'in_progress'],
                    'description' => 'El empleado indicó que el problema continúa. Motivo: '
                        . $validated['reason'],
                ]);

                AuditService::log(
                    event: 'employee_rejected',
                    module: 'tickets',
                    description: 'El empleado rechazó la solución del ticket '
                        . $ticket->ticket_number,
                    subject: $ticket,
                    oldValues: ['status' => $oldStatus],
                    newValues: ['status' => 'in_progress']
                );

                return true;
            });

            if (!$rejected) {
                return back()->with(
                    'error',
                    'Este ticket ya no está pendiente de confirmación.'
                );
            }
            $ticket->refresh();
            $technician = $ticket->assignedUser;

            if ($technician && $technician->email) {

                $emailLog = TicketEmailLog::create([
                    'ticket_id' => $ticket->id,
                    'recipient_name' => $technician->name,
                    'recipient_email' => $technician->email,
                    'recipient_type' => 'tecnico',
                    'subject' => 'La solución fue rechazada: '.$ticket->ticket_number,
                    'status' => 'pending',
                ]);

                try {
                    Mail::to($technician->email)
                        ->send(new TicketSolutionRejected(
                            $ticket,
                            $validated['reason']
                        ));

                    $emailLog->update([
                        'status' => 'sent',
                        'sent_at' => now(),
                    ]);

                } catch (\Throwable $e) {
                    $emailLog->update([
                        'status' => 'failed',
                        'error_message' => $e->getMessage(),
                    ]);

                    Log::error('Error al notificar al técnico sobre el rechazo.', [
                        'ticket_id' => $ticket->id,
                        'email' => $technician->email,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            return redirect()
                ->route('tickets.show', $ticket)
                ->with('success', 'La solución fue rechazada. El ticket regresó al técnico para su atención.');
        }

}