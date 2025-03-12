<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class MusicChallengesSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $this->totalItems = 5;
    }

    protected function seed(): void
    {
        $faker = Faker::create('fr_FR');

        $challengeNames = [
            'Défi Exploration Vinyles', 'Marathon Albums Classiques', 'Défi Maîtrise des Genres',
            'Découverte Nouveaux Artistes', 'Collection d\'Art Albums', 'Défi Performances Live'
        ];

        $challengeDescriptions = [
            'Écoutez 10 genres différents de vinyles ce mois-ci',
            'Complétez l\'écoute intégrale de 5 albums classiques',
            'Explorez 5 genres différents ce mois-ci',
            'Découvrez et écoutez 3 nouveaux artistes',
            'Identifiez et collectionnez 5 pochettes d\'albums iconiques',
            'Assistez à 2 performances musicales en direct et partagez votre critique'
        ];

        $eraOptions = ['avant 1990', '1990-2000', '2000-présent'];
        $genreOptions = ['rock', 'jazz', 'pop', 'hip-hop', 'classique', 'blues'];

        $challenges = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $challenges[] = [
                'name' => $faker->randomElement($challengeNames),
                'description' => $faker->randomElement($challengeDescriptions),
                'start_date' => Carbon::now()->startOfMonth(),
                'end_date' => Carbon::now()->endOfMonth(),
                'requirements' => $this->generateChallengeRequirements($faker, $eraOptions, $genreOptions),
                'reward_points' => $faker->numberBetween(50, 200),
                'badge_image' => $faker->imageUrl(300, 300, 'music', true, 'badge'),
                'is_active' => $faker->boolean(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];

            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('music_challenges', $challenges);
                $challenges = [];
            }
        }
    }

    private function generateChallengeRequirements($faker, $eraOptions, $genreOptions)
    {
        $type = $faker->randomElement(['genre', 'album', 'artist', 'era']);

        switch ($type) {
            case 'genre':
                return json_encode([
                    'genre_count' => $faker->numberBetween(5, 15),
                    'minimum_listen_time' => $faker->numberBetween(30, 120)
                ]);
            case 'album':
                return json_encode([
                    'album_count' => $faker->numberBetween(3, 10),
                    'era' => $faker->randomElement($eraOptions)
                ]);
            case 'artist':
                return json_encode([
                    'artist_count' => $faker->numberBetween(3, 10),
                    'minimum_listen_time' => $faker->numberBetween(30, 120)
                ]);
            case 'era':
                return json_encode([
                    'era' => $faker->randomElement($eraOptions)
                ]);
            default:
                return json_encode([]);
        }
    }
}
