<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserNotificationsSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        DB::table('user_notifications')->truncate();

        // Get existing users
        $users = DB::table('users')->pluck('id');

        $notifications = [
            [
                'user_id' => $users->random(),
                'type' => 'loan_reminder',
                'content' => json_encode([
                    'message' => 'Your vinyl is due soon',
                    'vinyl_name' => 'Greatest Hits Album',
                    'due_date' => Carbon::now()->addDays(3)->toDateString()
                ]),
                'created_at' => Carbon::now(),
                'read_at' => null,
                'status' => 'unread',
                'updated_at' => null
            ],
            [
                'user_id' => $users->random(),
                'type' => 'reservation_available',
                'content' => json_encode([
                    'message' => 'Your reserved vinyl is now available',
                    'vinyl_name' => 'Rare Collector\'s Edition',
                    'location' => 'Main Library'
                ]),
                'created_at' => Carbon::now(),
                'read_at' => Carbon::now()->subHour(),
                'status' => 'read',
                'updated_at' => Carbon::now()->subHour()
            ]
        ];

        DB::table('user_notifications')->insert($notifications);
    }
}
