<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Employee::create([
            'name' => 'John Doe',
            'email' => 'john.doe@company.com',
            'phone' => '555-0101',
            'department' => 'IT',
            'position' => 'Manager',
            'role_id' => 2,
        ]);

        Employee::create([
            'name' => 'Jane Smith',
            'email' => 'jane.smith@company.com',
            'phone' => '555-0102',
            'department' => 'HR',
            'position' => 'Specialist',
            'role_id' => 3,
        ]);

        Employee::create([
            'name' => 'Mike Johnson',
            'email' => 'mike.johnson@company.com',
            'phone' => '555-0103',
            'department' => 'Finance',
            'position' => 'Analyst',
            'role_id' => 3,
        ]);

        Employee::create([
            'name' => 'Sarah Williams',
            'email' => 'sarah.williams@company.com',
            'phone' => '555-0104',
            'department' => 'Operations',
            'position' => 'Coordinator',
            'role_id' => 3,
        ]);

        Employee::create([
            'name' => 'David Brown',
            'email' => 'david.brown@company.com',
            'phone' => '555-0105',
            'department' => 'IT',
            'position' => 'Developer',
            'role_id' => 3,
        ]);
    }
}
