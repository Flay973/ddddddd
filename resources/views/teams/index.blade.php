@php
    $breadcrumbs = [['label' => 'Équipes']];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <div class="section-kicker">Clubs</div>
                <h1 class="section-title">Équipes de Ligue des Champions</h1>
            </div>
            <form action="{{ route('teams.index') }}" method="GET" class="flex items-center">
                <input type="search" name="q" value="{{ $search }}" placeholder="Rechercher une équipe…"
                       class="input-dark text-sm py-2 px-4 w-72">
            </form>
        </div>
    </x-slot>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($teams as $team)
            <a href="{{ route('teams.show', $team) }}" class="card p-5 hover:border-gold-500/50 transition group">
                <div class="flex items-center gap-4">
                    @if ($team->crest)
                        <img src="{{ $team->crest }}" alt="{{ $team->name }}" class="h-16 w-16 object-contain">
                    @else
                        <div class="h-16 w-16 rounded-full bg-navy-800 flex items-center justify-center font-bold text-gold-300">{{ $team->tla }}</div>
                    @endif
                    <div class="flex-1">
                        <div class="text-lg font-display text-white group-hover:text-gold-300 transition">{{ $team->name }}</div>
                        <div class="text-xs text-navy-300">{{ $team->country }} · {{ $team->tla }}</div>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    @if ($team->venue) <span class="chip">🏟️ {{ $team->venue }}</span> @endif
                    @if ($team->founded) <span class="chip">📅 {{ $team->founded }}</span> @endif
                </div>
            </a>
        @empty
            <div class="col-span-full card p-8 text-center text-navy-200">
                @if ($search !== '')
                    Aucune équipe ne correspond à « {{ $search }} ».
                @else
                    Aucune équipe enregistrée. Lance <code class="text-gold-300">php artisan app:sync-ucl</code> pour charger les clubs de la Ligue des Champions.
                @endif
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $teams->links() }}</div>
</x-app-layout>
