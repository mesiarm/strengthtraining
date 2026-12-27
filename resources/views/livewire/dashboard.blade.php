<div class="mx-auto w-full max-w-3xl space-y-8">
    <div>
        <flux:heading size="xl" level="1">Ahoj, {{ auth()->user()->name }}</flux:heading>
        <flux:subheading>Zapíš si dnešný tréning a sleduj, ako sa posúvaš.</flux:subheading>
    </div>

    <div class="grid grid-cols-3 gap-3">
        @foreach ($stats as $label => $value)
            <div wire:key="stat-{{ $loop->index }}" class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="text-2xl font-semibold tabular-nums text-orange-500">{{ $value }}</div>
                <div class="text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <form wire:submit="createTraining" class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:heading size="lg" class="mb-4">Nový tréning</flux:heading>
        <div class="grid items-end gap-3 sm:grid-cols-[1fr_1fr_auto]">
            <flux:select wire:model="type" label="Typ">
                @foreach (\App\Models\Training::TYPES as $option)
                    <option value="{{ $option }}">{{ $option }}</option>
                @endforeach
            </flux:select>
            <flux:input wire:model="date" type="date" label="Dátum" />
            <flux:button type="submit" variant="primary" icon="plus">Začať</flux:button>
        </div>
    </form>

    <section class="space-y-3">
        <flux:heading size="lg">História</flux:heading>

        @forelse ($trainings as $training)
            <a wire:key="training-{{ $training->id }}" href="{{ route('trainings.show', $training) }}" wire:navigate
               class="flex items-center justify-between gap-4 rounded-xl border border-zinc-200 p-4 transition hover:border-orange-500 dark:border-zinc-700 dark:bg-zinc-900">
                <div class="min-w-0">
                    <div class="font-medium">{{ $training->type }}</div>
                    <div class="truncate text-sm text-zinc-500 dark:text-zinc-400">
                        {{ $training->exercises->pluck('type.name')->implode(', ') ?: 'Zatiaľ bez cvičení' }}
                    </div>
                </div>
                <div class="shrink-0 text-sm tabular-nums text-zinc-500 dark:text-zinc-400">{{ $training->takes_place_on->format('d.m.Y') }}</div>
            </a>
        @empty
            <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">
                <flux:subheading class="mb-4">Zatiaľ tu nič nie je. Začni prvým tréningom, alebo si to najprv obzri na ukážke.</flux:subheading>
                <flux:button wire:click="createSamples" icon="sparkles">Naplniť ukážkovými dátami</flux:button>
            </div>
        @endforelse
    </section>
</div>
