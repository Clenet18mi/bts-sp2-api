<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenresSeeder extends SeederTemplate
{
    /**
     * Total genres to create
     */
    protected int $mainGenreCount = 13; // 13 parent genres
    protected int $subGenreCount = 10;  // 10 sub-genres

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $this->totalItems = $this->mainGenreCount + $this->subGenreCount; // Total = main genres + sub-genres
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $genres = [
            // Genres parents
            ['name' => 'Rock', 'description' => 'Genre musical rock', 'parent_genre_id' => null],
            ['name' => 'Alternative', 'description' => 'Genre musical rock alternatif', 'parent_genre_id' => null],
            ['name' => 'Hip Hop', 'description' => 'Genre musical hip hop', 'parent_genre_id' => null],
            ['name' => 'Electronic', 'description' => 'Genre musical électronique', 'parent_genre_id' => null],
            ['name' => 'Pop', 'description' => 'Genre musical pop', 'parent_genre_id' => null],
            ['name' => 'Reggae', 'description' => 'Genre musical reggae', 'parent_genre_id' => null],
            ['name' => 'K-Pop', 'description' => 'Genre musical pop coréen', 'parent_genre_id' => null],
            ['name' => 'R&B', 'description' => 'Genre musical R&B', 'parent_genre_id' => null],
            ['name' => 'Progressive Rock', 'description' => 'Genre musical rock progressif', 'parent_genre_id' => null],
            ['name' => 'Metal', 'description' => 'Genre musical métal', 'parent_genre_id' => null],
            ['name' => 'Hard Rock', 'description' => 'Genre musical hard rock', 'parent_genre_id' => null],
            ['name' => 'Glam Rock', 'description' => 'Genre musical glam rock', 'parent_genre_id' => null],
            ['name' => 'Art Rock', 'description' => 'Genre musical art rock', 'parent_genre_id' => null],
            ['name' => 'Disco', 'description' => 'Genre musical disco', 'parent_genre_id' => null],

            // Sub-genres
            ['name' => 'Classic Rock', 'description' => 'Genre musical classic rock', 'parent_genre_id' => 1],  // Parent : Rock
            ['name' => 'Punk Rock', 'description' => 'Genre musical punk rock', 'parent_genre_id' => 1],  // Parent : Rock
            ['name' => 'Post-punk', 'description' => 'Genre musical post-punk', 'parent_genre_id' => 2],  // Parent : Alternative
            ['name' => 'Trap', 'description' => 'Genre musical trap', 'parent_genre_id' => 3],  // Parent : Hip Hop
            ['name' => 'Techno', 'description' => 'Genre musical techno', 'parent_genre_id' => 4],  // Parent : Electronic
            ['name' => 'Synthwave', 'description' => 'Genre musical synthwave', 'parent_genre_id' => 4],  // Parent : Electronic
            ['name' => 'J-Pop', 'description' => 'Genre musical pop japonaise', 'parent_genre_id' => 7],  // Parent : K-Pop
            ['name' => 'Contemporary R&B', 'description' => 'Genre musical R&B contemporain', 'parent_genre_id' => 8],  // Parent : R&B
            ['name' => 'Death Metal', 'description' => 'Genre musical death metal', 'parent_genre_id' => 10],  // Parent : Metal
            ['name' => 'Black Metal', 'description' => 'Genre musical black metal', 'parent_genre_id' => 10],  // Parent : Metal
        ];

        // Insert genres in batches
        $genreInserts = [];
        foreach ($genres as $genre) {
            $genreInserts[] = [
                'name' => $genre['name'],
                'description' => $genre['description'],
                'parent_genre_id' => $genre['parent_genre_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Insert main genres in batches
        foreach (array_chunk($genreInserts, $this->batchSize) as $chunk) {
            DB::table('genres')->insert($chunk);
            $this->advanceProgress(count($chunk)); // Track progress
        }
    }
}
