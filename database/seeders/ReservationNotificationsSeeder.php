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
        $this->totalItems = round(count($reservations) * 0.75);
    }

    protected function seed(): void
    {
        $faker = Faker::create('fr_FR');
        $reservations = DB::table('reservations')->pluck('id')->toArray();
        $notifications = [];
        $batchSize = 250;
        $now = Carbon::now()->timezone('UTC');

        // Set the max date to the current date to avoid future dates
        // Additionally, use a reference date to ensure we don't generate dates in the future
        $maxDate = Carbon::now()->subDay(); // Use yesterday as the max date to be extra safe

        for ($i = 0; $i < $this->totalItems; $i++) {
            // Generate a date between 1 year ago and yesterday
            $sentAt = Carbon::parse($faker->dateTimeBetween('-1 year', $maxDate))
                ->timezone('UTC')
                ->toDateTimeString();

            $notifications[] = [
                'reservation_id' => $reservations[array_rand($reservations)],
                'type' => $faker->randomElement(['reservation_created', 'reservation_reminder']),
                'sent_at' => $sentAt,
                'status' => $faker->randomElement(['sent', 'pending', 'failed']),
                'message' => $faker->sentence(),
                'created_at' => $now->toDateTimeString(),
                'updated_at' => $now->toDateTimeString(),
            ];

            if (($i + 1) % $batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('reservation_notifications', $notifications);
                $notifications = [];
            }
        }
    }
}
