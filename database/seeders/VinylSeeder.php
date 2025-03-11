<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class VinylSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $vinylCount = 50000;
        $batchSize = 500;

        for ($i = 0; $i < $vinylCount; $i += $batchSize) {
            $vinyls = [];
            for ($j = 0; $j < $batchSize; $j++) {
                $vinyls[] = [
                    'catalog_number' => $faker->regexify('[A-Z0-9]{3}-[A-Z0-9]{4}-[A-Z0-9]{3}-[A-Z0-9]{1}'),
                    'title' => $faker->word . ' ' . $faker->word,
                    'album' => $faker->word . ' ' . $faker->word,
                    'description' => $faker->sentence(15),
                    'release_date' => $faker->date(),
                    'edition' => $faker->randomElement(['Première Pression UK', 'Sortie Originale US', 'Réédition']),
                    'format' => $faker->randomElement(['LP, 33 RPM', 'LP, 45 RPM', 'EP']),
                    'duration_minutes' => $faker->numberBetween(30, 80),
                    'dimensions' => '12" × 12"',
                    'weight' => $faker->randomFloat(2, 150, 300),
                    'cover_condition' => $faker->randomElement(['VG+', 'NM', 'VG', 'M']),
                    'track_list' => $this->generateTrackList($faker),
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('vinyls')->insert($vinyls);
        }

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
        }

        foreach (array_chunk($vinylArtists, $batchSize) as $batch) {
            DB::table('vinyl_artists')->insert($batch);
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
