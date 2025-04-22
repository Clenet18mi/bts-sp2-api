<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable =[
        'deleted_at',
        'vinyl_id',
        'user_id',
        'expiration_date',
        'status',
        'reservation_date',
        'priority',
        'notes'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function vinyl(): BelongsTo
    {
        return $this->belongsTo(Vinyl::class, 'vinyl_id', 'id');
    }

}
