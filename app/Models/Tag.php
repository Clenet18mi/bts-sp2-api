<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{

    use HasFactory;

    protected $table = 'tags';
    protected $fillable=[];

    public function vinyls()
    {
        return $this->belongsToMany(Vinyl::class,'vinyl_tags','tag_id','vinyl_id');
    }
}
