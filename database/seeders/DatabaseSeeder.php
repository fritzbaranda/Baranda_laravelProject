<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $departments = collect([
            [
                'name' => 'Engineering',
                'location' => '5F Innovation Hub',
                'head_name' => 'Ava Santos',
                'contact_email' => 'engineering@example.com',
                'description' => 'Builds and maintains the core products.',
            ],
            [
                'name' => 'People Operations',
                'location' => '3F West Wing',
                'head_name' => 'Miguel Dela Cruz',
                'contact_email' => 'people@example.com',
                'description' => 'Handles recruiting, payroll, and employee wellness.',
            ],
            [
                'name' => 'Customer Success',
                'location' => '4F East Wing',
                'head_name' => 'Rowena Lopez',
                'contact_email' => 'success@example.com',
                'description' => 'Supports enterprise customers and onboarding.',
            ],
            [
                'name' => 'Finance',
                'location' => '2F North Wing',
                'head_name' => 'Paolo Garcia',
                'contact_email' => 'finance@example.com',
                'description' => 'Budgeting, procurement, and executive reporting.',
            ],
            [
                'name' => 'Design Studio',
                'location' => '5F Creative Corner',
                'head_name' => 'Leah Villanueva',
                'contact_email' => 'design@example.com',
                'description' => 'Product branding, UX research, and design systems.',
            ],
        ])
            ->map(fn (array $data) => Department::create($data))
            ->values();

        $employees = [
            [
                'employee_code' => 'EMP-1001',
                'first_name' => 'Joaquin',
                'last_name' => 'Narvaez',
                'email' => 'joaquin.narvaez@example.com',
                'job_title' => 'Senior Backend Engineer',
                'employment_type' => 'Full-time',
                'phone' => '09171234567',
                'hire_date' => now()->subMonths(18),
                'salary' => 95000,
                'notes' => 'Owns the payroll microservice.',
                'department_id' => $departments[0]->id,
            ],
            [
                'employee_code' => 'EMP-1002',
                'first_name' => 'Mikaela',
                'last_name' => 'Uy',
                'email' => 'mikaela.uy@example.com',
                'job_title' => 'UX Researcher',
                'employment_type' => 'Full-time',
                'phone' => '09181231234',
                'hire_date' => now()->subMonths(10),
                'salary' => 72000,
                'notes' => 'Leads the quarterly customer listening tour.',
                'department_id' => $departments[4]->id,
            ],
            [
                'employee_code' => 'EMP-1003',
                'first_name' => 'Rafael',
                'last_name' => 'Torres',
                'email' => 'rafael.torres@example.com',
                'job_title' => 'People Operations Specialist',
                'employment_type' => 'Full-time',
                'phone' => '09191239876',
                'hire_date' => now()->subMonths(6),
                'salary' => 63000,
                'notes' => 'Certified mental health first responder.',
                'department_id' => $departments[1]->id,
            ],
            [
                'employee_code' => 'EMP-1004',
                'first_name' => 'Sofia',
                'last_name' => 'Alvarez',
                'email' => 'sofia.alvarez@example.com',
                'job_title' => 'Account Manager',
                'employment_type' => 'Full-time',
                'phone' => '09171239888',
                'hire_date' => now()->subMonths(3),
                'salary' => 68000,
                'notes' => 'Owns onboarding for top 5 enterprise accounts.',
                'department_id' => $departments[2]->id,
            ],
            [
                'employee_code' => 'EMP-1005',
                'first_name' => 'Ethan',
                'last_name' => 'Jacinto',
                'email' => 'ethan.jacinto@example.com',
                'job_title' => 'Financial Analyst',
                'employment_type' => 'Contract',
                'phone' => null,
                'hire_date' => now()->subMonth(),
                'salary' => 54000,
                'notes' => 'Working on the FY25 budget refresh.',
                'department_id' => $departments[3]->id,
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
