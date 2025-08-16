<?php

namespace Database\Seeders;

use App\Models\MaintenanceRecord;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MaintenanceRecordSeeder extends Seeder
{
    public function run(): void
    {
        $equipment = Equipment::all();
        $users = User::whereIn('role', ['admin', 'manager'])->get();

        if ($equipment->isEmpty() || $users->isEmpty()) {
            return;
        }

        $maintenanceRecords = [
            // Completed maintenance
            [
                'equipment_id' => $equipment->where('name', 'Treadmill')->first()->id,
                'maintenance_type' => 'routine',
                'description' => 'Regular cleaning and lubrication of moving parts',
                'maintenance_date' => Carbon::now()->subDays(15),
                'cost' => 2500.00,
                'notes' => 'All parts functioning properly, no issues found',
            ],
            [
                'equipment_id' => $equipment->where('name', 'Exercise Bike')->first()->id,
                'maintenance_type' => 'repair',
                'description' => 'Fixed loose pedals and adjusted resistance',
                'maintenance_date' => Carbon::now()->subDays(10),
                'cost' => 3500.00,
                'notes' => 'Pedals tightened, resistance mechanism calibrated',
            ],
            [
                'equipment_id' => $equipment->where('name', 'Basketball Hoop')->first()->id,
                'maintenance_type' => 'inspection',
                'description' => 'Safety inspection of backboard and rim',
                'maintenance_date' => Carbon::now()->subDays(8),
                'cost' => 1500.00,
                'notes' => 'All safety features intact, structure stable',
            ],

            // Scheduled maintenance
            [
                'equipment_id' => $equipment->where('name', 'Volleyball Net')->first()->id,
                'maintenance_type' => 'routine',
                'description' => 'Net tension adjustment and pole inspection',
                'maintenance_date' => Carbon::now()->addDays(5),
                'cost' => 2000.00,
                'notes' => 'Scheduled routine maintenance',
            ],
            [
                'equipment_id' => $equipment->where('name', 'Table Tennis Table')->first()->id,
                'maintenance_type' => 'routine',
                'description' => 'Table surface cleaning and net replacement',
                'maintenance_date' => Carbon::now()->addDays(7),
                'cost' => 3000.00,
                'notes' => 'Annual maintenance schedule',
            ],

            // In progress maintenance
            [
                'equipment_id' => $equipment->where('name', 'Dumbbells')->first()->id,
                'maintenance_type' => 'repair',
                'description' => 'Weight adjustment mechanism repair',
                'maintenance_date' => Carbon::now()->subDays(2),
                'cost' => 4500.00,
                'notes' => 'Currently repairing adjustment mechanism',
            ],

            // Overdue maintenance
            [
                'equipment_id' => $equipment->where('name', 'Starting Blocks')->first()->id,
                'maintenance_type' => 'inspection',
                'description' => 'Safety inspection of starting blocks',
                'maintenance_date' => Carbon::now()->subDays(20),
                'cost' => 1800.00,
                'notes' => 'Overdue safety inspection',
            ],
            [
                'equipment_id' => $equipment->where('name', 'Hurdles')->first()->id,
                'maintenance_type' => 'routine',
                'description' => 'Height adjustment mechanism maintenance',
                'maintenance_date' => Carbon::now()->subDays(25),
                'cost' => 2200.00,
                'notes' => 'Height adjustment needs calibration',
            ],

            // Emergency maintenance
            [
                'equipment_id' => $equipment->where('name', 'Football Goals')->first()->id,
                'maintenance_type' => 'replacement',
                'description' => 'Goal post stability repair after storm damage',
                'maintenance_date' => Carbon::now()->subDays(1),
                'cost' => 8000.00,
                'notes' => 'Storm damage repair, safety critical',
            ],
        ];

        foreach ($maintenanceRecords as $record) {
            MaintenanceRecord::create([
                'equipment_id' => $record['equipment_id'],
                'performed_by' => $users->random()->id,
                'maintenance_type' => $record['maintenance_type'],
                'description' => $record['description'],
                'maintenance_date' => $record['maintenance_date'],
                'cost' => $record['cost'],
                'notes' => $record['notes'],
            ]);
        }

        // Update equipment next maintenance dates
        $equipment->each(function ($item) {
            $item->update([
                'next_maintenance_date' => Carbon::now()->addDays(rand(30, 180)),
                'maintenance_interval_days' => rand(30, 90),
            ]);
        });
    }
}
