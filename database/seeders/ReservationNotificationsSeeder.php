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

        $reservations = DB::table('reservations')->pluck('id')->toArray();

        $notifications = [];
        $notificationsCount = round(count($reservations) * 3);
        $batchSize = 500;

        for ($i = 0; $i < $notificationsCount; $i++) {
            $notifications[] = [
                'reservation_id' => $reservations[array_rand($reservations)],
                'type' => $faker->randomElement(['reservation_created', 'reservation_reminder']),
                'sent_at' => $faker->dateTimeThisYear(),
                'status' => $faker->randomElement(['sent', 'pending', 'failed']),
                'message' => $faker->sentence(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $batchSize === 0 || $i === $notificationsCount - 1) {
                DB::table('reservation_notifications')->insert($notifications);
                $notifications = [];
            }
        }
    }
}
