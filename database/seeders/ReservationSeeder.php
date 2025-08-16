<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\User;
use App\Models\Equipment;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $equipment = Equipment::all();

        if ($equipment->isEmpty()) {
            return;
        }

        // Create reservations with different statuses for testing
        $reservations = [
            // Pending reservations
            [
                'name' => 'John Smith',
                'email' => '11111111@s.ubaguio.edu',
                'contact_number' => '09123456789',
                'department' => 'School of Teacher Education',
                'borrow_date' => Carbon::now()->addDays(2),
                'return_date' => Carbon::now()->addDays(5),
                'reason' => 'Physical Education class demonstration',
                'additional_details' => 'Need for basketball practice session',
                'status' => 'pending',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Basketball')->first()->id, 'quantity' => 5],
                ]
            ],
            [
                'name' => 'Maria Garcia',
                'email' => '22222222@s.ubaguio.edu',
                'contact_number' => '09234567890',
                'department' => 'School of Business',
                'borrow_date' => Carbon::now()->addDays(1),
                'return_date' => Carbon::now()->addDays(3),
                'reason' => 'Volleyball tournament preparation',
                'additional_details' => 'Team practice session',
                'status' => 'pending',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Volleyball')->first()->id, 'quantity' => 10],
                    ['equipment_id' => $equipment->where('name', 'Volleyball Net')->first()->id, 'quantity' => 1],
                ]
            ],
            [
                'name' => 'David Johnson',
                'email' => '33333333@s.ubaguio.edu',
                'contact_number' => '09345678901',
                'department' => 'School of Engineering',
                'borrow_date' => Carbon::now()->addDays(3),
                'return_date' => Carbon::now()->addDays(7),
                'reason' => 'Badminton club practice',
                'additional_details' => 'Weekly club meeting',
                'status' => 'pending',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Badminton Rackets')->first()->id, 'quantity' => 8],
                    ['equipment_id' => $equipment->where('name', 'Badminton Shuttlecocks')->first()->id, 'quantity' => 20],
                ]
            ],

            // Approved reservations
            [
                'name' => 'Sarah Wilson',
                'email' => '44444444@s.ubaguio.edu',
                'contact_number' => '09456789012',
                'department' => 'School of Nursing',
                'borrow_date' => Carbon::now()->addDays(1),
                'return_date' => Carbon::now()->addDays(4),
                'reason' => 'Table tennis competition',
                'additional_details' => 'Inter-school tournament',
                'status' => 'approved',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Table Tennis Table')->first()->id, 'quantity' => 2],
                    ['equipment_id' => $equipment->where('name', 'Table Tennis Paddles')->first()->id, 'quantity' => 20],
                ]
            ],
            [
                'name' => 'Michael Brown',
                'email' => '55555555@s.ubaguio.edu',
                'contact_number' => '09567890123',
                'department' => 'School of Law',
                'borrow_date' => Carbon::now()->addDays(2),
                'return_date' => Carbon::now()->addDays(6),
                'reason' => 'Football practice',
                'additional_details' => 'Team training session',
                'status' => 'approved',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Football')->first()->id, 'quantity' => 8],
                    ['equipment_id' => $equipment->where('name', 'Football Goals')->first()->id, 'quantity' => 2],
                ]
            ],

            // Picked up reservations
            [
                'name' => 'Lisa Davis',
                'email' => '66666666@s.ubaguio.edu',
                'contact_number' => '09678901234',
                'department' => 'School of Medicine',
                'borrow_date' => Carbon::now()->subDays(1),
                'return_date' => Carbon::now()->addDays(2),
                'reason' => 'Fitness training',
                'additional_details' => 'Personal workout session',
                'status' => 'picked_up',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Treadmill')->first()->id, 'quantity' => 1],
                    ['equipment_id' => $equipment->where('name', 'Exercise Bike')->first()->id, 'quantity' => 1],
                ]
            ],

            // Returned reservations
            [
                'name' => 'James Miller',
                'email' => '77777777@s.ubaguio.edu',
                'contact_number' => '09789012345',
                'department' => 'School of Architecture',
                'borrow_date' => Carbon::now()->subDays(5),
                'return_date' => Carbon::now()->subDays(2),
                'reason' => 'Tennis practice',
                'additional_details' => 'Weekly tennis lesson',
                'status' => 'returned',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Tennis Rackets')->first()->id, 'quantity' => 4],
                    ['equipment_id' => $equipment->where('name', 'Tennis Balls')->first()->id, 'quantity' => 20],
                ]
            ],

            // Denied reservations
            [
                'name' => 'Emma Taylor',
                'email' => '88888888@s.ubaguio.edu',
                'contact_number' => '09890123456',
                'department' => 'School of Arts and Sciences',
                'borrow_date' => Carbon::now()->addDays(1),
                'return_date' => Carbon::now()->addDays(10),
                'reason' => 'Long-term project',
                'additional_details' => 'Research project requiring extended use',
                'status' => 'denied',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Dumbbells')->first()->id, 'quantity' => 5],
                ]
            ],

            // Overdue reservations
            [
                'name' => 'John Smith',
                'email' => '11111111@s.ubaguio.edu',
                'contact_number' => '09123456789',
                'department' => 'School of Teacher Education',
                'borrow_date' => Carbon::now()->subDays(10),
                'return_date' => Carbon::now()->subDays(3),
                'reason' => 'Extended practice session',
                'additional_details' => 'Forgot to return on time',
                'status' => 'overdue',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Basketball Hoop')->first()->id, 'quantity' => 1],
                ]
            ],

            // Cancelled reservations
            [
                'name' => 'Maria Garcia',
                'email' => '22222222@s.ubaguio.edu',
                'contact_number' => '09234567890',
                'department' => 'School of Business',
                'borrow_date' => Carbon::now()->addDays(2),
                'return_date' => Carbon::now()->addDays(5),
                'reason' => 'Event cancelled',
                'additional_details' => 'Tournament was postponed',
                'status' => 'cancelled',
                'equipment_items' => [
                    ['equipment_id' => $equipment->where('name', 'Volleyball Poles')->first()->id, 'quantity' => 2],
                ]
            ],
        ];

        foreach ($reservations as $reservationData) {
            $equipmentItems = $reservationData['equipment_items'];
            unset($reservationData['equipment_items']);

            // Generate reservation code
            $reservationData['reservation_code'] = 'RES-' . strtoupper(str()->random(8));

            // Create the reservation
            $reservation = Reservation::create($reservationData);

            // Create reservation items
            foreach ($equipmentItems as $item) {
                ReservationItem::create([
                    'reservation_id' => $reservation->id,
                    'equipment_id' => $item['equipment_id'],
                    'quantity_requested' => $item['quantity'],
                    'quantity_approved' => $item['quantity'],
                ]);
            }

            // Update equipment availability based on status
            if (in_array($reservation->status, ['approved', 'picked_up', 'overdue'])) {
                foreach ($equipmentItems as $item) {
                    $equipment = Equipment::find($item['equipment_id']);
                    if ($equipment) {
                        $equipment->decrement('quantity_available', $item['quantity']);
                    }
                }
            }
        }
    }
}
