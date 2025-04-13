<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Review extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'vinyl_id',
        'user_id',
        'rating',
        'content',
        'is_approved',
    ];

    /**
     * Get the vinyl that this review belongs to.
     */
    public function vinyl()
    {
        return $this->belongsTo(Vinyl::class);
    }

    /**
     * Get the user who wrote this review.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
