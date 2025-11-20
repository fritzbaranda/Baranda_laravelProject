<x-layouts.app :title="__('Employee Dashboard')">
    <div class="space-y-8">
        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-100">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-zinc-500">Total Employees</p>
                <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">
                    {{ number_format($stats['totalEmployees']) }}
                </p>
                <p class="text-xs text-zinc-500">All active profiles</p>
            </div>
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm font-medium text-zinc-500">Active Departments</p>
                <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">
                    {{ number_format($stats['activeDepartments']) }}
                </p>
                <p class="text-xs text-zinc-500">With at least one collaborator</p>
            </div>
            <div class="rounded-2xl border border-indigo-200 bg-indigo-50 p-6 shadow-sm dark:border-indigo-800 dark:bg-indigo-900/40">
                <p class="text-sm font-medium text-indigo-700 dark:text-indigo-200">Average Salary</p>
                <p class="mt-3 text-3xl font-semibold text-indigo-900 dark:text-white">
                    ₱{{ $stats['avgSalary'] }}
                </p>
                <p class="text-xs text-indigo-700/80 dark:text-indigo-100/70">Across all departments</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="lg:col-span-2 rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Add New Employee</h2>
                        <p class="text-sm text-zinc-500">Complete all required profile details</p>
                    </div>
                    <span class="text-xs font-semibold uppercase text-emerald-600">Form</span>
                </div>

                @if ($errors->getBag('createEmployee')->isNotEmpty())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm text-rose-700 dark:border-rose-800 dark:bg-rose-900/40 dark:text-rose-100">
                        <p class="font-semibold">Please correct the fields below.</p>
                        <ul class="list-disc pl-5">
                            @foreach ($errors->getBag('createEmployee')->all() as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('employees.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Employee ID</label>
                            <input
                                type="text"
                                name="employee_code"
                                value="{{ old('employee_code') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="123456"
                                required
                            />
                            @error('employee_code', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Job Title</label>
                            <input
                                type="text"
                                name="job_title"
                                value="{{ old('job_title') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="Programmer"
                                required
                            />
                            @error('job_title', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">First Name</label>
                            <input
                                type="text"
                                name="first_name"
                                value="{{ old('first_name') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                required
                            />
                            @error('first_name', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Last Name</label>
                            <input
                                type="text"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                required
                            />
                            @error('last_name', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Email</label>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="yourname@gmail.com"
                                required
                            />
                            @error('email', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Phone</label>
                            <input
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="09123456789"
                            />
                            @error('phone', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Employment Type</label>
                            <select
                                name="employment_type"
                                class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                required
                            >
                                <option value="">Select type</option>
                                @foreach (['Full-time', 'Part-time', 'Contract'] as $type)
                                    <option value="{{ $type }}" @selected(old('employment_type') === $type)>{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('employment_type', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Department</label>
                            <select
                                name="department_id"
                                class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            >
                                <option value="">Unassigned</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Hire Date</label>
                            <input
                                type="date"
                                name="hire_date"
                                value="{{ old('hire_date') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                            />
                            @error('hire_date', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Monthly Salary (₱)</label>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="salary"
                                value="{{ old('salary') }}"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder="75000"
                            />
                            @error('salary', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Notes</label>
                            <textarea
                                name="notes"
                                rows="3"
                                class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                placeholder=""
                            >{{ old('notes') }}</textarea>
                            @error('notes', 'createEmployee')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end">
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        >
                            Save Employee
                        </button>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Recent Hires</h2>
                <p class="text-sm text-zinc-500">Last three onboarding records</p>

                <ul class="mt-5 space-y-4">
                    @forelse ($recentHires as $hire)
                        <li class="rounded-xl border border-zinc-200 p-3 text-sm dark:border-zinc-700">
                            <p class="font-semibold text-zinc-900 dark:text-white">{{ $hire->full_name }}</p>
                            <p class="text-xs text-zinc-500">{{ $hire->job_title }} · {{ $hire->department->name ?? 'Unassigned' }}</p>
                            <p class="text-xs text-zinc-500">Hired: {{ optional($hire->hire_date)->format('M d, Y') ?? 'TBD' }}</p>
                        </li>
                    @empty
                        <li class="rounded-xl border border-dashed border-zinc-300 p-4 text-sm text-zinc-500 dark:border-zinc-700">
                            No hires recorded yet.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Employee Directory</h2>
                    <p class="text-sm text-zinc-500">Track every profile with related department and compensation.</p>
                </div>
                <span class="text-xs font-semibold uppercase tracking-wide text-zinc-500">{{ $employees->total() }} records</span>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-700">
                    <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-800 dark:text-zinc-300">
                        <tr>
                            <th class="px-4 py-3 text-left">Employee</th>
                            <th class="px-4 py-3 text-left">Department</th>
                            <th class="px-4 py-3 text-left">Email</th>
                            <th class="px-4 py-3 text-left">Employment</th>
                            <th class="px-4 py-3 text-left">Hire Date</th>
                            <th class="px-4 py-3 text-left">Salary</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($employees as $employee)
                            @php
                                $bag = "updateEmployee{$employee->id}";
                                $bagHasErrors = $errors->getBag($bag)->isNotEmpty();
                            @endphp
                            <tr class="align-top">
                                <td class="px-4 py-4">
                                    <div class="font-semibold text-zinc-900 dark:text-white">{{ $employee->full_name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $employee->employee_code }} · {{ $employee->job_title }}</div>
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    {{ $employee->department->name ?? 'N/A' }}
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    {{ $employee->email }}
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    {{ $employee->employment_type }}
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    {{ optional($employee->hire_date)->format('M d, Y') ?? '—' }}
                                </td>
                                <td class="px-4 py-4 text-zinc-700 dark:text-zinc-100">
                                    {{ $employee->salary ? '₱' . number_format($employee->salary, 2) : '—' }}
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <flux:modal.trigger name="edit-employee-{{ $employee->id }}">
                                            <flux:button
                                                size="sm"
                                                variant="filled"
                                                x-data=""
                                                x-on:click.prevent="$dispatch('open-modal', 'edit-employee-{{ $employee->id }}')"
                                            >
                                                Edit
                                            </flux:button>
                                        </flux:modal.trigger>

                                        <form
                                            method="POST"
                                            action="{{ route('employees.destroy', $employee) }}"
                                            onsubmit="return confirm('Delete {{ $employee->full_name }}?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <flux:button size="sm" variant="danger" type="submit">
                                                Delete
                                            </flux:button>
                                        </form>
                                    </div>

                                    <flux:modal
                                        name="edit-employee-{{ $employee->id }}"
                                        :show="$errors->getBag($bag)->isNotEmpty()"
                                        class="max-w-3xl"
                                    >
                                        <form
                                            method="POST"
                                            action="{{ route('employees.update', $employee) }}"
                                            class="space-y-4"
                                        >
                                            @csrf
                                            @method('PUT')

                                            <div class="flex items-start justify-between gap-4">
                                                <div>
                                                    <flux:heading size="lg">
                                                        Edit {{ $employee->full_name }}
                                                    </flux:heading>
                                                    <flux:subheading>
                                                        Update assignment, contacts, or compensation.
                                                    </flux:subheading>
                                                </div>

                                                <flux:modal.close>
                                                    <flux:button variant="ghost">Close</flux:button>
                                                </flux:modal.close>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Employee ID</label>
                                                    <input
                                                        type="text"
                                                        name="employee_code"
                                                        value="{{ $bagHasErrors ? old('employee_code') : $employee->employee_code }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    />
                                                    @error('employee_code', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Job Title</label>
                                                    <input
                                                        type="text"
                                                        name="job_title"
                                                        value="{{ $bagHasErrors ? old('job_title') : $employee->job_title }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    />
                                                    @error('job_title', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">First Name</label>
                                                    <input
                                                        type="text"
                                                        name="first_name"
                                                        value="{{ $bagHasErrors ? old('first_name') : $employee->first_name }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    />
                                                    @error('first_name', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Last Name</label>
                                                    <input
                                                        type="text"
                                                        name="last_name"
                                                        value="{{ $bagHasErrors ? old('last_name') : $employee->last_name }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    />
                                                    @error('last_name', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Email</label>
                                                    <input
                                                        type="email"
                                                        name="email"
                                                        value="{{ $bagHasErrors ? old('email') : $employee->email }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    />
                                                    @error('email', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Phone</label>
                                                    <input
                                                        type="text"
                                                        name="phone"
                                                        value="{{ $bagHasErrors ? old('phone') : $employee->phone }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    @error('phone', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-3">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Employment Type</label>
                                                    @php
                                                        $employmentTypeValue = $bagHasErrors ? old('employment_type') : $employee->employment_type;
                                                    @endphp
                                                    <select
                                                        name="employment_type"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                        required
                                                    >
                                                        @foreach (['Full-time', 'Part-time', 'Contract'] as $type)
                                                            <option value="{{ $type }}" @selected($employmentTypeValue === $type)>{{ $type }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('employment_type', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Department</label>
                                                    @php
                                                        $departmentValue = $bagHasErrors ? old('department_id') : $employee->department_id;
                                                    @endphp
                                                    <select
                                                        name="department_id"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    >
                                                        <option value="">Unassigned</option>
                                                        @foreach ($departments as $department)
                                                            <option value="{{ $department->id }}" @selected($departmentValue == $department->id)>
                                                                {{ $department->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('department_id', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Hire Date</label>
                                                    <input
                                                        type="date"
                                                        name="hire_date"
                                                        value="{{ $bagHasErrors ? old('hire_date') : optional($employee->hire_date)->format('Y-m-d') }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    @error('hire_date', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="grid gap-4 md:grid-cols-2">
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Monthly Salary (₱)</label>
                                                    <input
                                                        type="number"
                                                        step="0.01"
                                                        min="0"
                                                        name="salary"
                                                        value="{{ $bagHasErrors ? old('salary') : $employee->salary }}"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    />
                                                    @error('salary', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-zinc-700 dark:text-zinc-100">Notes</label>
                                                    <textarea
                                                        name="notes"
                                                        rows="3"
                                                        class="mt-1 w-full rounded-xl border border-zinc-200 px-3 py-2 text-sm text-zinc-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-white"
                                                    >{{ $bagHasErrors ? old('notes') : $employee->notes }}</textarea>
                                                    @error('notes', $bag)
                                                        <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-end gap-2">
                                                <flux:modal.close>
                                                    <flux:button variant="ghost">Cancel</flux:button>
                                                </flux:modal.close>
                                                <flux:button variant="primary" type="submit">
                                                    Update Employee
                                                </flux:button>
                                            </div>
                                        </form>
                                    </flux:modal>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-zinc-500 dark:text-zinc-300">
                                    No employees yet. Use the form above to create the first record.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $employees->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>
