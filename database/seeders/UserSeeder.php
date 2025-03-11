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

        $this->createUsersWithRoles();

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Create users with specific roles and proper email format.
     */
    private function createUsersWithRoles()
    {
        $roleDistribution = [
            'gestionnaire' => 5,
            'personnel' => 80,
            'utilisateur' => 600,
        ];

        /*$roleDistribution = [
            'gestionnaire' => 1,
            'personnel' => 1,
            'utilisateur' => 1,
        ];*/

        foreach ($roleDistribution as $role => $count) {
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
