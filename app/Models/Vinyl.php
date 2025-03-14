<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vinyl extends Model
{
    protected $table = 'vinyls';
    protected $fillable = [
        'id',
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
        'is_active'
    ];
}
