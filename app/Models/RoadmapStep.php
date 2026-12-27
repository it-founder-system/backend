<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['career_path_id', 'skill_id', 'position', 'title', 'resource_url'])]
#[WithoutTimestamps]
class RoadmapStep extends Model
{
    public function careerPath() { return $this->belongsTo(CareerPath::class); }
    public function skill() { return $this->belongsTo(Skill::class); }
}