<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PlaylistsSeeder extends SeederTemplate
{
    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $userIds = DB::table('users')->pluck('id')->toArray();
        $this->totalItems = intval(round(count($userIds) * 0.7));
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $userIds = DB::table('users')->pluck('id')->toArray();
        $playlists = [];
        $playlistsCount = $this->totalItems;

        for ($i = 0; $i < $playlistsCount; $i++) {
            $playlists[] = [
                'user_id' => $userIds[array_rand($userIds)],
                'name' => $i === 0 ? 'Favoris Rock Classique' : ($i === 1 ? 'Soirée Jazz' : 'Découvertes Indie'),
                'description' => $i === 0 ? 'Une collection de classiques du rock intemporels' : ($i === 1 ? 'Jazz doux pour des soirées relaxantes' : 'Artistes indie émergents et pépites cachées'),
                'is_public' => $i % 2 === 0,
                'sort_order' => $i + 1,
                'is_favorite' => $i === 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $this->batchSize === 0 || $i === $playlistsCount - 1) {
                $this->batchInsert('playlists', $playlists);
            }
        }
    }
}
