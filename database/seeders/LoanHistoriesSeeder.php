<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanHistoriesSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $this->totalItems = round(count($loanIds) * 1.5);
    }

    protected function seed(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        $histories = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $histories[] = [
                'loan_id' => $loanIds[array_rand($loanIds)],
                'action' => $i === 0 ? 'loan_created' : 'loan_extended',
                'action_date' => Carbon::now(),
                'performed_by_user_id' => $userIds[array_rand($userIds)],
                'notes' => $i === 0 ? 'Création initiale du prêt' : 'Durée du prêt prolongée',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('loan_histories', $histories);
                $histories = [];
            }
        }
    }
}
