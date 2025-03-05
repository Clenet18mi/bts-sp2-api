<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MusicChallengesSeeder extends Seeder
{
    public function run(): void
    {
        $challenges = [
            [
                'name' => 'Vinyl Exploration Challenge',
                'description' => 'Listen to 10 different vinyl genres this month',
                'start_date' => Carbon::now()->startOfMonth(),
                'end_date' => Carbon::now()->endOfMonth(),
                'requirements' => json_encode([
                    'genre_count' => 10,
                    'minimum_listen_time' => 30 // minutes
                ]),
                'reward_points' => 100,
                'badge_image' => 'vinyl_explorer_badge.png',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Classic Albums Marathon',
                'description' => 'Complete a full listening of 5 classic albums',
                'start_date' => Carbon::now()->startOfMonth(),
                'end_date' => Carbon::now()->endOfMonth(),
                'requirements' => json_encode([
                    'album_count' => 5,
                    'era' => 'pre-1990'
                ]),
                'reward_points' => 150,
                'badge_image' => 'classic_albums_badge.png',
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('music_challenges')->insert($challenges);
    }
}
