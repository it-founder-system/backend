<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['question_id', 'label'])]
#[WithoutTimestamps]
class QuestionOption extends Model
{
    public function question() { return $this->belongsTo(Question::class); }
    public function scores() { return $this->hasMany(OptionScore::class, 'option_id'); }
}