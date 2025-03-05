<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Temporarily disable foreign key constraints for faster seeding
        Schema::disableForeignKeyConstraints();

        // Clear existing data to prevent conflicts
        DB::table('model_has_roles')->truncate();
        DB::table('role_has_permissions')->truncate();
        User::query()->delete();

        // Create users with role-specific counts
        $this->createUsersWithRoles();

        // Re-enable foreign key constraints
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Create users with specific roles and proper email format.
     */
    private function createUsersWithRoles()
    {
        $roleDistribution = [
            'gestionnaire' => 1,
            'personnel' => 1,
            'utilisateur' => 1,
        ];

        foreach ($roleDistribution as $role => $count) {
            // Process in chunks of 20 for better memory management
            $chunks = ceil($count / 20);

            for ($i = 0; $i < $chunks; $i++) {
                $batchSize = min(20, $count - ($i * 20));

                if ($batchSize <= 0) continue;

                User::factory()
                    ->count($batchSize)
                    ->withRole($role)
                    ->create();
            }
        }
    }
}
