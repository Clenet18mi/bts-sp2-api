<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VinylGenresSeeder extends Seeder
{
    public function run()
    {
        $vinylGenres = [
            ['vinyl_id' => 1, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 2, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 3, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 3, 'genre_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 4, 'genre_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 5, 'genre_id' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 6, 'genre_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 6, 'genre_id' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 7, 'genre_id' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 8, 'genre_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 8, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 9, 'genre_id' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 9, 'genre_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 10, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 10, 'genre_id' => 9, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 11, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 12, 'genre_id' => 10, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 13, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 13, 'genre_id' => 11, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 14, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 14, 'genre_id' => 11, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 15, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 15, 'genre_id' => 12, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 16, 'genre_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 16, 'genre_id' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 17, 'genre_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 17, 'genre_id' => 13, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 18, 'genre_id' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 18, 'genre_id' => 14, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 19, 'genre_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 19, 'genre_id' => 8, 'created_at' => now(), 'updated_at' => now()],
            ['vinyl_id' => 20, 'genre_id' => 5, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('vinyl_genres')->insert($vinylGenres);
    }
}
