<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VinylGenresSeeder extends Seeder
{
    public function run()
    {
        $vinylGenres = [
            //['vinyl_id' => 20, 'genre_id' => 5, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('vinyl_genres')->insert($vinylGenres);
    }
}
