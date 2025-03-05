<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class MusicChallengesSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        $challengeNames = [
            'Vinyl Exploration Challenge', 'Classic Albums Marathon', 'Genre Mastery Challenge',
            'New Artist Discovery', 'Album Art Collector', 'Live Performance Challenge'
        ];

        $challengeDescriptions = [
            'Listen to 10 different vinyl genres this month',
            'Complete a full listening of 5 classic albums',
            'Explore 5 different genres this month',
            'Discover and listen to 3 new artists',
            'Identify and collect 5 iconic album covers',
            'Attend 2 live music performances and share your review'
        ];

        $eraOptions = ['pre-1990', '1990-2000', '2000-present'];
        $genreOptions = ['rock', 'jazz', 'pop', 'hip-hop', 'classical', 'blues'];

        $challenges = [];
        for ($i = 0; $i < 5; $i++) {
            $challenges[] = [
                'name' => $faker->randomElement($challengeNames),
                'description' => $faker->randomElement($challengeDescriptions),
                'start_date' => Carbon::now()->startOfMonth(),
                'end_date' => Carbon::now()->endOfMonth(),
                'requirements' => $this->generateChallengeRequirements($faker, $eraOptions, $genreOptions),
                'reward_points' => $faker->numberBetween(50, 200), // Random points between 50 and 200
                'badge_image' => $faker->imageUrl(300, 300, 'music', true, 'badge'),
                'is_active' => $faker->boolean(), // Random boolean for active status
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
        }

        // Insert generated challenges into the database
        DB::table('music_challenges')->insert($challenges);
    }

    // Helper function to generate random challenge requirements
    private function generateChallengeRequirements($faker, $eraOptions, $genreOptions)
    {
        // Randomly choose the type of challenge and generate requirements
        $type = $faker->randomElement(['genre', 'album', 'artist', 'era']);

        switch ($type) {
            case 'genre':
                return json_encode([
                    'genre_count' => $faker->numberBetween(5, 15), // Random genre count
                    'minimum_listen_time' => $faker->numberBetween(30, 120) // Random listen time (30-120 minutes)
                ]);
            case 'album':
                return json_encode([
                    'album_count' => $faker->numberBetween(3, 10), // Random album count
                    'era' => $faker->randomElement($eraOptions) // Random era selection
                ]);
            case 'artist':
                return json_encode([
                    'artist_count' => $faker->numberBetween(3, 10), // Random artist count
                    'minimum_listen_time' => $faker->numberBetween(30, 120) // Random listen time
                ]);
            case 'era':
                return json_encode([
                    'era' => $faker->randomElement($eraOptions) // Random era
                ]);
            default:
                return json_encode([]);
        }
    }
}
