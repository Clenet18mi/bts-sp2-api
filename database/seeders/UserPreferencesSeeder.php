<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class UserPreferencesSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fr_FR');

        $users = DB::table('users')->pluck('id');

        $preferenceKeys = ['notification_email', 'dark_mode', 'genre_preference', 'language', 'theme_color'];
        $languages = ['en', 'fr', 'es', 'de', 'it'];
        $genrePreferences = ['jazz', 'rock', 'pop', 'classical', 'hiphop'];

        $preferences = [];
        for ($i = 0; $i < count($users); $i++) {
            $preferences[] = [
                'user_id' => $users->random(),
                'pref_key' => $faker->randomElement($preferenceKeys),
                'pref_value' => $this->generatePrefValue($faker, $faker->randomElement($preferenceKeys), $languages, $genrePreferences),
                'updated_at' => Carbon::now()
            ];
        }

        DB::table('user_preferences')->insert($preferences);
    }

    // Helper function to generate different values based on the preference key
    private function generatePrefValue($faker, $prefKey, $languages, $genrePreferences)
    {
        switch ($prefKey) {
            case 'notification_email':
                return $faker->randomElement(['true', 'false']);
            case 'dark_mode':
                return $faker->randomElement(['true', 'false']);
            case 'genre_preference':
                return $faker->randomElement($genrePreferences) . ',' . $faker->randomElement($genrePreferences);
            case 'language':
                return $faker->randomElement($languages);
            case 'theme_color':
                return $faker->safeColorName(); // Generate a random color name
            default:
                return 'unknown';
        }
    }
}
