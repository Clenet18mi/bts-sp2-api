<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PlaylistsSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = DB::table('users')->pluck('id')->toArray();

        $playlists = [];
        $playlistsCount = round(count($userIds)*0.7);

        for ($i = 0; $i < $playlistsCount; $i++) {
            $playlists[] = [
                'user_id' => $userIds[array_rand($userIds)],
                'name' => $i === 0 ? 'Favoris Rock Classique' : ($i === 1 ? 'Soirée Jazz' : 'Découvertes Indie'),
                'description' => $i === 0 ? 'Une collection de classiques du rock intemporels' : ($i === 1 ? 'Jazz doux pour des soirées relaxantes' : 'Artistes indie émergents et pépites cachées'),
                'is_public' => $i % 2 === 0,
                'sort_order' => $i + 1,
                'is_favorite' => $i === 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
        }

        DB::table('playlists')->insert($playlists);
    }
}
