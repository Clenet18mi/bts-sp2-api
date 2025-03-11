<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationsSeeder extends Seeder
{
    public function run(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        $reservations = [];
        $reservationsCount = round(count($vinylIds) * 0.65);
        $batchSize = 500;

        for ($i = 0; $i < $reservationsCount; $i++) {
            $reservations[] = [
                'user_id' => $userIds[array_rand($userIds)],
                'vinyl_id' => $vinylIds[array_rand($vinylIds)],
                'reservation_date' => Carbon::now(),
                'expiration_date' => Carbon::now()->addDays(rand(5, 10)),
                'priority' => $i === 0 ? 1 : 2,
                'status' => $i === 0 ? 'pending' : 'active',
                'notes' => $i === 0 ? 'First reservation request' : 'High priority reservation',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $batchSize === 0 || $i === $reservationsCount - 1) {
                DB::table('reservations')->insert($reservations);
                $reservations = [];
            }
        }
    }
}
