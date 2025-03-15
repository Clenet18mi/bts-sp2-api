<?php

namespace App\Traits;

use App\Models\Tag;

trait HasTags{

    //TODO a voir si on a le temps
   /* public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable', 'vinyl_tags', 'vinyl_id', 'tag_id');
    }
   */

    public function tags()
    {
        return $this->belongsToMany(Tag::class,'vinyl_tags','vinyl_id','tag_id');
    }

}
