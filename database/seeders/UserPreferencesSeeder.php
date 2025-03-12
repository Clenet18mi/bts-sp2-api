<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class UserPreferencesSeeder extends SeederTemplate
{
    /**
     * Faker instance
     */
    protected $faker;

    /**
     * Preference keys
     */
    protected array $preferenceKeys = ['notification_email', 'dark_mode', 'genre_preference', 'language', 'theme_color'];

    /**
     * Languages
     */
    protected array $languages = ['en', 'fr', 'es', 'de', 'it'];

    /**
     * Genre preferences
     */
    protected array $genrePreferences = ['jazz', 'rock', 'pop', 'classical', 'hiphop'];

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $this->faker = Faker::create('fr_FR');
        $users = DB::table('users')->pluck('id');
        $this->totalItems = count($users) * count($this->preferenceKeys) + 50; // Base preferences + additional random preferences
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $users = DB::table('users')->pluck('id');
        $existingCombinations = []; // Track existing user_id and pref_key combinations
        $preferences = [];

        // Create one of each preference for each user
        foreach ($users as $userId) {
            foreach ($this->preferenceKeys as $prefKey) {
                $preferences[] = [
                    'user_id' => $userId,
                    'pref_key' => $prefKey,
                    'pref_value' => $this->generatePrefValue($prefKey),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];

                // Add to tracking array
                $existingCombinations[] = $userId . '-' . $prefKey;
            }
        }

        // Add additional random preferences, ensuring uniqueness
        $additionalPreferencesCount = 50;
        for ($i = 0; $i < $additionalPreferencesCount; $i++) {
            $userId = $users->random();
            $prefKey = $this->faker->randomElement($this->preferenceKeys);
            $combinationKey = $userId . '-' . $prefKey;

            // Skip if this combination already exists
            if (in_array($combinationKey, $existingCombinations)) {
                continue;
            }

            $preferences[] = [
                'user_id' => $userId,
                'pref_key' => $prefKey,
                'pref_value' => $this->generatePrefValue($prefKey),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Add to tracking array
            $existingCombinations[] = $combinationKey;
        }

        // Use the batchInsert method from the template
        $this->batchInsert('user_preferences', $preferences, 500);
    }

    /**
     * Helper function to generate different values based on the preference key
     */
    private function generatePrefValue(string $prefKey): string
    {
        switch ($prefKey) {
            case 'notification_email':
            case 'dark_mode':
                return $this->faker->randomElement(['true', 'false']);
            case 'genre_preference':
                $genre1 = $this->faker->randomElement($this->genrePreferences);
                $genre2 = $this->faker->randomElement(array_diff($this->genrePreferences, [$genre1]));
                return $genre1 . ',' . $genre2;
            case 'language':
                return $this->faker->randomElement($this->languages);
            case 'theme_color':
                return $this->faker->safeColorName();
            default:
                return 'unknown';
        }
    }
}
