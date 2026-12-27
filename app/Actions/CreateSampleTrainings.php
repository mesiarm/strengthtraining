<?php

namespace App\Actions;

use App\Models\ExerciseType;
use App\Models\User;

class CreateSampleTrainings
{
    /** Twelve trainings over the last four weeks. Does nothing if the user already has trainings. */
    public function __invoke(User $user): void
    {
        if ($user->trainings()->exists()) {
            return;
        }

        $types = array_keys(ExerciseType::CATALOGUE);

        foreach ([27, 25, 23, 20, 18, 16, 13, 11, 9, 6, 4, 2] as $i => $daysAgo) {
            $type = $types[$i % 3];
            $training = $user->trainings()->create(['type' => $type, 'takes_place_on' => today()->subDays($daysAgo)]);
            $week = intdiv($i, 3);

            foreach (ExerciseType::CATALOGUE[$type] as $position => $name) {
                $reps = 8 + $week - intdiv($position, 2);

                $training->exercises()->create([
                    'exercise_type_id' => ExerciseType::whereNull('user_id')->where('name', $name)->value('id'),
                    'series_repeats' => [$reps + 2, $reps, $reps - 1],
                ]);
            }
        }
    }
}
