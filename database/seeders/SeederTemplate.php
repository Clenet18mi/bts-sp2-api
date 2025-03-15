<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Helper\ProgressBar;
use Symfony\Component\Console\Output\ConsoleOutput;
use Exception;

abstract class SeederTemplate extends Seeder
{
    /**
     * Default batch size for insertions
     * @var int
     */
    protected int $batchSize = 5;

    /**
     * Progress bar instance
     * @var ProgressBar|null
     */
    protected ?ProgressBar $progressBar = null;

    /**
     * Console output instance
     * @var ConsoleOutput
     */
    protected ConsoleOutput $output;

    /**
     * Items processed count
     * @var int
     */
    protected int $itemsProcessed = 0;

    /**
     * Total items to process
     * @var int
     */
    protected int $totalItems = 0;

    protected string $env;
    public const ENV_LIGHT = 'light';
    public const ENV_FULL = 'full';

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->output = new ConsoleOutput();
        $this->env = config('app.env_seed');
        $this->validateEnvironment();
    }

    private function validateEnvironment(): void
    {
        $supportedEnvironments = [self::ENV_LIGHT, self::ENV_FULL];

        if (!in_array($this->env, $supportedEnvironments, true)) {
            throw new \RuntimeException("Unsupported environment: {$this->env}");
        }
    }

    /**
     * Main seeder run method - wraps the actual seeding with progress tracking
     *
     * @return void
     */
    public function run(): void
    {
        $className = static::class;
        $seedName = substr($className, strrpos($className, '\\') + 1);
        $seedName = str_replace('Seeder', '', $seedName);

        // Call the prepare method to calculate totals
        $this->prepare();

        // Start the progress bar if total items were set
        if ($this->totalItems > 0) {
            $this->startProgress($this->totalItems, "Seeding {$seedName}...");
        } else {
            $this->output->writeln("<info>Seeding {$seedName}...</info>");
        }

        try {
            // Execute the actual seeding logic
            $this->seed();

            // Finish the progress bar
            if ($this->progressBar) {
                // Make sure progress bar is at 100% at the end
                if ($this->itemsProcessed < $this->totalItems) {
                    $this->advanceProgress($this->totalItems - $this->itemsProcessed);
                }
                $this->finishProgress("{$seedName} seeding completed!");
            } else {
                $this->output->writeln("<info>{$seedName} seeding completed!</info>");
            }
        } catch (Exception $e) {
            if ($this->progressBar) {
                $this->progressBar->clear();
            }
            $this->output->writeln("<error>Error seeding {$seedName}: {$e->getMessage()}</error>");
            throw $e;
        }
    }

    /**
     * Prepare the seeder (calculate totals, etc.)
     * Override this in child classes to set $this->totalItems
     *
     * @return void
     */
    protected function prepare(): void
    {
        // By default, do nothing
        // Override in child classes to calculate $this->totalItems
    }

    /**
     * Actual seeding logic
     * Must be implemented by child classes
     *
     * @return void
     */
    abstract protected function seed(): void;

    /**
     * Start a progress bar with the given total steps
     *
     * @param int $total Total number of steps
     * @param string $message Message to display before the progress bar
     * @return void
     */
    protected function startProgress(int $total, string $message = 'Seeding data: '): void
    {
        $this->output->writeln($message);
        $this->progressBar = new ProgressBar($this->output, $total);
        $this->progressBar->setFormat(' %current%/%max% [%bar%] %percent:3s%% | ⏳ Elapsed: %elapsed:6s% | ⏱️ Estimated: %estimated:-6s% | 🧠 Memory: %memory:6s%');
        $this->progressBar->start();
    }

    /**
     * Advance the progress bar by the given step
     *
     * @param int $step Number of steps to advance
     * @return void
     */
    protected function advanceProgress(int $step = 1): void
    {
        if ($this->progressBar) {
            $this->progressBar->advance($step);
        }
        $this->itemsProcessed += $step;
    }

    /**
     * Finish the progress bar
     *
     * @param string $message Message to display after the progress bar
     * @return void
     */
    protected function finishProgress(string $message = 'Seeding completed!'): void
    {
        if ($this->progressBar) {
            $this->progressBar->finish();
            $this->output->writeln('');
            $this->output->writeln("<info>{$message}</info>");
        }
    }

    /**
     * Insert data in batches with progress tracking
     *
     * @param string $table Table name
     * @param array $data Data to insert
     * @param int|null $batchSize Custom batch size (optional)
     * @return void
     */
    protected function batchInsert(string $table, array &$data, ?int $batchSize = null): void
    {
        if (empty($data)) {
            return;
        }

        $batchSize = $batchSize ?? $this->batchSize;
        $batches = array_chunk($data, $batchSize);

        try {
            foreach ($batches as $batch) {
                DB::table($table)->insert($batch);
                $this->advanceProgress(count($batch));
            }
            // Clear the data array to free memory
            $data = [];
        } catch (Exception $e) {
            $this->output->writeln('<error>Error inserting data: ' . $e->getMessage() . '</error>');
            throw $e;
        }
    }
}
