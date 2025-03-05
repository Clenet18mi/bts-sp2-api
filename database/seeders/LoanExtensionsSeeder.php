<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanExtensionsSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing loans
        $loans = DB::table('loans')->pluck('id');
        $users = DB::table('users')->pluck('id');

        $extensions = [
            [
                'loan_id' => $loans->random(),
                'original_due_date' => Carbon::now()->subWeeks(2),
                'new_due_date' => Carbon::now()->addWeek(),
                'reason' => 'Borrower requested additional time',
                'approved_by_user_id' => $users->random(),
                'approved_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('loan_extensions')->insert($extensions);
    }
}
