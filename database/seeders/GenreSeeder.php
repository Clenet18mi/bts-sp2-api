<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenreSeeder extends Seeder
{
    public function run()
    {
        // Parent genres with subgenres
        $genres = [
            // Parent genres
            ['name' => 'Rock', 'description' => 'Rock music genre', 'parent_genre_id' => null],
            ['name' => 'Alternative', 'description' => 'Alternative rock genre', 'parent_genre_id' => null],
            ['name' => 'Hip Hop', 'description' => 'Hip hop music genre', 'parent_genre_id' => null],
            ['name' => 'Electronic', 'description' => 'Electronic music genre', 'parent_genre_id' => null],
            ['name' => 'Pop', 'description' => 'Pop music genre', 'parent_genre_id' => null],
            ['name' => 'Reggae', 'description' => 'Reggae music genre', 'parent_genre_id' => null],
            ['name' => 'K-Pop', 'description' => 'Korean pop music genre', 'parent_genre_id' => null],
            ['name' => 'R&B', 'description' => 'R&B music genre', 'parent_genre_id' => null],
            ['name' => 'Progressive Rock', 'description' => 'Progressive rock music genre', 'parent_genre_id' => null],
            ['name' => 'Metal', 'description' => 'Metal music genre', 'parent_genre_id' => null],
            ['name' => 'Hard Rock', 'description' => 'Hard rock music genre', 'parent_genre_id' => null],
            ['name' => 'Glam Rock', 'description' => 'Glam rock music genre', 'parent_genre_id' => null],
            ['name' => 'Art Rock', 'description' => 'Art rock music genre', 'parent_genre_id' => null],
            ['name' => 'Disco', 'description' => 'Disco music genre', 'parent_genre_id' => null],

            // Subgenres
            ['name' => 'Classic Rock', 'description' => 'Classic rock music genre', 'parent_genre_id' => 1],  // Parent: Rock
            ['name' => 'Punk Rock', 'description' => 'Punk rock music genre', 'parent_genre_id' => 1],  // Parent: Rock
            ['name' => 'Post-punk', 'description' => 'Post-punk music genre', 'parent_genre_id' => 2],  // Parent: Alternative
            ['name' => 'Trap', 'description' => 'Trap music genre', 'parent_genre_id' => 3],  // Parent: Hip Hop
            ['name' => 'Techno', 'description' => 'Techno music genre', 'parent_genre_id' => 4],  // Parent: Electronic
            ['name' => 'Synthwave', 'description' => 'Synthwave music genre', 'parent_genre_id' => 4],  // Parent: Electronic
            ['name' => 'J-Pop', 'description' => 'Japanese pop music genre', 'parent_genre_id' => 7],  // Parent: K-Pop
            ['name' => 'Contemporary R&B', 'description' => 'Contemporary R&B genre', 'parent_genre_id' => 8],  // Parent: R&B
            ['name' => 'Death Metal', 'description' => 'Death metal music genre', 'parent_genre_id' => 10],  // Parent: Metal
            ['name' => 'Black Metal', 'description' => 'Black metal music genre', 'parent_genre_id' => 10],  // Parent: Metal
        ];

        // Insert genres using Eloquent model
        try {
            // Use transaction for consistency and performance
            DB::transaction(function () use ($genres) {
                foreach ($genres as $genre) {
                    Genre::create($genre);  // This will take care of inserting data into the genres table
                }
            });
        } catch (\Exception $e) {
            Log::error('Error inserting genres: ' . $e->getMessage());
        }
    }
}
