@php
    $breadcrumbs = [['label' => 'Joueurs']];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <div class="section-kicker">Stars du ballon rond</div>
                <h1 class="section-title">Joueurs de Ligue des Champions</h1>
            </div>
            <form action="{{ route('players.index') }}" method="GET">
                <input type="search" name="q" value="{{ $search }}" placeholder="Rechercher un joueur…"
                       class="input-dark text-sm py-2 px-4 w-72">
            </form>
        </div>
    </x-slot>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse ($players as $player)
            <a href="{{ route('players.show', $player) }}" class="card p-5 hover:border-gold-500/50 group">
                <div class="flex items-center justify-between mb-3">
                    @if ($player->shirt_number)
                        <span class="w-10 h-10 rounded-full bg-gold-gradient flex items-center justify-center text-navy-950 font-bold">{{ $player->shirt_number }}</span>
                    @else
                        <span class="w-10 h-10"></span>
                    @endif
                    @if ($player->team?->crest)
                        <img src="{{ $player->team->crest }}" class="h-10 w-10 object-contain" alt="">
                    @endif
                </div>
                <h3 class="text-lg font-display text-white group-hover:text-gold-300">{{ $player->name }}</h3>
                <div class="text-xs text-navy-300">{{ $player->position ?? '—' }} · {{ $player->nationality ?? '—' }}</div>
                @if ($player->team)
                    <div class="mt-2 text-xs text-gold-300">{{ $player->team->short_name ?? $player->team->name }}</div>
                @endif
                @if ($player->hasStats())
                    <div class="mt-3 flex items-center gap-3 text-xs text-navy-200">
                        <span>{{ $player->appearances ?? 0 }} M</span>
                        <span class="text-gold-300">⚽ {{ $player->goals ?? 0 }}</span>
                        <span>🅰️ {{ $player->assists ?? 0 }}</span>
                    </div>
                @endif
            </a>
        @empty
            <div class="col-span-full card p-8 text-center text-navy-200">
                @if ($search !== '')
                    Aucun joueur ne correspond à « {{ $search }} ».
                @else
                    Aucun joueur enregistré. Lance <code class="text-gold-300">php artisan app:sync-ucl</code> pour charger les effectifs.
                @endif
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $players->links() }}</div>
</x-app-layout>
