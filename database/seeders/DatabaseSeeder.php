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
     * Track seeding metrics
     * @var array
     */
    protected array $seedingResults = [];

    /**
     * Start time for monitoring
     * @var float
     */
    protected float $startTime;

    /**
     * Performance thresholds for ratings
     * @var array
     */
    protected array $performanceThresholds = [
        'excellent' => 1000,  // >1000 records/sec
        'good' => 500,        // >500 records/sec
        'average' => 100,     // >100 records/sec
        'slow' => 10          // >10 records/sec
        // anything else is "very slow"
    ];

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->output = new ConsoleOutput();
        $this->startTime = microtime(true);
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

        $this->displayMonitoringResults();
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
            $startSeederTime = microtime(true);

            // Get record count before seeding
            $tableReflection = new \ReflectionClass($seeder);
            $tableName = $this->getTableNameFromSeeder($tableReflection->getShortName());
            $recordsBefore = $this->getTableRecordCount($tableName);

            // Call the seeder
            $this->call($seeder);

            // Calculate metrics
            $endSeederTime = microtime(true);
            $executionTime = round($endSeederTime - $startSeederTime, 4);
            $recordsAfter = $this->getTableRecordCount($tableName);
            $recordsAdded = $recordsAfter - $recordsBefore;
            $recordsPerSecond = $executionTime > 0 ? round($recordsAdded / $executionTime, 2) : 0;

            // Store seeding result
            $this->seedingResults[$seeder] = [
                'table' => $tableName,
                'records_added' => $recordsAdded,
                'execution_time' => $executionTime,
                'records_per_second' => $recordsPerSecond,
                'rating' => $this->getPerformanceRating($recordsPerSecond, $recordsAdded)
            ];
        }
    }

    /**
     * Get table name from seeder class name
     *
     * @param string $seederName
     * @return string
     */
    protected function getTableNameFromSeeder(string $seederName): string
    {
        // Convert CamelCase to snake_case and remove "Seeder" suffix
        $tableName = preg_replace('/Seeder$/', '', $seederName);
        $tableName = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $tableName));
        return $tableName;
    }

    /**
     * Get record count for a table
     *
     * @param string $tableName
     * @return int
     */
    protected function getTableRecordCount(string $tableName): int
    {
        try {
            return DB::table($tableName)->count();
        } catch (\Exception $e) {
            // Table might not exist yet or name doesn't match convention
            return 0;
        }
    }

    /**
     * Get performance rating based on records per second
     *
     * @param float $recordsPerSecond
     * @param int $recordsAdded
     * @return string
     */
    protected function getPerformanceRating(float $recordsPerSecond, int $recordsAdded): string
    {
        // Handle case with no records added
        if ($recordsAdded === 0) {
            return 'N/A';
        }

        if ($recordsPerSecond > $this->performanceThresholds['excellent']) {
            return 'Excellent';
        } else if ($recordsPerSecond > $this->performanceThresholds['good']) {
            return 'Good';
        } else if ($recordsPerSecond > $this->performanceThresholds['average']) {
            return 'Average';
        } else if ($recordsPerSecond > $this->performanceThresholds['slow']) {
            return 'Slow';
        } else {
            return 'Very Slow';
        }
    }

    /**
     * Get rating color code for console output
     *
     * @param string $rating
     * @return string
     */
    protected function getRatingColor(string $rating): string
    {
        switch ($rating) {
            case 'Excellent':
                return '<fg=green;options=bold>';
            case 'Good':
                return '<fg=green>';
            case 'Average':
                return '<fg=yellow>';
            case 'Slow':
                return '<fg=red>';
            case 'Very Slow':
                return '<fg=red;options=bold>';
            default:
                return '<fg=white>';
        }
    }

    /**
     * Display monitoring results
     *
     * @return void
     */
    protected function displayMonitoringResults(): void
    {
        $totalTime = round(microtime(true) - $this->startTime, 4);
        $totalRecords = array_sum(array_column($this->seedingResults, 'records_added'));
        $recordsPerSecond = $totalTime > 0 ? round($totalRecords / $totalTime, 2) : 0;
        $overallRating = $this->getPerformanceRating($recordsPerSecond, $totalRecords);
        $ratingColor = $this->getRatingColor($overallRating);

        // Calculate fastest and slowest seeders
        $fastestSeeder = null;
        $slowestSeeder = null;
        $maxRecordsPerSecond = 0;
        $minRecordsPerSecond = PHP_FLOAT_MAX;

        foreach ($this->seedingResults as $seeder => $result) {
            if ($result['records_added'] === 0) continue; // Skip seeders with no records added

            if ($result['records_per_second'] > $maxRecordsPerSecond) {
                $maxRecordsPerSecond = $result['records_per_second'];
                $fastestSeeder = (new \ReflectionClass($seeder))->getShortName();
            }

            if ($result['records_per_second'] < $minRecordsPerSecond) {
                $minRecordsPerSecond = $result['records_per_second'];
                $slowestSeeder = (new \ReflectionClass($seeder))->getShortName();
            }
        }

        // Draw header with box
        $this->output->writeln("\n╔═════════════════════════════════════════════════════════════════════════╗");
        $this->output->writeln("║                        SEEDING MONITORING RESULTS                       ║");
        $this->output->writeln("╚═════════════════════════════════════════════════════════════════════════╝");

        // Summary section
        $this->output->writeln("\n<options=bold>SUMMARY</options=bold>");
        $this->output->writeln("══════════════════════════════════════════════════");
        $this->output->writeln("📊 <options=bold>Total execution time:</options=bold> {$totalTime} seconds");
        $this->output->writeln("📈 <options=bold>Total records added:</options=bold> {$totalRecords}");
        $this->output->writeln("⚡ <options=bold>Overall performance:</options=bold> {$recordsPerSecond} records/second");
        $this->output->writeln("🏆 <options=bold>Overall rating:</options=bold> {$ratingColor}{$overallRating}</>");

        if ($fastestSeeder && $slowestSeeder) {
            $this->output->writeln("🚀 <options=bold>Fastest seeder:</options=bold> {$fastestSeeder} ({$maxRecordsPerSecond} records/sec)");
            $this->output->writeln("🐢 <options=bold>Slowest seeder:</options=bold> {$slowestSeeder} ({$minRecordsPerSecond} records/sec)");
        }

        // Detailed results table
        $this->output->writeln("\n<options=bold>DETAILED PERFORMANCE BY SEEDER</options=bold>");
        $this->output->writeln("══════════════════════════════════════════════════");
        $this->output->writeln(sprintf("%-30s %-15s %-15s %-15s %-10s",
            "Seeder", "Records Added", "Time (sec)", "Records/sec", "Rating"));
        $this->output->writeln("─────────────────────────────────────────────────────────────────────────");

        // Sort results by records per second (descending)
        uasort($this->seedingResults, function($a, $b) {
            return $b['records_per_second'] <=> $a['records_per_second'];
        });

        foreach ($this->seedingResults as $seeder => $result) {
            $seederName = (new \ReflectionClass($seeder))->getShortName();
            $ratingColor = $this->getRatingColor($result['rating']);
            $ratingDisplay = "{$ratingColor}{$result['rating']}</>";

            $this->output->writeln(sprintf(
                "%-30s %-15s %-15s %-15s %-10s",
                $seederName,
                $result['records_added'],
                $result['execution_time'],
                $result['records_per_second'],
                $ratingDisplay
            ));
        }

        // System information
        $this->output->writeln("\n<options=bold>SYSTEM INFORMATION</options=bold>");
        $this->output->writeln("══════════════════════════════════════════════════");
        $this->output->writeln("💾 <options=bold>Database:</options=bold> " . config('database.default'));
        $this->output->writeln("🔧 <options=bold>Environment:</options=bold> " . config('app.env'));
        $this->output->writeln("🧠 <options=bold>Memory usage:</options=bold> " . round(memory_get_usage() / 1024 / 1024, 2) . " MB");
        $this->output->writeln("⏰ <options=bold>Time:</options=bold> " . Carbon::now()->format('Y-m-d H:i:s'));

        // Draw footer
        $this->output->writeln("\n╔═════════════════════════════════════════════════════════════════════════╗");
        $this->output->writeln("║                          END OF MONITORING REPORT                       ║");
        $this->output->writeln("╚═════════════════════════════════════════════════════════════════════════╝\n");
    }
}
