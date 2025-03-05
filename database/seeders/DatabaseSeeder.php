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
        $this->call([
            UserSeeder::class,
            ArtistSeeder::class,
            GenreSeeder::class,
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

            LoansSeeder::class,
            PenaltiesSeeder::class,
            LoanExtensionsSeeder::class,
            LoanHistoriesSeeder::class,

            PlaylistsSeeder::class,
            UserNotificationsSeeder::class,

            ReviewsSeeder::class,
            ReservationsSeeder::class,
            PlaylistVinylsSeeder::class,
            ReservationNotificationsSeeder::class,

            UserPreferencesSeeder::class,
            MusicChallengesSeeder::class,
            UserChallengeProgressesSeeder::class
        ]);
    }
}
