<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Hobby;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Tag;

class PortfolioController extends Controller
{
    public function projects()
    {
        return Project::with(['tags:key,name,description', 'partner'])
            ->latest()
            ->get();
    }

    public function tags()
    {
        return Tag::all();
    }

    public function attributes()
    {
        return Attribute::all();
    }

    public function skills()
    {
        return Skill::all();
    }

    public function partners()
    {
        return Partner::all();
    }

    public function hobbies()
    {
        return Hobby::all();
    }
}
