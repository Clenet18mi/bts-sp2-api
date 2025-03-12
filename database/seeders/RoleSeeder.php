<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Permissions list
        $permissions = [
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
            'vinyls_show_any'
        ];

        // Create permissions
        $permissionRecords = collect($permissions)->map(function ($permission) {
            return ['name' => $permission, 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()];
        })->toArray();

        Permission::insert($permissionRecords);

        // Roles and their corresponding permissions
        $roles = [
            'gestionnaire' => [
                'manage_users', 'manage_vinyls', 'manage_loans',
                'view_reports', 'moderate_content', 'configure_system',
                'vinyls_view_any','vinyls_show_any'
            ],
            'personnel' => [
                'manage_vinyls', 'manage_loans', 'view_reports',
                'vinyls_view_any','vinyls_show_any'
            ],
            'utilisateur' => [
                'borrow_vinyls', 'rate_vinyls',
                'vinyls_view_any','vinyls_book_any',
                'vinyls_show_any'
            ]
        ];

        // Create roles and assign permissions
        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::create(['name' => $roleName, 'guard_name' => 'web']);
            $role->givePermissionTo($rolePermissions);
        }
    }
}
