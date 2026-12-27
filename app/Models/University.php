<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'website', 'address', 'city', 'province', 'country', 'latitude', 'longitude'])]
#[WithoutTimestamps]
class University extends Model
{
    protected function casts(): array
    {
        return ['latitude' => 'float', 'longitude' => 'float'];
    }

    public function programs() { return $this->hasMany(Program::class); }
    public function users() { return $this->hasMany(User::class); }
}