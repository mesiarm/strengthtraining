<?php

namespace App\Livewire;

use App\Models\Exercise;
use App\Models\ExerciseType;
use Livewire\Attributes\Url;
use Livewire\Component;

class ExerciseForm extends Component
{
    #[Url]
    public $trainingId = null;

    public $selectedExercise = '';

    public $customExercise = '';

    public $series = [['reps' => '']];

    public function addSeries()
    {
        $this->series[] = ['reps' => ''];
    }

    public function submit()
    {
        $isCustom = $this->selectedExercise === 'custom';

        $this->validate([
            'trainingId' => 'required|exists:trainings,id',
            'selectedExercise' => $isCustom ? 'required' : 'required|exists:exercise_types,id',
            'customExercise' => $isCustom ? 'required|string|max:255' : 'nullable',
            'series.*.reps' => 'required|integer|min:1',
        ]);

        $typeId = $isCustom
            ? ExerciseType::firstOrCreate(['name' => trim($this->customExercise)])->id
            : $this->selectedExercise;

        Exercise::create([
            'training_id' => $this->trainingId,
            'exercise_type_id' => $typeId,
            'series_repeats' => array_map('intval', array_column($this->series, 'reps')),
        ]);

        session()->flash('message', 'Cvičenie uložené.');
        $this->reset(['selectedExercise', 'customExercise', 'series']);
    }

    public function render()
    {
        return view('livewire.exercise-form', [
            'exerciseTypes' => ExerciseType::orderBy('name')->get(),
            'exercises' => Exercise::with('type')->where('training_id', $this->trainingId)->orderBy('id')->get(),
        ]);
    }
}
