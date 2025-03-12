<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenaltiesSeeder extends SeederTemplate
{
    protected function prepare(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $this->totalItems = round(count($loanIds) * 0.2);
    }

    protected function seed(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        $penalties = [];

        for ($i = 0; $i < $this->totalItems; $i++) {
            $penalties[] = [
                'user_id' => $userIds[array_rand($userIds)],
                'loan_id' => $loanIds[array_rand($loanIds)],
                'type' => 'late_return',
                'amount' => 10.50,
                'reason' => 'Vinyle retourné après la date limite',
                'issue_date' => Carbon::now(),
                'due_date' => Carbon::now()->addDays(7),
                'status' => 'pending',
                'issued_by_user_id' => $userIds[array_rand($userIds)],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (($i + 1) % $this->batchSize === 0 || $i === $this->totalItems - 1) {
                $this->batchInsert('penalties', $penalties);
                $penalties = [];
            }
        }
    }
}
