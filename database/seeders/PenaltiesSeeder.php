<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenaltiesSeeder extends Seeder
{
    public function run(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        $penalties = [];
        $penaltiesCount = round(count($loanIds) * 0.2);
        $batchSize = 500;

        for ($i = 0; $i < $penaltiesCount; $i++) {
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

            if (($i + 1) % $batchSize === 0 || $i === $penaltiesCount - 1) {
                DB::table('penalties')->insert($penalties);
                $penalties = [];
            }
        }
    }
}
