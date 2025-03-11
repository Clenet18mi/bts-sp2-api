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
        $existingCombinations = []; // Track existing user_id and pref_key combinations

        // Create one of each preference for each user
        foreach ($users as $userId) {
            foreach ($preferenceKeys as $prefKey) {
                $preferences[] = [
                    'user_id' => $userId,
                    'pref_key' => $prefKey,
                    'pref_value' => $this->generatePrefValue($faker, $prefKey, $languages, $genrePreferences),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];

                // Add to tracking array
                $existingCombinations[] = $userId . '-' . $prefKey;
            }
        }

        // If you want additional random preferences, ensure they're unique
        $additionalPreferencesCount = 50; // Adjust as needed
        for ($i = 0; $i < $additionalPreferencesCount; $i++) {
            $userId = $users->random();
            $prefKey = $faker->randomElement($preferenceKeys);
            $combinationKey = $userId . '-' . $prefKey;

            // Skip if this combination already exists
            if (in_array($combinationKey, $existingCombinations)) {
                continue;
            }

            $preferences[] = [
                'user_id' => $userId,
                'pref_key' => $prefKey,
                'pref_value' => $this->generatePrefValue($faker, $prefKey, $languages, $genrePreferences),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];

            // Add to tracking array
            $existingCombinations[] = $combinationKey;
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
                // Ensure unique genres within each preference
                $genre1 = $faker->randomElement($genrePreferences);
                $genre2 = $faker->randomElement(array_diff($genrePreferences, [$genre1]));
                return $genre1 . ',' . $genre2;
            case 'language':
                return $faker->randomElement($languages);
            case 'theme_color':
                return $faker->safeColorName();
            default:
                return 'unknown';
        }
    }
}
