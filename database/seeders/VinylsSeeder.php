<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class VinylsSeeder extends SeederTemplate
{
    /**
     * Total vinyl records to create
     */
    protected int $vinylCount;

    /**
     * Faker instance
     */
    protected $faker;

    private function getVinylCount() : int
    {
        $env = config('app.env_seed');

        switch ($env) {
            case 'light':
                return 1000;
            case 'full':
                return 50000;
            default:
                throw new \RuntimeException("Unsupported environment: {$env}");
        }
    }

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $this->vinylCount = $this->getVinylCount();

        $this->faker = Faker::create();

        // We're creating vinyls and then their artist relationships,
        // so the total is the vinyl count plus the vinyl-artist relations
        $this->totalItems = $this->vinylCount * 2;
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        // Create vinyl records in batches
        for ($i = 0; $i < $this->vinylCount; $i += $this->batchSize) {
            $vinyls = [];
            $currentBatchSize = min($this->batchSize, $this->vinylCount - $i);

            for ($j = 0; $j < $currentBatchSize; $j++) {
                $vinyls[] = [
                    'catalog_number' => $this->faker->regexify('[A-Z0-9]{3}-[A-Z0-9]{4}-[A-Z0-9]{3}-[A-Z0-9]{1}'),
                    'title' => $this->faker->word . ' ' . $this->faker->word,
                    'album' => $this->faker->word . ' ' . $this->faker->word,
                    'description' => $this->faker->sentence(15),
                    'release_date' => $this->faker->date(),
                    'edition' => $this->faker->randomElement(['Première Pression UK', 'Sortie Originale US', 'Réédition']),
                    'format' => $this->faker->randomElement(['LP, 33 RPM', 'LP, 45 RPM', 'EP']),
                    'duration_minutes' => $this->faker->numberBetween(30, 80),
                    'dimensions' => '12" × 12"',
                    'weight' => $this->faker->randomFloat(2, 150, 300),
                    'cover_condition' => $this->faker->randomElement(['VG+', 'NM', 'VG', 'M']),
                    'track_list' => $this->generateTrackList($this->faker),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Use direct DB insertion for batch
            DB::table('vinyls')->insert($vinyls);

            // Update progress
            $this->advanceProgress($currentBatchSize);
        }

        // Create vinyl-artist relationships
        $vinylIds = DB::table('vinyls')->pluck('id')->toArray();
        $artistIds = DB::table('artists')->pluck('id')->toArray();
        $vinylArtists = [];

        foreach ($vinylIds as $vinylId) {
            $vinylArtists[] = [
                'vinyl_id' => $vinylId,
                'artist_id' => $artistIds[array_rand($artistIds)],
                'role' => 'Artiste Principal',
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Insert in batches to avoid memory issues
            if (count($vinylArtists) >= $this->batchSize) {
                $this->batchInsert('vinyl_artists', $vinylArtists);
            }
        }

        // Insert any remaining vinyl artists
        if (!empty($vinylArtists)) {
            $this->batchInsert('vinyl_artists', $vinylArtists);
        }
    }

    /**
     * Generate a sample track list for a vinyl.
     *
     * @param \Faker\Generator $faker
     * @return string
     */
    private function generateTrackList($faker): string
    {
        $trackList = "Side A:\n";
        for ($i = 1; $i <= 6; $i++) {
            $trackList .= $i . '. ' . $faker->sentence(3) . "\n";
        }
        $trackList .= "\nSide B:\n";
        for ($i = 7; $i <= 12; $i++) {
            $trackList .= $i . '. ' . $faker->sentence(3) . "\n";
        }
        return $trackList;
    }
}
