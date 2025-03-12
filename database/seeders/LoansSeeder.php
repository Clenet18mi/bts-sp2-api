<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoansSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $vinylCopyIds = DB::table('vinyl_copies')->pluck('id')->toArray();
        $this->totalItems = round(count($vinylCopyIds) * 0.6);
    }

    protected function seed(): void
    {
        $userIds = DB::table('users')->pluck('id')->toArray();
        $vinylCopyIds = DB::table('vinyl_copies')->pluck('id')->toArray();

        $loans = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $loans[] = [
                'user_id' => $userIds[array_rand($userIds)],
                'copy_id' => $vinylCopyIds[array_rand($vinylCopyIds)],
                'loan_date' => Carbon::now(),
                'due_date' => Carbon::now()->addWeeks(2),
                'return_date' => null,
                'status' => 'active',
                'notes' => 'Loan example #' . ($i + 1),
                'created_by_user_id' => $userIds[array_rand($userIds)],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('loans', $loans);
                $loans = [];
            }
        }
    }
}
