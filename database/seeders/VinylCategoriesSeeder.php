<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class VinylCategoriesSeeder extends SeederTemplate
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
        $categoryIds = DB::table('categories')->pluck('id');

        if ($vinylIds->isEmpty()) {
            $this->command->warn('Aucun vinyle trouvé. Veuillez d\'abord peupler la table des vinyls.');
            return;
        }

        if ($categoryIds->isEmpty()) {
            $this->command->warn('Aucune catégorie trouvée. Veuillez d\'abord peupler la table des catégories.');
            return;
        }

        // Calculate total items based on vinyls and their random category count
        $this->totalItems = 0;
        foreach ($vinylIds as $vinylId) {
            $this->totalItems += $this->faker->numberBetween(1, 3);
        }
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id');
        $categoryIds = DB::table('categories')->pluck('id');
        $vinylCategories = [];
        $uniqueAssociations = [];

        foreach ($vinylIds as $vinylId) {
            // Each vinyl can have 1-3 categories
            $categoryCount = $this->faker->numberBetween(1, 3);
            $selectedCategories = $this->faker->randomElements($categoryIds, $categoryCount);

            foreach ($selectedCategories as $categoryId) {
                $key = $vinylId . '-' . $categoryId;

                if (!isset($uniqueAssociations[$key])) {
                    $vinylCategories[] = [
                        'vinyl_id' => $vinylId,
                        'category_id' => $categoryId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $uniqueAssociations[$key] = true;
                }
            }
        }

        // Use the batchInsert method from the template
        $this->batchInsert('vinyl_categories', $vinylCategories, 100);
    }
}
