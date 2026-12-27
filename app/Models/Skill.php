<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description'])]
#[WithoutTimestamps]
class Skill extends Model
{
    public function careerPaths() { return $this->belongsToMany(CareerPath::class); }
    public function questions() { return $this->hasMany(Question::class); }
}