<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutIncrementing;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['assessment_id', 'question_id', 'option_id'])]
#[WithoutIncrementing]
#[WithoutTimestamps]
class Answer extends Model
{
    protected $primaryKey = null;

    public function assessment() { return $this->belongsTo(Assessment::class); }
    public function question() { return $this->belongsTo(Question::class); }
    public function option() { return $this->belongsTo(QuestionOption::class, 'option_id'); }
}