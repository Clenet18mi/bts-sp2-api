<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $table = 'loans';

    protected $fillable = [
        'user_id',
        'copy_id',
        'loan_date',
        'due_date',
        'return_date',
        'status',
        'notes',
        'created_by_user_id'
    ];
}
