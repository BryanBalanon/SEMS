<?php

namespace Database\Seeders;

use App\Models\EquipmentCategory;
use Illuminate\Database\Seeder;

class EquipmentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Basketball Equipment', 'description' => 'Professional basketball equipment including balls, hoops, and training gear'],
            ['name' => 'Volleyball Equipment', 'description' => 'Complete volleyball setup with nets, balls, and court equipment'],
            ['name' => 'Badminton Equipment', 'description' => 'Badminton rackets, shuttlecocks, and court equipment'],
            ['name' => 'Table Tennis Equipment', 'description' => 'Table tennis tables, paddles, balls, and accessories'],
            ['name' => 'Football Equipment', 'description' => 'Soccer balls, goals, and field equipment'],
            ['name' => 'Athletics Equipment', 'description' => 'Track and field equipment for various athletic events'],
            ['name' => 'Swimming Equipment', 'description' => 'Swimming gear, training equipment, and pool accessories'],
            ['name' => 'Gymnastics Equipment', 'description' => 'Gymnastics mats, bars, beams, and training equipment'],
            ['name' => 'Fitness Equipment', 'description' => 'General fitness and exercise equipment'],
            ['name' => 'Tennis Equipment', 'description' => 'Tennis rackets, balls, nets, and court equipment'],
            ['name' => 'Baseball Equipment', 'description' => 'Baseball bats, balls, gloves, and field equipment'],
            ['name' => 'Hockey Equipment', 'description' => 'Hockey sticks, pucks, and protective gear'],
            ['name' => 'Golf Equipment', 'description' => 'Golf clubs, balls, and course equipment'],
            ['name' => 'Martial Arts Equipment', 'description' => 'Equipment for various martial arts training'],
            ['name' => 'Dance Equipment', 'description' => 'Dance studio equipment and accessories'],
        ];

        foreach ($categories as $category) {
            EquipmentCategory::create([
                'name' => $category['name'],
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }
    }
}
