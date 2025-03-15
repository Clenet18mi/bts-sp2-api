<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Symfony\Component\Console\Output\ConsoleOutput;

class DatabaseSeeder extends Seeder
{
    /**
     * Console output instance
     * @var ConsoleOutput
     */
    protected ConsoleOutput $output;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->output = new ConsoleOutput();
    }

    public function run()
    {
        $this->output->writeln('<info>Starting database seeding...</info>');

        // Production & test seeders
        $productionSeeders = [
            GenresSeeder::class,
            RolesSeeder::class,
            TagsSeeder::class,
            CategoriesSeeder::class
        ];

        $this->output->writeln('<info>Running production seeders...</info>');
        $this->callSeeders($productionSeeders);

        if (config('app.env') == 'production') {
            // ONLY in production
            $productionOnlySeeders = [];

            if (!empty($productionOnlySeeders)) {
                $this->output->writeln('<info>Running production-only seeders...</info>');
                $this->callSeeders($productionOnlySeeders);
            }
        } else {
            // ONLY in other than production ex: Local
            $developmentSeeders = [
                ArtistsSeeder::class,
                // User
                UsersSeeder::class,
                //Vinyl
                VinylsSeeder::class,
                VinylGenresSeeder::class,
                VinylCopiesSeeder::class,
                MaintenancesSeeder::class,
                VinylTagsSeeder::class,
                PublishersSeeder::class,
                PublisherContactsSeeder::class,
                VinylPublishersSeeder::class,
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
            ];

            $this->output->writeln('<info>Running development seeders...</info>');
            $this->callSeeders($developmentSeeders);
        }

        $this->output->writeln('<info>Database seeding completed successfully!</info>');
    }

    /**
     * Call an array of seeders with proper formatting
     *
     * @param array $seeders
     * @return void
     */
    protected function callSeeders(array $seeders): void
    {
        foreach ($seeders as $seeder) {
            $this->call($seeder);
        }
    }
}
