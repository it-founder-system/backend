<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['skill_id', 'category', 'text'])]
#[WithoutTimestamps]
class Question extends Model
{
    public function skill() { return $this->belongsTo(Skill::class); }
    public function options() { return $this->hasMany(QuestionOption::class); }
}