@php
    $breadcrumbs = [
        ['label' => 'Matchs', 'url' => route('matches.index')],
        ['label' => $match->homeTeam?->short_name . ' vs ' . $match->awayTeam?->short_name],
    ];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <section class="card-gold p-10 mb-8">
        <div class="text-center">
            <div class="section-kicker">{{ $match->stage ?? 'Match UCL' }}</div>
            <div class="text-xs text-navy-300 mb-6">{{ $match->kickoff_at->format('l d F Y · H:i') }} @if ($match->venue) · {{ $match->venue }} @endif</div>

            <div class="grid grid-cols-3 items-center gap-4">
                <a href="{{ route('teams.show', $match->homeTeam) }}" class="flex flex-col items-center gap-3">
                    @if ($match->homeTeam?->crest) <img src="{{ $match->homeTeam->crest }}" class="h-24 w-24 object-contain" alt=""> @endif
                    <div class="text-white text-lg font-display">{{ $match->homeTeam?->name }}</div>
                </a>

                <div>
                    @if ($match->isFinished())
                        <div class="font-display text-6xl md:text-7xl font-bold bg-gold-gradient bg-clip-text text-transparent">
                            {{ $match->home_score }} - {{ $match->away_score }}
                        </div>
                        <div class="mt-2 text-xs uppercase tracking-widest text-gold-300">Terminé</div>
                    @else
                        <div class="font-display text-5xl text-white">{{ $match->kickoff_at->format('H:i') }}</div>
                        <div class="mt-2 text-xs uppercase tracking-widest text-gold-300">{{ $match->status }}</div>
                    @endif
                </div>

                <a href="{{ route('teams.show', $match->awayTeam) }}" class="flex flex-col items-center gap-3">
                    @if ($match->awayTeam?->crest) <img src="{{ $match->awayTeam->crest }}" class="h-24 w-24 object-contain" alt=""> @endif
                    <div class="text-white text-lg font-display">{{ $match->awayTeam?->name }}</div>
                </a>
            </div>
        </div>
    </section>

    <div class="grid md:grid-cols-2 gap-6">
        @foreach ([$match->homeTeam, $match->awayTeam] as $side)
            <div class="card p-6">
                <div class="flex items-center gap-3 mb-3">
                    @if ($side?->crest) <img src="{{ $side->crest }}" class="h-10 w-10" alt=""> @endif
                    <h3 class="text-lg font-display text-white">{{ $side?->name }}</h3>
                </div>
                <div class="text-xs text-navy-300 mb-3">Effectif ({{ $side?->players?->count() ?? 0 }})</div>
                <ul class="grid grid-cols-2 gap-2 text-sm">
                    @foreach ($side?->players?->take(10) ?? [] as $p)
                        <li><a href="{{ route('players.show', $p) }}" class="text-navy-100 hover:text-gold-300">{{ $p->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</x-app-layout>
