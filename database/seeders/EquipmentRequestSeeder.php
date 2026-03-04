<?php

namespace Database\Seeders;

use App\Models\EquipmentRequest;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquipmentRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EquipmentRequest::create([
            'employee_id' => 2,
            'equipment_id' => 1,
            'status' => 'pending',
            'request_reason' => 'Need new laptop for project',
            'requested_date' => now()->subDays(5),
            'approved_date' => null,
            'approved_by' => null,
            'notes' => null,
        ]);

        EquipmentRequest::create([
            'employee_id' => 3,
            'equipment_id' => 5,
            'status' => 'approved',
            'request_reason' => 'Printer maintenance',
            'requested_date' => now()->subDays(10),
            'approved_date' => now()->subDays(8),
            'approved_by' => 1,
            'notes' => 'Approved for maintenance',
        ]);

        EquipmentRequest::create([
            'employee_id' => 4,
            'equipment_id' => 2,
            'status' => 'approved',
            'request_reason' => 'Monitor for new setup',
            'requested_date' => now()->subDays(3),
            'approved_date' => now()->subDays(2),
            'approved_by' => 1,
            'notes' => 'Assigned to workstation 3',
        ]);

        EquipmentRequest::create([
            'employee_id' => 5,
            'equipment_id' => 4,
            'status' => 'pending',
            'request_reason' => 'Mouse not working',
            'requested_date' => now()->subDays(1),
            'approved_date' => null,
            'approved_by' => null,
            'notes' => null,
        ]);

        EquipmentRequest::create([
            'employee_id' => 2,
            'equipment_id' => 3,
            'status' => 'archived',
            'request_reason' => 'Old keyboard replacement',
            'requested_date' => now()->subDays(30),
            'approved_date' => now()->subDays(28),
            'approved_by' => 1,
            'notes' => 'Replaced with new mechanical keyboard',
        ]);
    }
}
