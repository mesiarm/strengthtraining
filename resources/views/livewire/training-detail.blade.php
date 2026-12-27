<div class="mx-auto w-full max-w-3xl space-y-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <flux:link :href="route('dashboard')" wire:navigate class="text-sm">&larr; Späť na prehľad</flux:link>
            <flux:heading size="xl" level="1" class="mt-2">{{ $training->type }}</flux:heading>
            <flux:subheading>{{ $training->takes_place_on->format('d.m.Y') }}</flux:subheading>
        </div>
        <flux:button variant="ghost" size="sm" icon="trash" wire:click="deleteTraining"
            wire:confirm="Naozaj zmazať celý tréning aj s cvičeniami?">Zmazať tréning</flux:button>
    </div>

    <form wire:submit="submit" class="space-y-4 rounded-xl border border-zinc-200 p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading size="lg">Pridať cvičenie</flux:heading>

        @if (session()->has('message'))
            <div class="rounded-lg bg-green-100 px-4 py-2 text-sm text-green-800 dark:bg-green-950 dark:text-green-300">{{ session('message') }}</div>
        @endif

        <flux:select wire:model.live="selectedExercise" label="Cvičenie">
            <option value="">Vyber cvičenie</option>
            @foreach ($exerciseTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
            @endforeach
            <option value="custom">Iné…</option>
        </flux:select>

        @if ($selectedExercise === 'custom')
            <flux:input wire:model="customExercise" label="Názov vlastného cvičenia" />
        @endif

        <div class="space-y-2">
            <flux:label>Opakovania v sériách</flux:label>
            @foreach ($series as $index => $serie)
                <div wire:key="series-{{ $index }}">
                    <div class="flex items-center gap-2">
                        <span class="w-16 shrink-0 text-sm text-zinc-500 dark:text-zinc-400">Séria {{ $index + 1 }}</span>
                        <flux:input wire:model="series.{{ $index }}.reps" type="number" min="1" inputmode="numeric" />
                        @if (count($series) > 1)
                            <flux:button variant="ghost" icon="x-mark" wire:click="removeSeries({{ $index }})" aria-label="Odobrať sériu" />
                        @endif
                    </div>
                    <flux:error name="series.{{ $index }}.reps" />
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap gap-2">
            <flux:button icon="plus" wire:click="addSeries">Pridať sériu</flux:button>
            <flux:button type="submit" variant="primary">Uložiť cvičenie</flux:button>
        </div>
    </form>

    <section class="space-y-3">
        <flux:heading size="lg">Odcvičené</flux:heading>

        @forelse ($exercises as $exercise)
            <div wire:key="exercise-{{ $exercise->id }}" class="flex items-center justify-between gap-4 rounded-xl border border-zinc-200 p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div>
                    <div class="font-medium">{{ $exercise->type->name }}</div>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($exercise->series_repeats as $reps)
                            <flux:badge color="orange">{{ $reps }}×</flux:badge>
                        @endforeach
                    </div>
                </div>
                <flux:button variant="ghost" size="sm" icon="trash" aria-label="Zmazať cvičenie"
                    wire:click="deleteExercise({{ $exercise->id }})" wire:confirm="Zmazať toto cvičenie?" />
            </div>
        @empty
            <flux:subheading>Zatiaľ žiadne cvičenie.</flux:subheading>
        @endforelse
    </section>
</div>
