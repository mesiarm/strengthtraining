<div
    x-data="{
        selectedTraining: @entangle('selectedTraining'),
        init() {
            if (!this.selectedTraining && {{ count($trainings) }} > 0) {
                this.selectedTraining = '{{ $trainings->first()?->id }}';
            }
        }
    }"
    x-init="init"
    style="max-width:400px; margin: 20px auto; padding:20px; border:1px solid #ccc; border-radius:8px; font-family: Arial, sans-serif;"
>

    <h2 style="text-align:center; color:#333;">Vyber tréning alebo vytvor nový</h2>

    <div style="margin-bottom:15px;">
        <select
            wire:model="selectedTraining"
            x-model="selectedTraining"
            x-data
            @change="$wire.set('selectedTraining', $event.target.value)"
            style="width: 100%; padding:8px; font-size:16px; border-radius:4px; border:1px solid #ccc;"
        >
            <option value="">-- Vyber tréning --</option>
            @foreach($trainings as $training)
                <option value="{{ $training->id }}">{{ $training }}</option>
            @endforeach
        </select>
    </div>

    <div x-show="!selectedTraining" style="margin-bottom:15px;">
        <label>Typ tréningu:</label>
        <select wire:model="selectedType" style="width:100%; padding:8px; font-size:16px; margin-bottom:10px; border-radius:4px; border:1px solid #ccc;">
            <option value="">-- Vyber typ tréningu --</option>
            @foreach($types as $type)
                <option value="{{ $type }}">{{ $type }}</option>
            @endforeach
        </select>

        <input type="text" wire:model="newTrainingName" placeholder="Názov tréningu" style="width:100%; padding:8px; font-size:16px; margin-bottom:10px; border-radius:4px; border:1px solid #ccc;">

        <form wire:submit.prevent="createTraining" style="display:flex; gap:8px;">
            <button type="submit" style="padding:8px 12px; background:#28a745; color:#fff; border:none; border-radius:4px; cursor:pointer;">Vytvoriť</button>
        </form>

        @error('newTrainingName')
        <div style="color:red; margin-top:8px;">{{ $message }}</div>
        @enderror
    </div>
</div>
