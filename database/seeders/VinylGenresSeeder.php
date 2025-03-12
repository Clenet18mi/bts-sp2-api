<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

class VinylGenresSeeder extends SeederTemplate
{
    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id')->toArray();
        $this->totalItems = count($vinylIds); // One genre per vinyl
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $vinylIds = DB::table('vinyls')->pluck('id')->toArray();
        $genreIds = DB::table('genres')->pluck('id')->toArray();
        $vinylGenres = [];

        foreach ($vinylIds as $vinylId) {
            $vinylGenres[] = [
                'vinyl_id' => $vinylId,
                'genre_id' => $genreIds[array_rand($genreIds)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Use the batchInsert method from the template
        $this->batchInsert('vinyl_genres', $vinylGenres, 500);
    }
}
