<?php

namespace App\Livewire;

use App\Actions\CreateSampleTrainings;
use App\Models\Exercise;
use App\Models\Training;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Dashboard extends Component
{
    public string $type = Training::TYPES[0];

    public string $date = '';

    public function mount()
    {
        $this->date = today()->toDateString();
    }

    public function createTraining()
    {
        $this->validate([
            'type' => ['required', Rule::in(Training::TYPES)],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $training = auth()->user()->trainings()->create(['type' => $this->type, 'takes_place_on' => $this->date]);

        return $this->redirectRoute('trainings.show', $training, navigate: true);
    }

    public function createSamples(CreateSampleTrainings $createSamples)
    {
        $createSamples(auth()->user());
    }

    public function render()
    {
        $trainings = auth()->user()->trainings()
            ->with('exercises.type')
            ->orderByDesc('takes_place_on')
            ->orderByDesc('id')
            ->get();

        $exercises = $trainings->flatMap->exercises;

        return view('livewire.dashboard', [
            'trainings' => $trainings,
            'stats' => [
                'Tréningy' => $trainings->count(),
                'Cvičenia' => $exercises->count(),
                'Opakovania' => $exercises->sum(fn (Exercise $exercise) => array_sum($exercise->series_repeats)),
            ],
        ])->title('Moje tréningy');
    }
}
