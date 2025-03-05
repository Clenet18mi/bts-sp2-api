<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class UserChallengeProgressesSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        DB::table('user_challenge_progresses')->truncate();

        $users = DB::table('users')->pluck('id');
        $challenges = DB::table('music_challenges')->pluck('id');

        $progresses = [];
        $progressesCount = round(count($users)*0.3);
        for ($i = 0; $i < $progressesCount; $i++) {
            $isCompleted = $faker->boolean();

            $progressValue = $isCompleted ? $faker->numberBetween(10, 100) : $faker->numberBetween(1, 9);
            $earnedPoints = $isCompleted ? $faker->numberBetween(50, 200) : 0;

            $progresses[] = [
                'user_id' => $users->random(),
                'challenge_id' => $challenges->random(),
                'progress_value' => $progressValue,
                'is_completed' => $isCompleted,
                'completed_at' => $isCompleted ? Carbon::now() : null,
                'earned_points' => $earnedPoints,
                'badge_awarded' => $isCompleted ? $faker->boolean() : false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('user_challenge_progresses')->insert($progresses);
    }
}
