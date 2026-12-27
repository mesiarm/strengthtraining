<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    protected $casts = [
        'takes_place_on' => 'date',
    ];

    public function exercises()
    {
        return $this->hasMany(Exercise::class);
    }

    public function __toString()
    {
        return $this->type . ' - ' . $this->takes_place_on->format('d.m.Y');
    }
}
