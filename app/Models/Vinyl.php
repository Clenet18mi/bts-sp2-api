<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vinyl extends Model
{
    public function genre(){
        return $this->belongsTo(Genre::class,'genre_id');
    }
    public function artist(){
        return $this->belongsTo(Artist::class,'artist_id','',',');
    }

}
