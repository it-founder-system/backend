<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'completed_at'])]
class Assessment extends Model
{
    const UPDATED_AT = null;

    protected function casts(): array
    {
        return ['completed_at' => 'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function answers() { return $this->hasMany(Answer::class); }
    public function skillResults() { return $this->hasMany(SkillResult::class); }
    public function careerResults() { return $this->hasMany(CareerResult::class); }
}