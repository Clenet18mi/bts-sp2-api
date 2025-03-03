<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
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
        Permission::query()->delete();
        Role::query()->delete();
        User::query()->delete();

        $permissions = [
            'manage_users',
            'manage_vinyls',
            'manage_loans',
            'view_reports',
            'moderate_content',
            'configure_system',
            'borrow_vinyls',
            'rate_vinyls'
        ];

        $permissionRecords = collect($permissions)->map(function ($permission) {
            return ['name' => $permission, 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()];
        })->toArray();

        Permission::insert($permissionRecords);

        // Create roles with permissions
        $roles = [
            'gestionnaire' => [
                'manage_users', 'manage_vinyls', 'manage_loans',
                'view_reports', 'moderate_content', 'configure_system'
            ],
            'personnel' => [
                'manage_vinyls', 'manage_loans', 'view_reports'
            ],
            'utilisateur' => [
                'borrow_vinyls', 'rate_vinyls'
            ]
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::create(['name' => $roleName, 'guard_name' => 'web']);
            $role->givePermissionTo($rolePermissions);
        }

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
            //'gestionnaire' => 5,
            'personnel' => 1,
            //'personnel' => 15,
            'utilisateur' => 1,
            //'utilisateur' => 500,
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
