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
            'review-view-any',
            'review-read',
            'review-create',
            'review-update',
            'review-delete',
            'review-restore',
            'review-force-delete',

            'vinyl-view-any',
            'vinyl-read',
            'vinyl-create',
            'vinyl-update',
            'vinyl-delete',
            'vinyl-restore',
            'vinyl-force-delete',

            'vinyl-copy-view-any',
            'vinyl-copy-read',
            'vinyl-copy-create',
            'vinyl-copy-update',
            'vinyl-copy-delete',
            'vinyl-copy-restore',
            'vinyl-copy-force-delete',

            'loan-view-any',
            'loan-read',
            'loan-create',
            'loan-update',
            'loan-delete',
            'loan-restore',
            'loan-force-delete',

            'genre-view-any',
            'genre-read',

            'playlist-view-any',
            'playlist-read',
            'playlist-create',
            'playlist-update',
            'playlist-delete',

            'user-view-any',
            'user-read',
            'user-create',
            'user-update',
            'user-delete',
            'user-restore',
            'user-force-delete',

            'reservation-view-any',
            'reservation-read',
            'reservation-create',
            'reservation-update',
            'reservation-delete',
            'reservation-restore',
            'reservation-force-delete',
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
            // TODO DO NOT LET EVERYONE WITH EVERY RIGHT !
            'gestionnaire' => [
                'review-view-any',
                'review-read',
                'review-create',
                'review-update',
                'review-delete',
                'review-restore',
                'review-force-delete',

                'vinyl-view-any',
                'vinyl-read',
                'vinyl-create',
                'vinyl-update',
                'vinyl-delete',
                'vinyl-restore',
                'vinyl-force-delete',

                'vinyl-copy-view-any',
                'vinyl-copy-read',
                'vinyl-copy-create',
                'vinyl-copy-update',
                'vinyl-copy-delete',
                'vinyl-copy-restore',
                'vinyl-copy-force-delete',

                'loan-view-any',
                'loan-read',
                'loan-create',
                'loan-update',
                'loan-delete',
                'loan-restore',
                'loan-force-delete',

                'genre-view-any',
                'genre-read',

                'playlist-view-any',
                'playlist-read',
                'playlist-create',
                'playlist-update',
                'playlist-delete',

                'user-view-any',
                'user-read',
                'user-create',
                'user-update',
                'user-delete',
                'user-restore',
                'user-force-delete',
            ],

            'personnel' => [
                'review-view-any',
                'review-read',
                'review-create',
                'review-update',
                'review-delete',
                'review-restore',
                'review-force-delete',

                'vinyl-view-any',
                'vinyl-read',
                'vinyl-create',
                'vinyl-update',
                'vinyl-delete',
                'vinyl-restore',
                'vinyl-force-delete',

                'vinyl-copy-view-any',
                'vinyl-copy-read',
                'vinyl-copy-create',
                'vinyl-copy-update',
                'vinyl-copy-delete',
                'vinyl-copy-restore',
                'vinyl-copy-force-delete',

                'loan-view-any',
                'loan-read',
                'loan-create',
                'loan-update',
                'loan-delete',
                'loan-restore',
                'loan-force-delete',

                'genre-view-any',
                'genre-read',

                'playlist-view-any',
                'playlist-read',
                'playlist-create',
                'playlist-update',
                'playlist-delete',

                'user-view-any',
                'user-read',
                'user-create',
                'user-update',
                'user-delete',
                'user-restore',
                'user-force-delete',
            ],

            'utilisateur' => [
                'review-view-any',
                'review-read',
                'review-create',
                'review-update',
                'review-delete',
                'review-restore',
                'review-force-delete',

                'vinyl-view-any',
                'vinyl-read',
                'vinyl-create',
                'vinyl-update',
                'vinyl-delete',
                'vinyl-restore',
                'vinyl-force-delete',

                'vinyl-copy-view-any',
                'vinyl-copy-read',
                'vinyl-copy-create',
                'vinyl-copy-update',
                'vinyl-copy-delete',
                'vinyl-copy-restore',
                'vinyl-copy-force-delete',

                'loan-view-any',
                'loan-read',
                'loan-create',
                'loan-update',
                'loan-delete',
                'loan-restore',
                'loan-force-delete',

                'genre-view-any',
                'genre-read',

                'playlist-view-any',
                'playlist-read',
                'playlist-create',
                'playlist-update',
                'playlist-delete',

                'user-view-any',
                'user-read',
                'user-create',
                'user-update',
                'user-delete',
                'user-restore',
                'user-force-delete',

                'reservation-read',
                'reservation-create',
                'reservation-delete',
                'reservation-update',
            ]
        ];
    }
}
