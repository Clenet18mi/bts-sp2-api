<?php

namespace Database\Seeders;

use App\Enums\Tag;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class VinylTagsSeeder extends SeederTemplate
{
    /**
     * Total records to create
     */
    protected int $totalItems = 0;

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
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

        // Set the total records count (based on vinyls and tags)
        $this->totalItems = count($vinylIds) * 5; // Assuming average 5 tags per vinyl
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id');
        $tagIds = DB::table('tags')->pluck('id');

        $faker = Faker::create('fr_FR');
        $vinylTags = [];
        $uniqueTagAssociations = [];

        foreach ($vinylIds as $vinylId) {
            $tagCount = $faker->numberBetween(0, 5);
            $selectedTags = $faker->randomElements($tagIds, $tagCount);

            foreach ($selectedTags as $tagId) {
                $key = $vinylId . '-' . $tagId;
                if (!isset($uniqueTagAssociations[$key])) {
                    $vinylTags[] = [
                        'vinyl_id' => $vinylId,
                        'tag_id' => $tagId,
                        'tag_type' => Tag::VINYL,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    $uniqueTagAssociations[$key] = true;
                }
            }
        }

        // Insert the data in chunks
        foreach (array_chunk($vinylTags, $this->batchSize) as $chunk) {
            DB::table('vinyl_tags')->insert($chunk);
            $this->advanceProgress(count($chunk)); // Track progress after each batch
        }
    }
}
