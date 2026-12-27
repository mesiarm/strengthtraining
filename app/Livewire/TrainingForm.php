<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Training;

class TrainingForm extends Component
{
    public $trainings;
    public $types = ['Nohy', 'Chrbát', 'Horná časť tela'];
    public $selectedTraining = null;
    public $selectedType = 'General';

    public function mount()
    {
        $this->loadTrainings();
    }

    public function loadTrainings()
    {
        $this->trainings = Training::all();
    }

    public function createTraining()
    {
        $this->validate([
            'selectedType' => 'required|string',
        ]);

        $training = Training::create([
            'type' => $this->selectedType,
            'takes_place_on' => today(),
        ]);

        // Redirect immediately after creation:
        return redirect()->route('exercises', ['trainingId' => $training->id]);
    }

    public function updatedSelectedTraining($trainingId)
    {
        if ($trainingId) {
            $this->redirect(route('exercises', ['trainingId' => $trainingId]));
        }
    }

    public function render()
    {
        return view('livewire.training-form');
    }
}
