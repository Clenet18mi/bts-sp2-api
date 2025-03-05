<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenaltiesSeeder extends Seeder
{
    public function run(): void
    {
        $loans = DB::table('loans')->pluck('id');
        $users = DB::table('users')->pluck('id');

        $penalties = [
            [
                'user_id' => $users->random(),
                'loan_id' => $loans->random(),
                'type' => 'late_return',
                'amount' => 10.50,
                'reason' => 'Vinyl returned after due date',
                'issue_date' => Carbon::now(),
                'due_date' => Carbon::now()->addDays(7),
                'status' => 'pending',
                'issued_by_user_id' => $users->random(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('penalties')->insert($penalties);
    }
}
