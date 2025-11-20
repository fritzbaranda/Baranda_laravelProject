<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::withCount('employees')
            ->orderBy('name')
            ->paginate(6);

        $stats = [
            'unassignedEmployees' => Employee::whereNull('department_id')->count(),
            'recentlyUpdated' => Department::where('updated_at', '>=', now()->subDays(30))->count(),
        ];

        return view('departments.index', [
            'departments' => $departments,
            'stats' => $stats,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, null, 'createDepartment');

        Department::create($data);

        return redirect()
            ->route('departments.index')
            ->with('status', 'Department added successfully.');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $data = $this->validatedData($request, $department->id, "updateDepartment{$department->id}");

        $department->update($data);

        return redirect()
            ->route('departments.index')
            ->with('status', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('status', 'Department removed.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedData(
        Request $request,
        ?int $departmentId = null,
        ?string $errorBag = null
    ): array {
        $rules = [
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('departments', 'name')->ignore($departmentId),
            ],
            'location' => ['nullable', 'string', 'max:150'],
            'head_name' => ['nullable', 'string', 'max:120'],
            'contact_email' => ['nullable', 'email'],
            'description' => ['nullable', 'string'],
        ];

        return $errorBag
            ? $request->validateWithBag($errorBag, $rules)
            : $request->validate($rules);
    }
}
