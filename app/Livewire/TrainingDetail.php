<?php

namespace App\Livewire;

use App\Models\Exercise;
use App\Models\ExerciseType;
use App\Models\Training;
use Illuminate\Validation\Rule;
use Livewire\Component;

class TrainingDetail extends Component
{
    public Training $training;

    public $selectedExercise = '';

    public $customExercise = '';

    public $series = [['reps' => '']];

    public function mount(Training $training)
    {
        abort_unless($training->user_id === auth()->id(), 404);
    }

    public function addSeries()
    {
        $this->series[] = ['reps' => ''];
    }

    public function removeSeries(int $index)
    {
        if (count($this->series) > 1) {
            array_splice($this->series, $index, 1);
        }
    }

    public function submit()
    {
        $isCustom = $this->selectedExercise === 'custom';
        $visible = Rule::exists('exercise_types', 'id')
            ->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', auth()->id()));

        $this->validate([
            'selectedExercise' => $isCustom ? ['required'] : ['required', $visible],
            'customExercise' => $isCustom ? ['required', 'string', 'max:255'] : ['nullable'],
            'series' => ['required', 'array', 'max:20'],
            'series.*.reps' => ['required', 'integer', 'min:1', 'max:1000'],
        ], attributes: [
            'selectedExercise' => 'cvičenie',
            'customExercise' => 'názov cvičenia',
            'series.*.reps' => 'počet opakovaní',
        ]);

        $this->training->exercises()->create([
            'exercise_type_id' => $isCustom ? $this->customTypeId() : $this->selectedExercise,
            'series_repeats' => array_map('intval', array_column($this->series, 'reps')),
        ]);

        session()->flash('message', 'Cvičenie uložené.');
        $this->reset(['selectedExercise', 'customExercise', 'series']);
    }

    public function deleteExercise(int $id)
    {
        $this->training->exercises()->whereKey($id)->delete();
    }

    public function deleteTraining()
    {
        $this->training->exercises()->delete();
        $this->training->delete();

        return $this->redirectRoute('dashboard', navigate: true);
    }

    private function customTypeId(): int
    {
        $name = trim($this->customExercise);

        $type = ExerciseType::visibleTo(auth()->user())->where('name', $name)->first()
            ?? ExerciseType::create(['name' => $name, 'user_id' => auth()->id()]);

        return $type->id;
    }

    public function render()
    {
        return view('livewire.training-detail', [
            'exerciseTypes' => ExerciseType::visibleTo(auth()->user())->orderBy('name')->get(),
            'exercises' => Exercise::with('type')->where('training_id', $this->training->id)->orderBy('id')->get(),
        ])->title($this->training->type);
    }
}
