<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class VinylCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have vinyls and categories to reference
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

        $faker = Faker::create('fr_FR');

        $vinylCategories = [];
        $uniqueAssociations = [];

        foreach ($vinylIds as $vinylId) {
            // Each vinyl can have 2-4 categories
            $categoryCount = $faker->numberBetween(2, 4);
            $selectedCategories = $faker->randomElements($categoryIds, $categoryCount);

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

        // Insert in chunks
        foreach (array_chunk($vinylCategories, 100) as $chunk) {
            DB::table('vinyl_categories')->insert($chunk);
        }
    }
}
