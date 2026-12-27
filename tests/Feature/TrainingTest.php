<?php

use App\Livewire\Dashboard;
use App\Livewire\TrainingDetail;
use App\Models\Exercise;
use App\Models\ExerciseType;
use App\Models\Training;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    $this->training = $this->user->trainings()->create(['type' => 'Nohy', 'takes_place_on' => today()]);
});

test('creates a training for the signed in user', function () {
    Livewire::test(Dashboard::class)->set('type', 'Chrbát')->call('createTraining')->assertHasNoErrors();

    expect($this->user->trainings()->where('type', 'Chrbát')->exists())->toBeTrue();
});

test('saves and deletes an exercise', function () {
    $type = ExerciseType::where('name', 'Drep')->sole();

    $page = Livewire::test(TrainingDetail::class, ['training' => $this->training])
        ->set('selectedExercise', (string) $type->id)
        ->set('series.0.reps', '10')
        ->call('submit')
        ->assertHasNoErrors();

    expect(Exercise::sole()->series_repeats)->toBe([10]);

    $page->call('deleteExercise', Exercise::sole()->id);

    expect(Exercise::count())->toBe(0);
});

test('keeps trainings and custom exercises private', function () {
    Livewire::test(TrainingDetail::class, ['training' => $this->training])
        ->set('selectedExercise', 'custom')
        ->set('customExercise', 'Tajný cvik')
        ->set('series.0.reps', '5')
        ->call('submit');

    $other = User::factory()->create();
    $this->actingAs($other);
    $secret = ExerciseType::where('name', 'Tajný cvik')->sole();

    $this->get(route('trainings.show', $this->training))->assertNotFound();
    expect(ExerciseType::visibleTo($other)->whereKey($secret->id)->exists())->toBeFalse();

    $own = $other->trainings()->create(['type' => 'Nohy', 'takes_place_on' => today()]);

    Livewire::test(TrainingDetail::class, ['training' => $own])
        ->set('selectedExercise', (string) $secret->id)
        ->set('series.0.reps', '5')
        ->call('submit')
        ->assertHasErrors(['selectedExercise']);
});

test('sample data is created only for an empty account', function () {
    Livewire::test(Dashboard::class)->call('createSamples');
    expect(Training::count())->toBe(1);

    $this->actingAs($fresh = User::factory()->create());
    Livewire::test(Dashboard::class)->call('createSamples')->call('createSamples');

    expect($fresh->trainings()->count())->toBe(12);
});

test('deleting an account removes its trainings and exercises', function () {
    $this->training->delete();
    app(App\Actions\CreateSampleTrainings::class)($this->user);

    $this->user->delete();

    expect(Training::count())->toBe(0)->and(Exercise::count())->toBe(0);
});
