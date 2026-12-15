<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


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
        public function store(Request $request, AuditService $audit)
        {
            // Validar los datos del empleado.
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

            // Buscar el rol de empleado.
            $role = Role::where('slug', 'empleado')
                ->where('is_active', true)
                ->firstOrFail();

            // Generar contraseña temporal.
            $temporaryPassword = Str::random(14);

            // Crear empleado y cuenta en una sola transacción.
            $result = DB::transaction(function () use (
                $validated,
                $role,
                $temporaryPassword
            ) {
                $employee = Employee::create($validated);

                $user = User::create([
                    'name' => $employee->full_name,
                    'email' => $employee->email,
                    'password' => $temporaryPassword,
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

            // Mostrar la contraseña temporal una sola vez.
            return redirect()
                ->route('employees.index')
                ->with('success', 'Empleado y cuenta de acceso registrados correctamente.')
                ->with('account_email', $user->email)
                ->with('temporary_password', $temporaryPassword);
        }

    /**
     * Mostrar información de un empleado.
     */
    public function show(Employee $employee)
    {
        $employee->load('department');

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

            // Obtener información actualizada.
            $newValues = $employee->getAttributes();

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