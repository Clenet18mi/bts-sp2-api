<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VinylGenresSeeder extends Seeder
{
    public function run()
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

        $batchSize = 500;
        foreach (array_chunk($vinylGenres, $batchSize) as $batch) {
            DB::table('vinyl_genres')->insert($batch);
        }
    }
}
