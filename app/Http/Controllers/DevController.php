<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Database\Schema\Blueprint;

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
                // Disable foreign key checks
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');

                Artisan::call('migrate:reset', [
                    '--path' => 'database/migrations/' . $migration,
                    //'--step' => 1,
                    '--force' => true,
                ]);

                // Re-enable foreign key checks
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');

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

    protected function dropForeignKeys($tableName)
    {
        $foreignKeys = Schema::getConnection()
            ->getDoctrineSchemaManager()
            ->listTableForeignKeys($tableName);

        foreach ($foreignKeys as $foreignKey) {
            Schema::table($tableName, function (Blueprint $table) use ($foreignKey) {
                $table->dropForeign($foreignKey->getName());
            });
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

            $tableName = $this->mapSeederToTable($seeder);
            $rowCount = $tableName ? DB::table($tableName)->count() : 0;

            return response()->json([
                'success' => true,
                'message' => "Seeder '{$seeder}' ran successfully",
                'date' => [
                    'row' => $rowCount,
                ]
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
            if ($filename === "0001_01_01_000000_create_sessions_table.php") {
                continue;
            }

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

            // Skip excluded seeders
            if (in_array($className, ['SeederTemplate', 'DatabaseSeeder'])) {
                continue;
            }

            // Get full class name with namespace
            $seederClass = "Database\\Seeders\\{$className}";

            // Automatically map seeder to table
            $tableName = $this->mapSeederToTable($className);

            // Count rows in the table
            $rowCount = $tableName ? DB::table($tableName)->count() : 0;

            $seeders[] = [
                'name'      => $className,
                'class'    => $seederClass,
                'table'     => $tableName,
                'row_count' => $rowCount,
            ];
        }

        return $seeders;
    }

    private function mapSeederToTable($className)
    {
        $className = str_replace('Database\\Seeders\\', '', $className);
        $tableName = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $className));
        $tableName = preg_replace("/_seeder$/", "", $tableName);


        if ($className == "PlaylistVinylsSeeder") {
            $tableName = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $className));
            $tableName = preg_replace("/_seeder$/", "", $tableName);
        }

        if (Schema::hasTable($tableName)) {
            return $tableName;
        }

        return null;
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

    public function runCommand(Request $request)
    {
        $command = $request->input('command');

        // Validate and sanitize the command for security
        $allowedCommands = [
            'php artisan' => true,
            'composer' => true,
            'npm' => true,
            'php -v' => true,
            'ls' => true,
            'dir' => true,
        ];

        // Basic validation - check if command starts with allowed prefix
        $isAllowed = false;
        foreach ($allowedCommands as $prefix => $allowed) {
            if (Str::startsWith($command, $prefix)) {
                $isAllowed = true;
                break;
            }
        }

        if (!$isAllowed) {
            return response()->json([
                'success' => false,
                'message' => 'Command not allowed for security reasons',
                'output' => 'Error: This command is not allowed. Please use PHP Artisan, Composer, or NPM commands only.'
            ], 403);
        }

        try {
            // Get the base path of the Laravel application
            $basePath = base_path();

            // For PHP Artisan commands, ensure we're using the correct artisan file
            if (Str::startsWith($command, 'php artisan')) {
                // Replace "php artisan" with the full path to artisan
                $command = 'php ' . $basePath . '/artisan' . substr($command, 11);
            }

            // Execute the command in the project directory and capture output
            $fullCommand = 'cd ' . escapeshellarg($basePath) . ' && ' . $command . ' 2>&1';
            $output = shell_exec($fullCommand);

            // Clean the output for display
            $cleanOutput = htmlspecialchars($output);

            return response()->json([
                'success' => true,
                'output' => $cleanOutput
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'output' => 'Command execution failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
