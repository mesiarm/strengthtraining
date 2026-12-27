<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ExerciseType extends Model
{
    /** Shared exercises available to everyone, grouped by training type. */
    public const CATALOGUE = [
        'Nohy' => ['Drep', 'Mŕtvy ťah', 'Výpady', 'Leg press'],
        'Chrbát' => ['Zhyby', 'Príťahy v predklone', 'Sťahovanie kladky', 'Veslovanie na kladke'],
        'Horná časť tela' => ['Tlak na lavičke', 'Tlak nad hlavu', 'Kľuky na bradlách', 'Bicepsový zdvih'],
    ];

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $query->where(fn (Builder $q) => $q->whereNull('user_id')->orWhere('user_id', $user->id));
    }
}
