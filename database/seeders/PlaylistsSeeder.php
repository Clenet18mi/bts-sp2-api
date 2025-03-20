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
        $this->totalItems = intval(round(count($userIds)));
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
                'name' => 'Liste des souhaits',
                'description' => 'Une collection contenant la liste des souhaits',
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
