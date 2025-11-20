<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = Employee::with('department')
            ->latest()
            ->paginate(8);

        $departments = Department::orderBy('name')->get();

        $stats = [
            'totalEmployees' => Employee::count(),
            'activeDepartments' => Department::count(),
            'avgSalary' => number_format((float) Employee::avg('salary'), 2),
        ];

        $recentHires = Employee::whereNotNull('hire_date')
            ->orderByDesc('hire_date')
            ->limit(3)
            ->get();

        return view('dashboard', [
            'employees' => $employees,
            'departments' => $departments,
            'stats' => $stats,
            'recentHires' => $recentHires,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, null, 'createEmployee');

        Employee::create($data);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Employee added successfully.');
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $data = $this->validatedData($request, $employee->id, "updateEmployee{$employee->id}");

        $employee->update($data);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Employee removed.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedData(
        Request $request,
        ?int $employeeId = null,
        ?string $errorBag = null
    ): array {
        $rules = [
            'department_id' => ['nullable', 'exists:departments,id'],
            'employee_code' => [
                'required',
                'max:50',
                Rule::unique('employees', 'employee_code')->ignore($employeeId),
            ],
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')->ignore($employeeId),
            ],
            'job_title' => ['required', 'string', 'max:150'],
            'employment_type' => ['required', 'string', 'max:60'],
            'phone' => ['nullable', 'string', 'max:30'],
            'hire_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ];

        return $errorBag
            ? $request->validateWithBag($errorBag, $rules)
            : $request->validate($rules);
    }
}
