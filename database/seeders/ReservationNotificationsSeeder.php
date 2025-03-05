<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class ReservationNotificationsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        $reservations = DB::table('reservations')->pluck('id');

        $notifications = [];
        $notificationsCount = round(count($reservations)*0.2);

        for ($i = 0; $i < 10; $i++) {
            $notifications[] = [
                'reservation_id' => $reservations->random(),
                'type' => $faker->randomElement(['reservation_created', 'reservation_reminder']),
                'sent_at' => $faker->dateTimeThisYear(),
                'status' => $faker->randomElement(['sent', 'pending', 'failed']),
                'message' => $faker->sentence(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('reservation_notifications')->insert($notifications);
    }
}
