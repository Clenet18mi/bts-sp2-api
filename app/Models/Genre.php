<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    // Define the table associated with the Genre model
    protected $table = 'genres';

    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
        'description',
        'parent_genre_id',
        'vinyl_count'
    ];

    /**
     * Define the relationship with the parent genre.
     * This allows us to access the parent genre of a specific genre.
     */
    public function parentGenre()
    {
        return $this->belongsTo(Genre::class, 'parent_genre_id');
    }

    /**
     * Define the relationship with the subgenres.
     * This allows us to access all subgenres of a specific genre.
     */
    public function subGenres()
    {
        return $this->hasMany(Genre::class, 'parent_genre_id');
    }

    public function vinyl()
    {
        return $this->BelongToMany(Vinyl::class, 'vinyl_genres', '_id', 'vinyl_id');
    }
}
