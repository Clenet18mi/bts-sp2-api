<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class DevController extends Controller
{
    public function index()
    {
        $migrations = $this->getMigrations();
        $seeders = $this->getSeeders();
        $cacheInfo = $this->getCacheInfo();

        return view('dev', compact('migrations', 'seeders', 'cacheInfo'));
    }

    public function runMigration(Request $request)
    {
        $migration = $request->input('migration');
        $action = $request->input('action');

        try {
            if ($action === 'up') {
                Artisan::call('migrate', [
                    '--path' => 'database/migrations/' . $migration,
                    '--force' => true,
                ]);
                $message = "Migration '{$migration}' applied successfully";
            } else {
                Artisan::call('migrate:rollback', [
                    '--path' => 'database/migrations/' . $migration,
                    '--step' => 1,
                    '--force' => true,
                ]);
                $message = "Migration '{$migration}' rolled back successfully";
            }

            $migrations = $this->getMigrations();
            return response()->json([
                'success' => true,
                'message' => $message,
                'migrations' => $migrations
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function runSeeder(Request $request)
    {
        $seeder = $request->input('seeder');

        try {
            Artisan::call('db:seed', [
                '--class' => $seeder,
                '--force' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => "Seeder '{$seeder}' ran successfully"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function clearCache(Request $request)
    {
        $type = $request->input('type');

        try {
            switch ($type) {
                case 'application':
                    Artisan::call('cache:clear');
                    break;
                case 'config':
                    Artisan::call('config:clear');
                    break;
                case 'route':
                    Artisan::call('route:clear');
                    break;
                case 'view':
                    Artisan::call('view:clear');
                    break;
                case 'all':
                    Artisan::call('cache:clear');
                    Artisan::call('config:clear');
                    Artisan::call('route:clear');
                    Artisan::call('view:clear');
                    break;
                default:
                    throw new \Exception("Unknown cache type");
            }

            return response()->json([
                'success' => true,
                'message' => ucfirst($type) . ' cache cleared successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    private function getMigrations()
    {
        $migrations = [];
        $appliedMigrations = DB::table('migrations')->pluck('migration')->toArray();

        $files = File::glob(database_path('migrations') . '/*.php');
        foreach ($files as $file) {
            $filename = basename($file);
            $name = str_replace('.php', '', $filename);

            $migrations[] = [
                'name' => $name,
                'filename' => $filename,
                'applied' => in_array($name, $appliedMigrations)
            ];
        }

        return $migrations;
    }

    private function getSeeders()
    {
        $seeders = [];
        $seederFiles = File::glob(database_path('seeders') . '/*.php');

        foreach ($seederFiles as $file) {
            $filename = basename($file);
            $className = str_replace('.php', '', $filename);

            // Get full class name with namespace
            $seederClass = "Database\\Seeders\\" . $className;

            $seeders[] = [
                'name' => $className,
                'class' => $seederClass
            ];
        }

        return $seeders;
    }

    private function getCacheInfo()
    {
        $cacheInfo = [
            'application' => [
                'name' => 'Application Cache',
                'description' => 'Laravel application cache',
                'command' => 'cache:clear'
            ],
            'config' => [
                'name' => 'Configuration Cache',
                'description' => 'Config cache files',
                'command' => 'config:clear'
            ],
            'route' => [
                'name' => 'Route Cache',
                'description' => 'Route cache files',
                'command' => 'route:clear'
            ],
            'view' => [
                'name' => 'View Cache',
                'description' => 'Compiled blade templates',
                'command' => 'view:clear'
            ],
            'all' => [
                'name' => 'All Caches',
                'description' => 'Clear all cache types at once',
                'command' => 'Multiple commands'
            ]
        ];

        return $cacheInfo;
    }
}
