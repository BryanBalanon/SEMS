<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Reservation;

class MarkOverdueReservations extends Command
{
    protected $signature = 'reservations:mark-overdue';
    protected $description = 'Mark picked_up reservations past return_date as overdue and notify';

    public function handle(): int
    {
        $count = Reservation::where('status', 'picked_up')
            ->where('return_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);

        $this->info("Marked {$count} reservations as overdue.");
        return Command::SUCCESS;
    }
}


