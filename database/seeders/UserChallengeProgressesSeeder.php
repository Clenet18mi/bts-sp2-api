<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class UserChallengeProgressesSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('user_challenge_progresses')->truncate();

        // Get existing users and challenges
        $users = DB::table('users')->pluck('id');
        $challenges = DB::table('music_challenges')->pluck('id');

        $progresses = [
            [
                'user_id' => $users->random(),
                'challenge_id' => $challenges->random(),
                'progress_value' => 5,
                'is_completed' => false,
                'completed_at' => null,
                'earned_points' => 50,
                'badge_awarded' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => $users->random(),
                'challenge_id' => $challenges->random(),
                'progress_value' => 10,
                'is_completed' => true,
                'completed_at' => Carbon::now(),
                'earned_points' => 100,
                'badge_awarded' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('user_challenge_progresses')->insert($progresses);
    }
}
