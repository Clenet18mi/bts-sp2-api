<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanExtensionsSeeder extends Seeder
{
    public function run(): void
    {
        $loanIds = DB::table('loans')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();

        $loanCount = round(count($loanIds) * 0.2);
        $batchSize = 500;

        $extensions = [];
        for ($i = 0; $i < $loanCount; $i++) {
            $extensions[] = [
                'loan_id' => $loanIds[array_rand($loanIds)],
                'original_due_date' => Carbon::now()->subWeeks(2),
                'new_due_date' => Carbon::now()->addWeek(),
                'reason' => 'L\'emprunteur a demandé du temps supplémentaire',
                'approved_by_user_id' => $userIds[array_rand($userIds)],
                'approved_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (($i + 1) % $batchSize === 0 || $i === $loanCount - 1) {
                DB::table('loan_extensions')->insert($extensions);
                $extensions = [];
            }
        }
    }
}
