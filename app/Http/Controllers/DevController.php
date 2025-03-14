<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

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
                // Run the migration
                Artisan::call('migrate', [
                    '--path' => 'database/migrations/' . $migration,
                    '--force' => true,
                ]);
                $message = "Migration '{$migration}' applied successfully";
            } else {
                // Check if the table exists before attempting to rollback
                $migrationClass = $this->getMigrationClass($migration);
                $tableName = $this->getTableNameFromMigration($migrationClass);

                if ($tableName && Schema::hasTable($tableName)) {
                    // Attempt to drop foreign keys first (if any)
                    $this->dropForeignKeys($tableName);

                    // Run the rollback
                    Artisan::call('migrate:rollback', [
                        '--path' => 'database/migrations/' . $migration,
                        '--step' => 1,
                        '--force' => true,
                    ]);

                    // Verify if the table was dropped
                    if (Schema::hasTable($tableName)) {
                        throw new \Exception("Table '{$tableName}' could not be dropped.");
                    }

                    $message = "Migration '{$migration}' rolled back successfully";
                } else {
                    $message = "Table '{$tableName}' does not exist or cannot be dropped.";
                }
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

    protected function getMigrationClass($migrationFile)
    {
        $migrationPath = database_path('migrations/' . $migrationFile);
        require_once $migrationPath;

        $migrationName = str_replace('.php', '', $migrationFile);
        $migrationClass = Str::studly(implode('_', array_slice(explode('_', $migrationName), 4)));

        return $migrationClass;
    }

    protected function getTableNameFromMigration($migrationClass)
    {
        $migration = new $migrationClass;
        if (method_exists($migration, 'getTable')) {
            return $migration->getTable();
        }

        // Fallback: Extract table name from migration class name
        $migrationName = class_basename($migrationClass);
        if (preg_match('/create_(.*)_table/', $migrationName, $matches)) {
            return $matches[1];
        }

        return null;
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

        // Validate the input to ensure it's a valid class name
        if (!preg_match('/^[a-zA-Z_\x80-\xff][a-zA-Z0-9_\x80-\xff]*$/', $seeder)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid seeder class name.'
            ], 400);
        }

        // Prepend the namespace to the seeder class name
        $fullSeederClass = 'Database\\Seeders\\' . $seeder;

        try {
            Artisan::call('db:seed', [
                '--class' => $fullSeederClass,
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
