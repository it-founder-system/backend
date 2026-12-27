<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['assessment_id', 'skill_id', 'score'])]
#[WithoutIncrementing]
#[WithoutTimestamps]
class SkillResult extends Model
{
    protected $primaryKey = null;

    public function assessment() { return $this->belongsTo(Assessment::class); }
    public function skill() { return $this->belongsTo(Skill::class); }
}