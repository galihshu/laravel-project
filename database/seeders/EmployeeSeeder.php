<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $employees = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '123-456-7890',
                'position' => 'Software Developer',
                'department' => 'IT',
                'salary' => 75000.00,
                'hire_date' => '2023-01-15',
                'address' => '123 Main St, City, State',
                'status' => 'active',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'phone' => '098-765-4321',
                'position' => 'Project Manager',
                'department' => 'Management',
                'salary' => 85000.00,
                'hire_date' => '2022-03-20',
                'address' => '456 Oak Ave, City, State',
                'status' => 'active',
            ],
            [
                'name' => 'Mike Johnson',
                'email' => 'mike@example.com',
                'phone' => '555-123-4567',
                'position' => 'Designer',
                'department' => 'Creative',
                'salary' => 65000.00,
                'hire_date' => '2023-06-10',
                'address' => '789 Pine Rd, City, State',
                'status' => 'active',
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
