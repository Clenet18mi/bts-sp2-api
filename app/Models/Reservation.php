<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    public function vinyls(){
        return $this->belongsTo(Vinyl::class,'vinyl_id');
    }
}
