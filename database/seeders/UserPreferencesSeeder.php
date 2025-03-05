<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserPreferencesSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('user_preferences')->truncate();

        // Get existing users
        $users = DB::table('users')->pluck('id');

        $preferences = [
            [
                'user_id' => $users->random(),
                'pref_key' => 'notification_email',
                'pref_value' => 'true',
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => $users->random(),
                'pref_key' => 'dark_mode',
                'pref_value' => 'false',
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => $users->random(),
                'pref_key' => 'genre_preference',
                'pref_value' => 'jazz,rock',
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => $users->random(),
                'pref_key' => 'language',
                'pref_value' => 'en',
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('user_preferences')->insert($preferences);
    }
}
