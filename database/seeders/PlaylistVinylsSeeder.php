<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlaylistVinylsSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $playlists = DB::table('playlists')->pluck('id')->toArray();
        $calculatedValue = intval(round(count($playlists) * 0.2));
        $this->totalItems = $calculatedValue == 0 ? 200 : $calculatedValue;
    }

    protected function seed(): void
    {
        $playlists = DB::table('playlists')->pluck('id')->toArray();
        $vinyls = DB::table('vinyls')->pluck('id')->toArray();

        $playlistVinyls = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $playlistVinyls[] = [
                'playlist_id' => $playlists[array_rand($playlists)],
                'vinyl_id' => $vinyls[array_rand($vinyls)],
                'order' => $i + 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('playlist_vinyls', $playlistVinyls);
                $playlistVinyls = [];
            }
        }
    }
}
