<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; // Import Spatie's Role model
use Spatie\Permission\Models\Permission; // Import Spatie's Permission model
use App\Models\User; // Import the User model
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();

        // Create permissions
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

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $gestionnaire = Role::create(['name' => 'gestionnaire']);
        $personnel = Role::create(['name' => 'personnel']);
        $utilisateur = Role::create(['name' => 'utilisateur']);

        $gestionnaire->givePermissionTo([
            'manage_users', 'manage_vinyls', 'manage_loans',
            'view_reports', 'moderate_content', 'configure_system'
        ]);

        $personnel->givePermissionTo([
            'manage_vinyls', 'manage_loans', 'view_reports'
        ]);

        $utilisateur->givePermissionTo([
            'borrow_vinyls', 'rate_vinyls'
        ]);

        $numUsers = rand(20, 900);

        $roles = ['gestionnaire', 'personnel', 'utilisateur'];

        for ($i = 0; $i < $numUsers; $i++) {
            $randomRole = $roles[array_rand($roles)];

            User::factory()
                ->withRole($randomRole)
                ->create();
        }
    }
}
