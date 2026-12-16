<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTag extends Model
{	

	public function projects()
    {
        return $this->belongsToMany(Project::class);
    }

	public function tags()
    {
        return $this->belongsToMany(Tag::class);
    } 
    
}
