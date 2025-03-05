<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlaylistsSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->pluck('id');

        $playlists = [
            [
                'user_id' => $users->random(),
                'name' => 'Classic Rock Favorites',
                'description' => 'A collection of timeless rock hits',
                'is_public' => true,
                'sort_order' => 1,
                'is_favorite' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => $users->random(),
                'name' => 'Jazz Night',
                'description' => 'Smooth jazz for relaxing evenings',
                'is_public' => false,
                'sort_order' => 2,
                'is_favorite' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => $users->random(),
                'name' => 'Indie Discoveries',
                'description' => 'Emerging indie artists and hidden gems',
                'is_public' => true,
                'sort_order' => 3,
                'is_favorite' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('playlists')->insert($playlists);
    }
}
