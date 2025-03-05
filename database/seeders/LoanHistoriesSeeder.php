<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanHistoriesSeeder extends Seeder
{
    public function run(): void
    {
        $loans = DB::table('loans')->pluck('id');
        $users = DB::table('users')->pluck('id');

        $histories = [
            [
                'loan_id' => $loans->random(),
                'action' => 'loan_created',
                'action_date' => Carbon::now(),
                'performed_by_user_id' => $users->random(),
                'notes' => 'Initial loan creation',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'loan_id' => $loans->random(),
                'action' => 'loan_extended',
                'action_date' => Carbon::now(),
                'performed_by_user_id' => $users->random(),
                'notes' => 'Loan duration extended',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('loan_histories')->insert($histories);
    }
}
