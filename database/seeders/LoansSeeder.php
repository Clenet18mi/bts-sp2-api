<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoansSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->pluck('id');
        $vinylCopies = DB::table('vinyl_copies')->pluck('id');

        $loans = [
            [
                'user_id' => $users->random(),
                'copy_id' => $vinylCopies->random(),
                'loan_date' => Carbon::now(),
                'due_date' => Carbon::now()->addWeeks(2),
                'return_date' => null,
                'status' => 'active',
                'notes' => 'First loan example',
                'created_by_user_id' => $users->random(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'user_id' => $users->random(),
                'copy_id' => $vinylCopies->random(),
                'loan_date' => Carbon::now()->subWeek(),
                'due_date' => Carbon::now()->addWeek(),
                'return_date' => null,
                'status' => 'active',
                'notes' => 'Second loan example',
                'created_by_user_id' => $users->random(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ];

        DB::table('loans')->insert($loans);
    }
}
