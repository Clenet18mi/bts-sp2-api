<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoansSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = DB::table('users')->pluck('id')->toArray();
        $vinylCopyIds = DB::table('vinyl_copies')->pluck('id')->toArray();

        $loans = [];
        $loanCount = round(count($vinylCopyIds) * 0.6);
        $batchSize = 500;

        for ($i = 0; $i < $loanCount; $i++) {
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

            if (($i + 1) % $batchSize === 0 || $i === $loanCount - 1) {
                DB::table('loans')->insert($loans);
                $loans = [];
            }
        }
    }
}
