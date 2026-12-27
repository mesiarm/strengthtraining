<?php

use App\Livewire\ExerciseForm;
use App\Models\Exercise;
use App\Models\ExerciseType;
use App\Models\Training;
use Livewire\Livewire;

beforeEach(function () {
    $this->training = Training::create(['type' => 'Nohy', 'takes_place_on' => today()]);
});

test('saves an exercise of an existing type and lists it', function () {
    $type = ExerciseType::create(['name' => 'Drep']);

    Livewire::test(ExerciseForm::class)
        ->set('trainingId', $this->training->id)
        ->set('selectedExercise', (string) $type->id)
        ->set('series.0.reps', '10')
        ->call('addSeries')
        ->set('series.1.reps', '8')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSee('Drep: 10, 8');

    expect(Exercise::sole()->series_repeats)->toBe([10, 8]);
});

test('creates a custom exercise type only once', function () {
    foreach ([1, 2] as $attempt) {
        Livewire::test(ExerciseForm::class)
            ->set('trainingId', $this->training->id)
            ->set('selectedExercise', 'custom')
            ->set('customExercise', 'Výpady')
            ->set('series.0.reps', '12')
            ->call('submit')
            ->assertHasNoErrors();
    }

    expect(ExerciseType::count())->toBe(1)
        ->and(Exercise::count())->toBe(2);
});

test('rejects missing exercise and repetitions', function () {
    Livewire::test(ExerciseForm::class)
        ->set('trainingId', $this->training->id)
        ->call('submit')
        ->assertHasErrors(['selectedExercise', 'series.0.reps']);

    expect(Exercise::count())->toBe(0);
});

test('exercises page reads the training from the url', function () {
    $this->get(route('exercises', ['trainingId' => $this->training->id]))
        ->assertOk()
        ->assertDontSee('Najskôr vyber tréning.');
});
