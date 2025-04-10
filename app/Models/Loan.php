<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function createdByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id', 'id');
    }

    public function copy(): BelongsTo
    {
        return $this->belongsTo(VinylCopy::class, 'copy_id', 'id');

    }

    public function penalties()
    {
        return $this->hasMany(Penalty::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
