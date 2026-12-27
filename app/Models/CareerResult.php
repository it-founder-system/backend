<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['assessment_id', 'career_path_id', 'score'])]
#[WithoutIncrementing]
#[WithoutTimestamps]
class CareerResult extends Model
{
    protected $primaryKey = null;

    public function assessment() { return $this->belongsTo(Assessment::class); }
    public function careerPath() { return $this->belongsTo(CareerPath::class); }
}