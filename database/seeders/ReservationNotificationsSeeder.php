<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationNotificationsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('reservation_notifications')->truncate();

        // Get existing reservations
        $reservations = DB::table('reservations')->pluck('id');

        $notifications = [
            [
                'reservation_id' => $reservations->random(),
                'type' => 'reservation_created',
                'sent_at' => Carbon::now(),
                'status' => 'sent',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'reservation_id' => $reservations->random(),
                'type' => 'reservation_reminder',
                'sent_at' => Carbon::now(),
                'status' => 'sent',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('reservation_notifications')->insert($notifications);
    }
}

