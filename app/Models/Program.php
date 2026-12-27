<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['university_id', 'name', 'degree', 'tuition_fee', 'requirements'])]
#[WithoutTimestamps]
class Program extends Model
{
    public function university() { return $this->belongsTo(University::class); }
    public function careerPaths() { return $this->belongsToMany(CareerPath::class); }
}