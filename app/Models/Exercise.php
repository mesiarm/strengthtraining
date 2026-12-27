<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $casts = [
        'series_repeats' => 'array',
    ];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function type()
    {
        return $this->belongsTo(ExerciseType::class, 'exercise_type_id');
    }
}
