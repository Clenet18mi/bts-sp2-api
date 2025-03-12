<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class ReservationNotificationsSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $reservations = DB::table('reservations')->pluck('id')->toArray();
        $this->totalItems = round(count($reservations) * 3); // 3 times the number of reservations
    }

    protected function seed(): void
    {
        $faker = Faker::create('fr_FR');
        $reservations = DB::table('reservations')->pluck('id')->toArray();

        $notifications = [];
        $batchSize = 500;

        for ($i = 0; $i < $this->totalItems; $i++) {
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
            if (($i + 1) % $batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('reservation_notifications', $notifications);
                $notifications = [];
            }
        }
    }
}
