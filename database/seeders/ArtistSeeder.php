<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Carbon\Carbon;

class ArtistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $artistsCount = 350;
        $artists = [];

        for ($i = 0; $i < $artistsCount; $i++) {
            $artists[] = [
                'name' => $faker->company,
                'formed_date' => $faker->date('Y-m-d', '1980-01-01'),
                'disbanded_date' => $faker->optional()->date('Y-m-d'),
                'origin' => $faker->city . ', ' . $faker->country,
                'biography' => $faker->paragraph,
                'website' => $faker->url,
                'image_url' => $faker->imageUrl(640, 480, 'business'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        // Insert fake artists
        DB::table('artists')->insert($artists);

        $artistIds = DB::table('artists')->pluck('id')->toArray();
        $aliases = [];
        foreach ($artistIds as $artistId) {
            $aliases[] = [
                'artist_id' => $artistId,
                'alias_name' => $faker->word,
                'context' => $faker->sentence,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        // Insert fake aliases
        DB::table('artist_aliases')->insert($aliases);
    }
}
