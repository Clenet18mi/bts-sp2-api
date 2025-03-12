<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class ReviewsSeeder extends SeederTemplate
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
        $vinylIds = DB::table('vinyls')->pluck('id')->toArray();
        $this->totalItems = round(count($vinylIds) * 13); // 13 times the number of vinyls
        $this->faker = Faker::create();
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        // Create reviews in batches
        for ($i = 0; $i < $this->totalItems; $i += $this->batchSize) {
            $reviews = [];
            $currentBatchSize = min($this->batchSize, $this->totalItems - $i);

            for ($j = 0; $j < $currentBatchSize; $j++) {
                $reviews[] = [
                    'vinyl_id' => $vinylIds[array_rand($vinylIds)],
                    'user_id' => $userIds[array_rand($userIds)],
                    'rating' => $this->faker->numberBetween(1, 5),
                    'content' => $this->faker->paragraph(),
                    'is_approved' => $this->faker->boolean(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Insert in batches to avoid memory issues
            DB::table('reviews')->insert($reviews);

            // Update progress
            $this->advanceProgress($currentBatchSize);
        }
    }
}
