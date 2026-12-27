<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description'])]
#[WithoutTimestamps]
class CareerPath extends Model
{
    public function programs() { return $this->belongsToMany(Program::class); }
    public function skills() { return $this->belongsToMany(Skill::class); }
    public function roadmapSteps() { return $this->hasMany(RoadmapStep::class)->orderBy('position'); }
}