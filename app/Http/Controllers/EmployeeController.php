<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use App\Models\Role;
use App\Services\AuditService;
use App\Services\AccountEmailLogger;
use App\Notifications\EmployeeAccountActivation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;
use Throwable;

class EmployeeController extends Controller
{
    /**
     * Mostrar listado de empleados.
     */
    public function index(Request $request)
    {
        $query = Employee::with('department');

        // Buscar por número, nombre, apellido, correo o puesto.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($departmentQuery) use ($search) {
                        $departmentQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filtrar por estado.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrar por departamento.
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    /**
     * Mostrar formulario de registro.
     */
    public function create()
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('employees.create', compact('departments'));
    }

    /**
     * Registrar empleado y crear automáticamente su cuenta.
     */
    public function store(
        Request $request,
        AuditService $audit,
        AccountEmailLogger $emailLogger
    ) {
        $validated = $request->validate([
            'employee_code' => [
                'required',
                'string',
                'max:30',
                'unique:employees,employee_code',
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:employees,email',
                'unique:users,email',
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'string', 'max:100'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'hire_date' => ['nullable', 'date'],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        $role = Role::where('slug', 'empleado')
            ->where('is_active', true)
            ->firstOrFail();

        // Crear empleado y cuenta en una sola transacción.
        $result = DB::transaction(function () use ($validated, $role) {
            $employee = Employee::create($validated);

            $user = User::create([
                'name' => $employee->full_name,
                'email' => $employee->email,
                'password' => Str::random(40),
                'role_id' => $role->id,
                'employee_id' => $employee->id,
                'is_active' => $employee->status === 'active',
            ]);

            return [
                'employee' => $employee,
                'user' => $user,
            ];
        });

        $employee = $result['employee'];
        $user = $result['user'];

        // Registrar la operación en auditoría.
        $audit->log(
            event: 'created',
            module: 'employees',
            description: 'Empleado registrado y cuenta creada: '.$employee->employee_code,
            subject: $employee,
            newValues: array_merge(
                $employee->getAttributes(),
                [
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                    'account_created' => true,
                ]
            )
        );

        // Enviar enlace independiente para activar la cuenta.
        try {
            $token = Password::broker()->createToken($user);

            $user->notify(new EmployeeAccountActivation($token));

            $emailStatus = 'sent';
            $emailError = null;

        } catch (Throwable $exception) {

            report($exception);

            $emailStatus = 'failed';
            $emailError = $exception->getMessage();
        }

        // Registrar el resultado del correo de activación.
        $emailLogger->record(
            user: $user,
            subject: 'Activa tu cuenta - RECAM LÁSER',
            category: 'activation',
            status: $emailStatus,
            errorMessage: $emailError
        );

        if ($emailStatus === 'failed') {
            return redirect()
                ->route('employees.index')
                ->with(
                    'warning',
                    'El empleado y su cuenta fueron creados, pero no se pudo enviar el correo de activación. Puedes reenviar el enlace posteriormente.'
                );
        }

        return redirect()
            ->route('employees.index')
            ->with(
                'success',
                'Empleado y cuenta registrados correctamente. Se envió un enlace para establecer su contraseña a '.$user->email.'.'
            );
    }

    /**
     * Mostrar información de un empleado.
     */
   public function show(Employee $employee)
    {
        $employee->load([

            'department',

            'equipmentAssignments' => function ($query) {

                $query->with([
                    'equipment.category',
                    'assignedBy',
                    'equipmentReturn',
                ])
                    ->orderByDesc('assigned_at')
                    ->orderByDesc('id');

            },

        ]);

        return view('employees.show', compact('employee'));
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(Employee $employee)
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'employees.edit',
            compact('employee', 'departments')
        );
    }

    /**
     * Actualizar información del empleado.
     */
    public function update(
        Request $request,
        Employee $employee,
        AuditService $audit
    ) {
        // Validar información recibida.
        $validated = $request->validate([
            'employee_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('employees', 'employee_code')
                    ->ignore($employee->id),
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:150'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('employees', 'email')
                    ->ignore($employee->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'position' => ['nullable', 'string', 'max:100'],
            'department_id' => [
                'nullable',
                'exists:departments,id',
            ],
            'hire_date' => ['nullable', 'date'],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        // Obtener información anterior.
        $oldValues = $employee->getOriginal();

        // Actualizar empleado.
        $employee->update($validated);

        // Registrar auditoría.
        $audit->log(
            event: 'updated',
            module: 'employees',
            description: 'Empleado actualizado: '.$employee->employee_code,
            subject: $employee,
            oldValues: $oldValues,
            newValues: $employee->getAttributes()
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado actualizado correctamente.');
    }

    /**
     * Dar de baja lógica a un empleado.
     */
    public function destroy(Employee $employee, AuditService $audit)
    {
        $oldValues = $employee->getOriginal();

        $employee->delete();

        $audit->log(
            event: 'deleted',
            module: 'employees',
            description: 'Empleado dado de baja: '.$employee->employee_code,
            subject: $employee,
            oldValues: $oldValues,
            newValues: $employee->getAttributes()
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado dado de baja correctamente.');
    }
}