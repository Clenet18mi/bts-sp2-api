<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class VinylPublishersSeeder extends SeederTemplate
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

        // Calculate total items based on vinyls and their random publisher count
        $this->totalItems = 0;
        foreach ($vinylIds as $vinylId) {
            $this->totalItems += $this->faker->numberBetween(1, 2);
        }
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id');
        $publisherIds = DB::table('publishers')->pluck('id');
        $vinylPublishers = [];
        $uniqueAssociations = [];

        foreach ($vinylIds as $vinylId) {
            // Each vinyl can have 1-2 publishers
            $publisherCount = $this->faker->numberBetween(1, 2);
            $selectedPublishers = $this->faker->randomElements($publisherIds, $publisherCount);

            foreach ($selectedPublishers as $publisherId) {
                $key = $vinylId . '-' . $publisherId;

                if (!isset($uniqueAssociations[$key])) {
                    $vinylPublishers[] = [
                        'vinyl_id' => $vinylId,
                        'publisher_id' => $publisherId,
                        'publishing_date' => $this->faker->optional(0.8)->dateTimeBetween('-50 years', 'now') ? $this->faker->dateTimeBetween('-50 years', 'now')->format('Y-m-d') : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $uniqueAssociations[$key] = true;
                }
            }
        }

        // Use the batchInsert method from the template
        $this->batchInsert('vinyl_publishers', $vinylPublishers, 100);
    }
}
