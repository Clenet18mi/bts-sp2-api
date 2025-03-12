<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends SeederTemplate
{
    /**
     * Role distribution for users
     */
    protected array $roleDistribution = [
        'gestionnaire' => 5,
        'personnel' => 80,
        'utilisateur' => 600,
    ];

    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        // Calculate total number of users to create
        $this->totalItems = array_sum($this->roleDistribution);
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        // Temporarily disable foreign key constraints for faster seeding
        Schema::disableForeignKeyConstraints();

        foreach ($this->roleDistribution as $role => $count) {
            $chunks = ceil($count / $this->batchSize);

            for ($i = 0; $i < $chunks; $i++) {
                $batchSize = min($this->batchSize, $count - ($i * $this->batchSize));
                if ($batchSize <= 0) continue;

                // Create users with the specified role
                $users = User::factory()
                    ->count($batchSize)
                    ->withRole($role)
                    ->create();

                // Advance the progress bar
                $this->advanceProgress($batchSize);
            }
        }

        Schema::enableForeignKeyConstraints();
    }
}
