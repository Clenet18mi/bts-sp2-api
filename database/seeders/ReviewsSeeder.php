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
        $vinyls = DB::table('vinyls')->pluck('id')->toArray();
        $users = DB::table('users')->pluck('id')->toArray();

        $reviews = [];
        $reviewsCount = round(count($vinyls)*3);

        for ($i = 0; $i < $reviewsCount; $i++) {
            $reviews[] = [
                'vinyl_id' => $vinyls[array_rand($vinyls)],
                'user_id' => $users[array_rand($users)],
                'rating' => $i === 0 ? 5 : ($i === 1 ? 4 : 3),
                'content' => $i === 0 ? 'Vinyle incroyable ! La qualité sonore est incroyable.' : ($i === 1 ? 'Super album, un peu de bruit de surface.' : 'Vinyle correct, pourrait être meilleur.'),
                'is_approved' => $i !== 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
        }

        DB::table('reviews')->insert($reviews);
    }
}
