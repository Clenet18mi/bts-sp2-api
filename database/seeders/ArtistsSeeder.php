<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class ArtistsSeeder extends SeederTemplate
{
    /**
     * Total artists to create
     */
    protected int $artistCount = 350;

    /**
     * Faker instance
     */
    protected $faker;

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $this->faker = Faker::create();

        // We're creating artists and their aliases, so the total is the artist count plus the aliases
        $this->totalItems = $this->artistCount * 2; // Assuming aliases for each artist
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        // Create artist records in batches
        for ($i = 0; $i < $this->artistCount; $i += $this->batchSize) {
            $artists = [];
            $currentBatchSize = min($this->batchSize, $this->artistCount - $i);

            for ($j = 0; $j < $currentBatchSize; $j++) {
                $artists[] = [
                    'name' => $this->faker->company,
                    'formed_date' => $this->faker->date('Y-m-d', '1980-01-01'),
                    'disbanded_date' => $this->faker->optional()->date('Y-m-d'),
                    'origin' => $this->faker->city . ', ' . $this->faker->country,
                    'biography' => $this->faker->paragraph,
                    'website' => $this->faker->url,
                    'image_url' => $this->faker->imageUrl(640, 480, 'business'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Use direct DB insertion for batch
            DB::table('artists')->insert($artists);

            // Update progress
            $this->advanceProgress($currentBatchSize);
        }

        // Create artist aliases
        $artistIds = DB::table('artists')->pluck('id')->toArray();
        $aliases = [];

        foreach ($artistIds as $artistId) {
            $aliases[] = [
                'artist_id' => $artistId,
                'alias_name' => $this->faker->word,
                'context' => $this->faker->sentence,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Insert in batches to avoid memory issues
            if (count($aliases) >= $this->batchSize) {
                $this->batchInsert('artist_aliases', $aliases);
            }
        }

        // Insert any remaining aliases
        if (!empty($aliases)) {
            $this->batchInsert('artist_aliases', $aliases);
        }
    }
}
