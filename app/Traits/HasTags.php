<?php

namespace App\Traits;

use App\Models\Tag;

trait HasTags{
    public function tags()
    {
        return $this->morphToMany(Tag::class,'vinyl_tags','vinyl_id','tag_id');
    }

}
