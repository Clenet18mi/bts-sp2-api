<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class UserChallengeProgressesSeeder extends SeederTemplate
{
    /**
     * Faker instance
     */
    protected $faker;

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $this->faker = Faker::create('fr_FR');
        $users = DB::table('users')->pluck('id');
        $this->totalItems = round(count($users)); // One progress per user
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $users = DB::table('users')->pluck('id');
        $challenges = DB::table('music_challenges')->pluck('id');
        $progresses = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $isCompleted = $this->faker->boolean();

            $progressValue = $isCompleted ? $this->faker->numberBetween(10, 100) : $this->faker->numberBetween(1, 9);
            $earnedPoints = $isCompleted ? $this->faker->numberBetween(50, 200) : 0;

            $progresses[] = [
                'user_id' => $users->random(),
                'challenge_id' => $challenges->random(),
                'progress_value' => $progressValue,
                'is_completed' => $isCompleted,
                'completed_at' => $isCompleted ? Carbon::now() : null,
                'earned_points' => $earnedPoints,
                'badge_awarded' => $isCompleted ? $this->faker->boolean() : false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                DB::table('user_challenge_progresses')->insert($progresses);
                $progresses = [];
                $this->advanceProgress(count($progresses));
            }
        }
    }
}
