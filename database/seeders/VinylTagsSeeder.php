<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class VinylTagsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have vinyls and tags to reference
        $vinylIds = DB::table('vinyls')->pluck('id');
        $tagIds = DB::table('tags')->pluck('id');

        if ($vinylIds->isEmpty()) {
            $this->command->warn('Aucun vinyle trouvé. Veuillez d\'abord peupler la table des vinyls.');
            return;
        }

        if ($tagIds->isEmpty()) {
            $this->command->warn('Aucun tag trouvé. Veuillez d\'abord peupler la table des tags.');
            return;
        }

        $faker = Faker::create('fr_FR');

        $vinylTags = [];
        $uniqueTagAssociations = [];

        // Generate tag associations
        foreach ($vinylIds as $vinylId) {
            // Randomly decide how many tags to associate with each vinyl (0-5)
            $tagCount = $faker->numberBetween(0, 5);

            // Randomly select unique tags
            $selectedTags = $faker->randomElements($tagIds, $tagCount);

            foreach ($selectedTags as $tagId) {
                // Ensure unique combinations
                $key = $vinylId . '-' . $tagId;
                if (!isset($uniqueTagAssociations[$key])) {
                    $vinylTags[] = [
                        'vinyl_id' => $vinylId,
                        'tag_id' => $tagId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $uniqueTagAssociations[$key] = true;
                }
            }
        }

        // Insert the data in chunks to avoid memory issues
        foreach (array_chunk($vinylTags, 100) as $chunk) {
            DB::table('vinyl_tags')->insert($chunk);
        }
    }
}
