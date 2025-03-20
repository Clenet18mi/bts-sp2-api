<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    public function vinyls()
    {
        return $this->belongsToMany(Vinyl::class, 'playlist_vinyls', 'playlist_id', 'vinyl_id');
    }
}
