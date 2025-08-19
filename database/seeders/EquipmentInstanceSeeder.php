<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipment;
use App\Models\EquipmentInstance;

class EquipmentInstanceSeeder extends Seeder
{
    public function run(): void
    {
        // Get all existing equipment
        $equipment = Equipment::all();

        foreach ($equipment as $item) {
            // Create multiple instances for each equipment type
            $instanceCount = rand(1, 5); // Random number of instances per equipment type
            
            for ($i = 1; $i <= $instanceCount; $i++) {
                // Generate unique instance code using equipment ID and instance number
                $instanceCode = 'EQ' . str_pad($item->id, 3, '0', STR_PAD_LEFT) . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);
                
                EquipmentInstance::create([
                    'equipment_id' => $item->id,
                    'instance_code' => $instanceCode,
                    'condition' => $this->getRandomCondition(),
                    'condition_notes' => $this->getRandomConditionNotes(),
                    'location' => $item->location ?? 'Storage Room A',
                    'is_available' => rand(0, 1) == 1, // Random availability
                    'is_active' => true,
                    'last_maintenance_date' => now()->subDays(rand(0, 90)),
                    'next_maintenance_date' => now()->addDays(rand(30, 180)),
                ]);
            }
        }
    }

    private function getRandomCondition(): string
    {
        $conditions = ['excellent', 'good', 'fair', 'needs_repair', 'damaged'];
        return $conditions[array_rand($conditions)];
    }

    private function getRandomConditionNotes(): ?string
    {
        $notes = [
            'Like new condition',
            'Minor wear and tear',
            'Some scratches but functional',
            'Needs minor repairs',
            'Requires maintenance',
            null
        ];
        return $notes[array_rand($notes)];
    }
}
