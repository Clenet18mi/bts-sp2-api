<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlaylistVinylsSeeder extends Seeder
{
    public function run(): void
    {
        $playlists = DB::table('playlists')->pluck('id')->toArray();
        $vinyls = DB::table('vinyls')->pluck('id')->toArray();

        $playlistVinyls = [];
        $playlistVinylsCount = round(count($vinyls) * 0.1);
        $batchSize = 200;

        for ($i = 0; $i < $playlistVinylsCount; $i++) {
            $playlistVinyls[] = [
                'playlist_id' => $playlists[array_rand($playlists)],
                'vinyl_id' => $vinyls[array_rand($vinyls)],
                'order' => $i + 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $batchSize === 0 || $i === $playlistVinylsCount - 1) {
                DB::table('playlist_vinyls')->insert($playlistVinyls);
                $playlistVinyls = [];
            }
        }
    }
}
