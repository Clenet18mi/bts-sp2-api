<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class RunPhpStan extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'phpstan:run {level=5 : The level of PHPStan analysis (0-9)} {--path= : Custom path to analyze (defaults to project root)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run PHPStan with a specific analysis level on the project root';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $level = $this->argument('level');
        $path = $this->option('path') ?: base_path();

        // Validate level is between 0 and 9
        if (!is_numeric($level) || $level < 0 || $level > 9) {
            $this->error('Analysis level must be a number between 0 and 9');
            return 1;
        }

        $this->info("Running PHPStan with level {$level} on path: {$path}");

        // Create the process for running PHPStan
        $process = new Process([
            './vendor/bin/phpstan',
            'analyse',
            '--level=' . $level,
            $path
        ]);

        // Set working directory to the project root
        $process->setWorkingDirectory(base_path());

        // Configure process and make it inherit the current console
        $process->setTimeout(null);

        // Use TTY if available
        if (Process::isTtySupported()) {
            $process->setTty(true);
        }

        try {
            // Run the process
            $process->run(function ($type, $buffer) {
                $this->output->write($buffer);
            });

            // Return the exit code from PHPStan
            return $process->getExitCode();
        } catch (\Exception $exception) {
            $this->error("Failed to run PHPStan: {$exception->getMessage()}");
            return 1;
        }
    }
}
