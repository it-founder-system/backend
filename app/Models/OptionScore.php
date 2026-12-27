<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['option_id', 'career_path_id', 'points'])]
#[WithoutIncrementing]
#[WithoutTimestamps]
class OptionScore extends Model
{
    protected $primaryKey = null;

    public function option() { return $this->belongsTo(QuestionOption::class, 'option_id'); }
    public function careerPath() { return $this->belongsTo(CareerPath::class); }
}