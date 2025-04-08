<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GetLocalIp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ip:local';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display the machine\'s local IP address';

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

        $this->info("Local IP Address: $ip");
        return 0;
    }

    /**
     * Get the local IP address of the current machine.
     *
     * @return string|null
     */
    protected function getLocalIpAddress()
    {
        $os = PHP_OS_FAMILY;

        if ($os === 'Windows') {
            $output = shell_exec('ipconfig');
            if (preg_match('/IPv4 Address[.\s]*:\s*([\d.]+)/', $output, $matches)) {
                return $matches[1];
            }
        } else {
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
