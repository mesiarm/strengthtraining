<div style="max-width:500px; margin: 20px auto; padding:20px; border:1px solid #ccc; border-radius:8px; font-family: Arial, sans-serif;">

    <h2 style="text-align:center;">Pridať cvičenie</h2>

    @if(session()->has('message'))
        <div style="background:#d4edda; color:#155724; padding:10px; margin-bottom:15px; border-radius:4px;">
            {{ session('message') }}
        </div>
    @endif

    @if(!$trainingId)
        <div style="color: #b00; text-align:center; margin-bottom: 15px;">
            Najskôr vyber tréning.
        </div>
    @endif

    @if($errors->any())
        <div style="color:#b00; margin-bottom:15px;">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form wire:submit.prevent="submit">
        <label for="exercise">Cvičenie:</label>
        <select id="exercise" wire:model.live="selectedExercise" style="width:100%; padding:8px; font-size:16px; margin-bottom:10px; border-radius:4px; border:1px solid #ccc;" @if(!$trainingId) disabled @endif>
            <option value="">-- Vyber cvičenie --</option>
            @foreach($exerciseTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
            @endforeach
            <option value="custom">Iné</option>
        </select>

        @if($selectedExercise === 'custom')
            <input type="text" wire:model="customExercise" placeholder="Názov vlastného cvičenia" style="width:100%; padding:8px; font-size:16px; margin-bottom:10px; border-radius:4px; border:1px solid #ccc;" @if(!$trainingId) disabled @endif>
        @endif

        <div>
            @foreach($series as $index => $serie)
                <input type="number" wire:model="series.{{ $index }}.reps" placeholder="Počet opakovaní pre sériu {{ $index + 1 }}" style="width:100%; padding:8px; font-size:16px; margin-bottom:8px; border-radius:4px; border:1px solid #ccc;" @if(!$trainingId) disabled @endif>
            @endforeach
        </div>

        <button type="button" wire:click="addSeries" style="background:#007bff; color:#fff; border:none; padding:10px 15px; border-radius:4px; cursor:pointer; margin-right:10px;" @if(!$trainingId) disabled @endif>Pridať sériu</button>
        <button type="submit" style="background:#28a745; color:#fff; border:none; padding:10px 15px; border-radius:4px; cursor:pointer;" @if(!$trainingId) disabled @endif>Uložiť</button>
    </form>

    @if($exercises->isNotEmpty())
        <h3 style="margin-top:20px;">Odcvičené v tomto tréningu</h3>
        <ul>
            @foreach($exercises as $exercise)
                <li wire:key="exercise-{{ $exercise->id }}">{{ $exercise->type->name }}: {{ implode(", ", $exercise->series_repeats) }}</li>
            @endforeach
        </ul>
    @endif
</div>
