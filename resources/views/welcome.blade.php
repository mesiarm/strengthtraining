<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-linear-to-b from-neutral-950 to-neutral-900 text-white antialiased">
        <header class="mx-auto flex max-w-5xl items-center justify-between gap-4 p-6">
            <div class="flex items-center gap-2 font-semibold">
                <flux:icon.bolt class="size-6 text-orange-500" /> {{ config('app.name') }}
            </div>
            <nav class="flex gap-2">
                @auth
                    <flux:button :href="route('dashboard')" variant="primary">Moje tréningy</flux:button>
                @else
                    <flux:button :href="route('login')" variant="ghost">Prihlásiť sa</flux:button>
                    <flux:button :href="route('register')" variant="primary">Registrácia</flux:button>
                @endauth
            </nav>
        </header>

        <main class="mx-auto max-w-5xl px-6 py-16 text-center md:py-24">
            <h1 class="text-4xl font-semibold tracking-tight md:text-6xl">
                Silový tréning<br><span class="text-orange-500">pod kontrolou</span>
            </h1>
            <p class="mx-auto mt-6 max-w-xl text-lg text-neutral-400">
                Zapisuj si cvičenia, série a opakovania. Po pár týždňoch uvidíš, koľko si sa posunul.
            </p>
            @guest
                <a href="{{ route('register') }}" class="mt-10 inline-block rounded-lg bg-orange-500 px-6 py-3 font-semibold text-neutral-950 transition hover:bg-orange-400">
                    Vyskúšať zadarmo
                </a>
                <p class="mt-3 text-sm text-neutral-500">Po registrácii si môžeš jedným klikom naplniť ukážkové dáta.</p>
            @endguest

            <div class="mt-20 grid gap-4 text-left md:grid-cols-3">
                @foreach ([
                    ['calendar-days', 'Tréningy podľa partií', 'Nohy, chrbát alebo horná časť tela, s dátumom a históriou.'],
                    ['list-bullet', 'Série a opakovania', 'Základné cvičenia sú pripravené, vlastné si doplníš.'],
                    ['lock-closed', 'Tvoje dáta sú tvoje', 'Svoje tréningy a vlastné cvičenia vidíš len ty.'],
                ] as [$icon, $title, $text])
                    <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-6">
                        <flux:icon :name="$icon" class="size-6 text-orange-500" />
                        <h2 class="mt-4 font-semibold">{{ $title }}</h2>
                        <p class="mt-2 text-sm text-neutral-400">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </main>
        @fluxScripts
    </body>
</html>
