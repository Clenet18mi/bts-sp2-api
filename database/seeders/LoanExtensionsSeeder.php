<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanExtensionsSeeder extends SeederTemplate
{
    /**
     * Prepare the seeder by calculating total items
     */
    protected function prepare(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $this->totalItems = intval(round(count($loanIds) * 0.2)); // 20% of total loans
    }

    /**
     * Actual seeding logic
     */
    protected function seed(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        $loanExtensions = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $loanExtensions[] = [
                'loan_id' => $loanIds[array_rand($loanIds)],
                'original_due_date' => Carbon::now()->subWeeks(2),
                'new_due_date' => Carbon::now()->addWeek(),
                'reason' => 'L\'emprunteur a demandé du temps supplémentaire',
                'approved_by_user_id' => $userIds[array_rand($userIds)],
                'approved_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('loan_extensions', $loanExtensions); // Using the batchInsert method
                $loanExtensions = []; // Reset the array for the next batch
            }
        }
    }
}
