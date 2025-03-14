<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends SeederTemplate
{
    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        // Calculate total items (permissions + roles)
        $permissions = $this->getPermissions();
        $roles = $this->getRoles();

        $this->totalItems = count($permissions) + count($roles);
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        // Create permissions
        $permissions = $this->getPermissions();
        $permissionRecords = collect($permissions)->map(function ($permission) {
            return [
                'name' => $permission,
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now()
            ];
        })->toArray();

        Permission::insert($permissionRecords);
        $this->advanceProgress(count($permissions));

        // Create roles and assign permissions
        $roles = $this->getRoles();
        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::create([
                'name' => $roleName,
                'guard_name' => 'web'
            ]);

            $role->givePermissionTo($rolePermissions);
            $this->advanceProgress(1);
        }
    }

    /**
     * Get list of permissions
     *
     * @return array
     */
    private function getPermissions(): array
    {
        return [
            'manage_users',
            'manage_vinyls',
            'manage_loans',
            'view_reports',
            'moderate_content',
            'configure_system',
            'borrow_vinyls',
            'rate_vinyls',
            'vinyls_view_any',
            'vinyls_book_any',
            'vinyls_show_any',
            'user-view-loan',
        ];
    }

    /**
     * Get roles with their corresponding permissions
     *
     * @return array
     */
    private function getRoles(): array
    {
        return [
            'gestionnaire' => [
                'manage_users', 'manage_vinyls', 'manage_loans',
                'view_reports', 'moderate_content', 'configure_system',
                'vinyls_view_any','vinyls_show_any',
                'user-view-loan'
            ],
            'personnel' => [
                'manage_vinyls', 'manage_loans', 'view_reports',
                'vinyls_view_any','vinyls_show_any',
                'user-view-loan'
            ],
            'utilisateur' => [
                'borrow_vinyls', 'rate_vinyls',
                'vinyls_view_any','vinyls_book_any',
                'vinyls_show_any', 'user-view-loan'
            ]
        ];
    }
}
