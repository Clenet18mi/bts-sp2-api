<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationsSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id')->toArray();
        $this->totalItems = round(count($vinylIds) * 0.65); // 65% of the vinyl count
    }

    protected function seed(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        $reservations = [];
        $batchSize = 500;

        for ($i = 0; $i < $this->totalItems; $i++) {
            $reservationsDate = Carbon::now()->addDays(rand(0, 365));
            $reservations[] = [
                'user_id' => $userIds[array_rand($userIds)],
                'vinyl_id' => $vinylIds[array_rand($vinylIds)],
                'reservation_date' => $reservationsDate,
                'expiration_date' => $reservationsDate->addDays(rand(5, 10)),
                'priority' => $i === 0 ? 1 : 2,
                'status' => $i === 0 ? 'pending' : 'active',
                'notes' => $i === 0 ? 'First reservation request' : 'High priority reservation',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('reservations', $reservations); // Using batchInsert
                $reservations = []; // Reset the array for the next batch
            }
        }
    }
}
