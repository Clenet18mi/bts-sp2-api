<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReviewsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('reviews')->truncate();

        // Get existing vinyls and users
        $vinyls = DB::table('vinyls')->pluck('id');
        $users = DB::table('users')->pluck('id');

        $reviews = [
            [
                'vinyl_id' => $vinyls->random(),
                'user_id' => $users->random(),
                'rating' => 5,
                'content' => 'Amazing vinyl! The sound quality is incredible.',
                'is_approved' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'vinyl_id' => $vinyls->random(),
                'user_id' => $users->random(),
                'rating' => 4,
                'content' => 'Great album, minor surface noise.',
                'is_approved' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'vinyl_id' => $vinyls->random(),
                'user_id' => $users->random(),
                'rating' => 3,
                'content' => 'Decent vinyl, could be better.',
                'is_approved' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('reviews')->insert($reviews);
    }
}
