@php
    $breadcrumbs = [
        ['label' => 'Classement', 'url' => route('standings.index')],
        ['label' => 'Phase à élimination'],
    ];

    // Helper local : score d'un match pour une équipe donnée.
    $legScore = function ($leg, $teamId) {
        if (! $leg || ! $leg->isFinished()) return null;
        return $leg->home_team_id === $teamId ? $leg->home_score : $leg->away_score;
    };
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <div class="section-kicker">UEFA Champions League</div>
                <h1 class="section-title">Phase à élimination</h1>
                <p class="text-sm text-navy-300 mt-1">Barrages, 8es, quarts, demies : chaque confrontation en 2 manches. Finale à match unique.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('standings.index') }}" class="btn-ghost">Phase de ligue</a>
                <a href="{{ route('standings.knockouts') }}" class="btn-primary">Phase à élimination</a>
            </div>
        </div>
    </x-slot>

    <div class="overflow-x-auto pb-4">
        <div class="flex gap-6 min-w-max">
            @foreach ($bracket as $stage => $ties)
                <section class="w-72 shrink-0">
                    <h2 class="font-display text-gold-300 uppercase text-xs tracking-widest mb-4 text-center">{{ $stage }}</h2>

                    @if (empty($ties))
                        <div class="card p-4 text-xs text-navy-300 italic text-center">À venir</div>
                    @else
                        <div class="flex flex-col gap-4 justify-around h-full">
                            @foreach ($ties as $tie)
                                @php
                                    $teamA = $tie['team_a'];
                                    $teamB = $tie['team_b'];
                                    $idA = $teamA?->id;
                                    $idB = $teamB?->id;
                                    $a1 = $legScore($tie['leg1'], $idA);
                                    $a2 = $legScore($tie['leg2'], $idA);
                                    $b1 = $legScore($tie['leg1'], $idB);
                                    $b2 = $legScore($tie['leg2'], $idB);
                                    $isFinal = $stage === 'Finale';
                                @endphp
                                <div class="card p-3">
                                    {{-- En-tête colonnes M1 / M2 --}}
                                    <div class="grid grid-cols-[1fr_2.5rem_2.5rem_2.5rem] gap-2 mb-2 text-[10px] uppercase tracking-widest text-navy-400">
                                        <span>&nbsp;</span>
                                        <span class="text-center">{{ $isFinal ? 'Match' : 'M1' }}</span>
                                        @unless ($isFinal)
                                            <span class="text-center">M2</span>
                                        @else
                                            <span></span>
                                        @endunless
                                        <span class="text-center text-gold-400">Σ</span>
                                    </div>

                                    {{-- Équipe A --}}
                                    <div class="grid grid-cols-[1fr_2.5rem_2.5rem_2.5rem] gap-2 items-center py-1 {{ $tie['winner'] === 'a' ? 'text-white font-semibold' : 'text-navy-200' }}">
                                        <a href="{{ $teamA ? route('teams.show', $teamA) : '#' }}" class="flex items-center gap-2 min-w-0 hover:text-gold-300">
                                            @if ($teamA?->crest)
                                                <img src="{{ $teamA->crest }}" alt="" class="h-6 w-6 object-contain shrink-0">
                                            @endif
                                            <span class="truncate text-sm">{{ $teamA?->tla ?? $teamA?->short_name ?? $teamA?->name ?? '—' }}</span>
                                        </a>
                                        <span class="text-center tabular-nums">{{ $a1 ?? '·' }}</span>
                                        <span class="text-center tabular-nums">{{ $isFinal ? '' : ($a2 ?? '·') }}</span>
                                        <span class="text-center tabular-nums font-bold {{ $tie['winner'] === 'a' ? 'text-gold-300' : '' }}">{{ $tie['agg_a'] ?? '—' }}</span>
                                    </div>

                                    {{-- Équipe B --}}
                                    <div class="grid grid-cols-[1fr_2.5rem_2.5rem_2.5rem] gap-2 items-center py-1 {{ $tie['winner'] === 'b' ? 'text-white font-semibold' : 'text-navy-200' }}">
                                        <a href="{{ $teamB ? route('teams.show', $teamB) : '#' }}" class="flex items-center gap-2 min-w-0 hover:text-gold-300">
                                            @if ($teamB?->crest)
                                                <img src="{{ $teamB->crest }}" alt="" class="h-6 w-6 object-contain shrink-0">
                                            @endif
                                            <span class="truncate text-sm">{{ $teamB?->tla ?? $teamB?->short_name ?? $teamB?->name ?? '—' }}</span>
                                        </a>
                                        <span class="text-center tabular-nums">{{ $b1 ?? '·' }}</span>
                                        <span class="text-center tabular-nums">{{ $isFinal ? '' : ($b2 ?? '·') }}</span>
                                        <span class="text-center tabular-nums font-bold {{ $tie['winner'] === 'b' ? 'text-gold-300' : '' }}">{{ $tie['agg_b'] ?? '—' }}</span>
                                    </div>

                                    {{-- Dates des manches --}}
                                    <div class="mt-2 pt-2 border-t border-white/5 flex flex-col gap-0.5 text-[11px] text-navy-400">
                                        @if ($tie['leg1'])
                                            <div class="flex justify-between gap-2">
                                                <span>{{ $isFinal ? 'Finale' : 'Aller' }}</span>
                                                <a href="{{ route('matches.show', $tie['leg1']) }}" class="hover:text-gold-300">{{ $tie['leg1']->kickoff_at?->format('d/m') }}</a>
                                            </div>
                                        @endif
                                        @if ($tie['leg2'])
                                            <div class="flex justify-between gap-2">
                                                <span>Retour</span>
                                                <a href="{{ route('matches.show', $tie['leg2']) }}" class="hover:text-gold-300">{{ $tie['leg2']->kickoff_at?->format('d/m') }}</a>
                                            </div>
                                        @endif
                                        @if ($tie['winner'])
                                            <div class="mt-1 text-gold-400 text-center font-semibold">
                                                {{ $tie['winner'] === 'a' ? $teamA?->name : $teamB?->name }} se qualifie
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endforeach
        </div>
    </div>

    <div class="mt-6 card p-4 text-xs text-navy-300">
        <strong class="text-navy-100">Lecture du tableau</strong> —
        <span class="text-navy-200">M1</span> : match aller ·
        <span class="text-navy-200">M2</span> : match retour ·
        <span class="text-gold-300">Σ</span> : cumul des scores sur les 2 manches.
        Le qualifié est affiché en or.
    </div>
</x-app-layout>
