<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends SeederTemplate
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
            'rate-view-any',
            'rate-read',
            'rate-create',
            'rate-update',
            'rate-delete',
            'rate-restore',
            'rate-force-delete',

            'vinyls-view-any',
            'vinyls-read',
            'vinyls-create',
            'vinyls-update',
            'vinyls-delete',
            'vinyls-restore',
            'vinyls-force-delete',

            'loan-view-any',
            'loan-read',
            'loan-create',

            'genres-view-any',
            'genres-read',

            'playlist-view-any',
            'playlist-read',
            'playlist-create',
            'playlist-update',
            'playlist-delete',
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
                'vinyls-view-any',
                'vinyls-read',

                'loan-view-any',
                'loan-read'
            ],
            'personnel' => [
                'vinyls-view-any',
                'vinyls-read',
                'vinyls-create',
                'vinyls-update',
                'vinyls-delete',

                'genres-view-any',
                'genres-read'
            ],
            'utilisateur' => [
                'vinyls-view-any',
                'vinyls-read',

                'genres-view-any',
                'genres-read',

                'playlist-view-any',
                'playlist-read',
            ]
        ];
    }
}
