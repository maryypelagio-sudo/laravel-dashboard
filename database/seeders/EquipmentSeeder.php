<?php

namespace Database\Seeders;

use App\Models\Equipment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Equipment::create([
            'name' => 'Laptop',
            'model' => 'ThinkPad X1',
            'serial_number' => 'SN001',
            'category' => 'Computing',
            'price' => 1200.00,
            'status' => 'active',
            'assigned_to' => 1,
            'description' => 'Business Laptop',
        ]);

        Equipment::create([
            'name' => 'Monitor',
            'model' => 'Dell U2720Q',
            'serial_number' => 'SN002',
            'category' => 'Display',
            'price' => 500.00,
            'status' => 'active',
            'assigned_to' => 1,
            'description' => '27" 4K Monitor',
        ]);

        Equipment::create([
            'name' => 'Keyboard',
            'model' => 'Mechanical RGB',
            'serial_number' => 'SN003',
            'category' => 'Peripheral',
            'price' => 150.00,
            'status' => 'active',
            'assigned_to' => 2,
            'description' => 'Mechanical Keyboard',
        ]);

        Equipment::create([
            'name' => 'Mouse',
            'model' => 'Logitech MX Master 3',
            'serial_number' => 'SN004',
            'category' => 'Peripheral',
            'price' => 100.00,
            'status' => 'maintenance',
            'assigned_to' => null,
            'description' => 'Wireless Mouse',
        ]);

        Equipment::create([
            'name' => 'Printer',
            'model' => 'HP LaserJet Pro',
            'serial_number' => 'SN005',
            'category' => 'Office',
            'price' => 300.00,
            'status' => 'active',
            'assigned_to' => null,
            'description' => 'Network Printer',
        ]);

        Equipment::create([
            'name' => 'Projector',
            'model' => 'Epson EB-2250U',
            'serial_number' => 'SN006',
            'category' => 'Display',
            'price' => 2000.00,
            'status' => 'archived',
            'assigned_to' => null,
            'description' => 'Conference Room Projector',
        ]);

        Equipment::create([
            'name' => 'Scanner',
            'model' => 'Fujitsu fi-8270',
            'serial_number' => 'SN007',
            'category' => 'Office',
            'price' => 800.00,
            'status' => 'active',
            'assigned_to' => 3,
            'description' => 'Document Scanner',
        ]);
    }
}
