<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
	use SoftDeletes;

	public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    } 
}
