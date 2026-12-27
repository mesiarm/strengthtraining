<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    public const TYPES = ['Nohy', 'Chrbát', 'Horná časť tela'];

    protected $casts = [
        'takes_place_on' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exercises()
    {
        return $this->hasMany(Exercise::class);
    }
}
