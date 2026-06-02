@php
    $breadcrumbs = [['label' => 'Matchs']];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <div class="section-kicker">Ligue des Champions</div>
                <h1 class="section-title">Calendrier & résultats</h1>
            </div>
            <div class="flex gap-2">
                <a href="?filter=upcoming" class="{{ $filter === 'upcoming' ? 'btn-primary' : 'btn-ghost' }}">À venir</a>
                <a href="?filter=past" class="{{ $filter === 'past' ? 'btn-primary' : 'btn-ghost' }}">Résultats</a>
                <a href="?filter=all" class="{{ $filter === 'all' ? 'btn-primary' : 'btn-ghost' }}">Tous</a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-3">
        @forelse ($matches as $m)
            <a href="{{ route('matches.show', $m) }}"
               class="card p-4 flex items-center justify-between gap-4 hover:border-gold-500/50 transition">
                <div class="flex items-center gap-4 flex-1">
                    <div class="text-right flex-1">
                        <div class="text-white font-semibold">{{ $m->homeTeam?->name }}</div>
                        <div class="text-xs text-navy-300">{{ $m->homeTeam?->country }}</div>
                    </div>
                    @if ($m->homeTeam?->crest) <img src="{{ $m->homeTeam->crest }}" class="h-10 w-10" alt=""> @endif
                </div>

                <div class="text-center shrink-0 mx-2">
                    @if ($m->isFinished())
                        <div class="font-display text-2xl text-gold-300 font-bold">{{ $m->home_score }} - {{ $m->away_score }}</div>
                    @else
                        <div class="font-display text-lg text-white">{{ $m->kickoff_at->format('H:i') }}</div>
                    @endif
                    <div class="text-[10px] text-navy-300 uppercase tracking-widest">{{ $m->kickoff_at->format('d M Y') }}</div>
                    @if ($m->stage)<div class="chip-gold mt-1 inline-block">{{ $m->stage }}</div>@endif
                </div>

                <div class="flex items-center gap-4 flex-1">
                    @if ($m->awayTeam?->crest) <img src="{{ $m->awayTeam->crest }}" class="h-10 w-10" alt=""> @endif
                    <div class="flex-1">
                        <div class="text-white font-semibold">{{ $m->awayTeam?->name }}</div>
                        <div class="text-xs text-navy-300">{{ $m->awayTeam?->country }}</div>
                    </div>
                </div>
            </a>
        @empty
            <div class="card p-8 text-center text-navy-200">Aucun match à afficher.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $matches->links() }}</div>
</x-app-layout>
