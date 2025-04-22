<?php

namespace App\Models;

use App\Traits\HasTags;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PlaylistVinyl extends Model
{
    protected $table = 'playlist_vinyls';
    protected $fillable = [
        'playlist_id',
        'vinyl_id',
        'order'
    ];
    public function vinyls(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Vinyl::class, 'playlist_vinyls', 'playlist_id', 'vinyl_id');
    }
}
