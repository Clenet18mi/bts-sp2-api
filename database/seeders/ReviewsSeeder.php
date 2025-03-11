<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReviewsSeeder extends Seeder
{
    public function run(): void
    {
        $vinyls = DB::table('vinyls')->pluck('id')->toArray();
        $users = DB::table('users')->pluck('id')->toArray();

        $reviews = [];
        $reviewsCount = round(count($vinyls) * 13);
        $batchSize = 500;

        for ($i = 0; $i < $reviewsCount; $i++) {
            $reviews[] = [
                'vinyl_id' => $vinyls[array_rand($vinyls)],
                'user_id' => $users[array_rand($users)],
                'rating' => $i === 0 ? 5 : ($i === 1 ? 4 : 3),
                'content' => $i === 0 ? 'Vinyle incroyable ! La qualité sonore est incroyable.' : ($i === 1 ? 'Super album, un peu de bruit de surface.' : 'Vinyle correct, pourrait être meilleur.'),
                'is_approved' => $i !== 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (($i + 1) % $batchSize === 0 || $i === $reviewsCount - 1) {
                DB::table('reviews')->insert($reviews);
                $reviews = [];
            }
        }
    }
}
