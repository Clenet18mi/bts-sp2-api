<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // In production & test
        $this->call([
            ArtistSeeder::class,
            GenreSeeder::class,
            RoleSeeder::class
        ]);

        if (config('app.env') == 'production') {
            // ONLY in production
            $this->call([ ]);
        } else {
            // ONLY in other than production ex: Local
            $this->call([
                // User
                UserSeeder::class,

                //Vinyl
                VinylSeeder::class,
                VinylGenresSeeder::class,
                VinylCopiesSeeder ::class,
                MaintenancesSeeder::class,
                TagsSeeder::class,
                VinylTagsSeeder::class,
                PublishersSeeder::class,
                PublisherContactsSeeder::class,
                VinylPublishersSeeder::class,
                CategoriesSeeder::class,
                VinylCategoriesSeeder::class,

                //Loans
                LoansSeeder::class,
                PenaltiesSeeder::class,
                LoanExtensionsSeeder::class,
                LoanHistoriesSeeder::class,
                ReservationsSeeder::class,

                //UserFeature
                PlaylistsSeeder::class,
                UserNotificationsSeeder::class,
                ReviewsSeeder::class,
                PlaylistVinylsSeeder::class,
                ReservationNotificationsSeeder::class,
                UserPreferencesSeeder::class,
                MusicChallengesSeeder::class,
                UserChallengeProgressesSeeder::class
            ]);
        }
    }
}
