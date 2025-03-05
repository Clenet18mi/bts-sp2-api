<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlaylistVinylsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('playlist_vinyls')->truncate();

        // Get existing playlists and vinyls
        $playlists = DB::table('playlists')->pluck('id');
        $vinyls = DB::table('vinyls')->pluck('id');

        $playlistVinyls = [
            [
                'playlist_id' => $playlists->random(),
                'vinyl_id' => $vinyls->random(),
                'order' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'playlist_id' => $playlists->random(),
                'vinyl_id' => $vinyls->random(),
                'order' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('playlist_vinyls')->insert($playlistVinyls);
    }
}
