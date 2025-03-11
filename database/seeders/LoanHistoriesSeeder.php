<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanHistoriesSeeder extends Seeder
{
    public function run(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        $histories = [];
        $historyCount = round(count($loanIds) * 1.5);
        $batchSize = 500;

        for ($i = 0; $i < $historyCount; $i++) {
            $histories[] = [
                'loan_id' => $loanIds[array_rand($loanIds)],
                'action' => $i === 0 ? 'loan_created' : 'loan_extended',
                'action_date' => Carbon::now(),
                'performed_by_user_id' => $userIds[array_rand($userIds)],
                'notes' => $i === 0 ? 'Création initiale du prêt' : 'Durée du prêt prolongée',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // Insert in batches to avoid memory issues
            if (($i + 1) % $batchSize === 0 || $i === $historyCount - 1) {
                DB::table('loan_histories')->insert($histories);
                $histories = [];
            }
        }
    }
}
