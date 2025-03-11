<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UserNotificationsSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = DB::table('users')->pluck('id')->toArray();

        $notifications = [];
        $notificationsCount = round(count($userIds) * 3);
        $batchSize = 500;

        for ($i = 0; $i < $notificationsCount; $i++) {
            $notifications[] = [
                'user_id' => $userIds[array_rand($userIds)],
                'type' => $i === 0 ? 'rappel_emprunt' : 'réservation_disponible',
                'content' => json_encode([
                    'message' => $i === 0 ? 'Votre vinyle est bientôt dû' : 'Votre vinyle réservé est maintenant disponible',
                    'vinyl_name' => $i === 0 ? 'Album des Plus Grands Succès' : 'Édition Rare du Collectionneur',
                    'due_date' => $i === 0 ? Carbon::now()->addDays(3)->toDateString() : null,
                    'location' => $i === 1 ? 'Bibliothèque Principale' : null,
                ]),
                'created_at' => Carbon::now(),
                'read_at' => $i === 0 ? null : Carbon::now()->subHour(),
                'status' => $i === 0 ? 'non_lu' : 'lu',
                'updated_at' => $i === 0 ? null : Carbon::now()->subHour(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $batchSize === 0 || $i === $notificationsCount - 1) {
                DB::table('user_notifications')->insert($notifications);
                $notifications = [];
            }
        }
    }
}
