<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenreSeeder extends Seeder
{
    public function run()
    {
        $genres = [
            ['name' => 'Rock', 'description' => 'Rock music genre'],
            ['name' => 'Alternative', 'description' => 'Alternative rock genre'],
            ['name' => 'Hip Hop', 'description' => 'Hip hop music genre'],
            ['name' => 'Electronic', 'description' => 'Electronic music genre'],
            ['name' => 'Pop', 'description' => 'Pop music genre'],
            ['name' => 'Reggae', 'description' => 'Reggae music genre'],
            ['name' => 'K-Pop', 'description' => 'Korean pop music genre'],
            ['name' => 'R&B', 'description' => 'R&B music genre'],
            ['name' => 'Progressive Rock', 'description' => 'Progressive rock music genre'],
            ['name' => 'Metal', 'description' => 'Metal music genre'],
            ['name' => 'Hard Rock', 'description' => 'Hard rock music genre'],
            ['name' => 'Glam Rock', 'description' => 'Glam rock music genre'],
            ['name' => 'Art Rock', 'description' => 'Art rock music genre'],
            ['name' => 'Disco', 'description' => 'Disco music genre'],
        ];

        DB::table('genres')->insert($genres);
    }
}
