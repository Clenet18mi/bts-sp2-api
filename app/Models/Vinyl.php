<?php

namespace App\Models;

use App\Traits\HasTags;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vinyl extends Model
{
    use HasTags;

    protected $table = 'vinyls';
    protected $fillable = [
        'catalog_number',
        'title',
        'album',
        'description',
        'release_date',
        'edition',
        'format',
        'duration_minutes',
        'dimensions',
        'weight',
        'cover_condition',
        'track_list',
        'is_active',
        'avg_rating',
        'deleted_at'
    ];


    public function genres()
    {
        return $this->belongsToMany(Genre::class,'vinyl_genres','vinyl_id','genre_id');
    }
    public function artists()
    {
        return $this->belongsToMany(Artist::class,'vinyl_artists','vinyl_id','artist_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class,'vinyl_categories','vinyl_id','category_id');
    }

    public function publishers()
    {
        return $this->belongsToMany(Publisher::class,'vinyl_publishers','vinyl_id','publisher_id');
    }

    public function copies() :hasMany
    {
        return $this->hasMany(VinylCopy::class);
    }


}
