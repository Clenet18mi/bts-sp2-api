<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateApiDocs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api:docs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate API documentation with Scribe';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating API documentation...');

        $this->call('scribe:generate');

        $this->info('API documentation has been generated successfully!');
        $this->info('You can access it at: http://sp2-api.test/docs');

        return Command::SUCCESS;
    }
}
