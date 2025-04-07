<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class ServeWithIp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'serve:with-ip {--port=8000}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Serve the application using the machine\'s local IP address';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $ip = $this->getLocalIpAddress();

        if (!$ip) {
            $this->error('Unable to determine local IP address.');
            return 1;
        }

        $port = $this->option('port');

        $this->info("Starting Laravel development server at http://$ip:$port");

        $process = new Process([
            PHP_BINARY, 'artisan', 'serve',
            '--host=' . $ip,
            '--port=' . $port
        ]);

        $process->setTty(Process::isTtySupported());
        $process->setTimeout(null); // Disable timeout
        $process->run();

        return 0;
    }

    /**
     * Get the local IP address of the current machine.
     *
     * @return string|null
     */
    protected function getLocalIpAddress()
    {
        // Try getting IP address on various OS
        $os = PHP_OS_FAMILY;

        if ($os === 'Windows') {
            $output = shell_exec('ipconfig');
            if (preg_match('/IPv4 Address[.\s]*:\s*([\d.]+)/', $output, $matches)) {
                return $matches[1];
            }
        } else {
            // macOS and Linux
            $output = shell_exec("hostname -I");
            if ($output) {
                $ips = preg_split('/\s+/', trim($output));
                foreach ($ips as $ip) {
                    if (filter_var($ip, FILTER_VALIDATE_IP) && !str_starts_with($ip, '127.')) {
                        return $ip;
                    }
                }
            }
        }

        return null;
    }
}
