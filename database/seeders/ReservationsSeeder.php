<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationsSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing vinyls and users
        $vinyls = DB::table('vinyls')->pluck('id');
        $users = DB::table('users')->pluck('id');

        $reservations = [
            [
                'user_id' => $users->random(),
                'vinyl_id' => $vinyls->random(),
                'reservation_date' => Carbon::now(),
                'expiration_date' => Carbon::now()->addDays(7),
                'priority' => 1,
                'status' => 'pending',
                'notes' => 'First reservation request',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => $users->random(),
                'vinyl_id' => $vinyls->random(),
                'reservation_date' => Carbon::now(),
                'expiration_date' => Carbon::now()->addDays(5),
                'priority' => 2,
                'status' => 'active',
                'notes' => 'High priority reservation',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('reservations')->insert($reservations);
    }
}
