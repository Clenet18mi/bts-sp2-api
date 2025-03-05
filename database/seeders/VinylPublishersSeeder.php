<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class VinylPublishersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have vinyls and publishers to reference
        $vinylIds = DB::table('vinyls')->pluck('id');
        $publisherIds = DB::table('publishers')->pluck('id');

        if ($vinylIds->isEmpty()) {
            $this->command->warn('Aucun vinyle trouvé. Veuillez d\'abord peupler la table des vinyls.');
            return;
        }

        if ($publisherIds->isEmpty()) {
            $this->command->warn('Aucun éditeur trouvé. Veuillez d\'abord peupler la table des éditeurs.');
            return;
        }

        $faker = Faker::create('fr_FR');

        $vinylPublishers = [];
        $uniqueAssociations = [];

        foreach ($vinylIds as $vinylId) {
            // Each vinyl can have 1-2 publishers
            $publisherCount = $faker->numberBetween(1, 2);
            $selectedPublishers = $faker->randomElements($publisherIds, $publisherCount);

            foreach ($selectedPublishers as $publisherId) {
                $key = $vinylId . '-' . $publisherId;

                if (!isset($uniqueAssociations[$key])) {
                    $vinylPublishers[] = [
                        'vinyl_id' => $vinylId,
                        'publisher_id' => $publisherId,
                        'publishing_date' => $faker->optional(0.8)->dateTimeBetween('-50 years', 'now') ? $faker->dateTimeBetween('-50 years', 'now')->format('Y-m-d') : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $uniqueAssociations[$key] = true;
                }
            }
        }

        // Insert in chunks
        foreach (array_chunk($vinylPublishers, 100) as $chunk) {
            DB::table('vinyl_publishers')->insert($chunk);
        }
    }
}
