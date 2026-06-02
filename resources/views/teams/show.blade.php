@php
    $breadcrumbs = [
        ['label' => 'Équipes', 'url' => route('teams.index')],
        ['label' => $team->name],
    ];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs" :title="$team->name">
    {{-- Cover --}}
    <section class="card-gold p-8 mb-8">
        <div class="flex flex-col md:flex-row gap-6 items-start">
            <div class="shrink-0">
                @if ($team->crest)
                    <img src="{{ $team->crest }}" alt="{{ $team->name }}" class="h-28 w-28 object-contain drop-shadow-[0_6px_20px_rgba(207,170,88,0.35)]">
                @else
                    <div class="h-28 w-28 rounded-full bg-navy-800 flex items-center justify-center text-2xl font-bold text-gold-300">{{ $team->tla }}</div>
                @endif
            </div>
            <div class="flex-1">
                <div class="section-kicker">{{ $team->country }}</div>
                <h1 class="text-3xl md:text-4xl font-display text-white mb-2">{{ $team->name }}</h1>
                <div class="flex flex-wrap gap-2 mb-4">
                    @if ($team->coach) <span class="chip">🧑‍💼 Coach : {{ $team->coach }}</span> @endif
                    @if ($team->venue) <span class="chip">🏟️ {{ $team->venue }}</span> @endif
                    @if ($team->founded) <span class="chip">📅 Fondé en {{ $team->founded }}</span> @endif
                    @if ($team->website) <span class="chip">🌐 <a href="{{ $team->website }}" target="_blank" class="hover:text-gold-300">Site officiel</a></span> @endif
                </div>
                @auth
                    <form method="POST" action="{{ route('follow.team', $team) }}">@csrf
                        @php($following = auth()->user()->isFollowing($team))
                        <button class="{{ $following ? 'btn-ghost' : 'btn-primary' }}">
                            {{ $following ? 'Ne plus suivre' : 'Suivre cette équipe' }}
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </section>

    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="card p-6">
                <div class="section-kicker">Effectif</div>
                <h2 class="text-xl font-display text-white mb-4">Joueurs ({{ $team->players->count() }})</h2>
                @if ($team->players->isEmpty())
                    <p class="text-navy-300 text-sm">Aucun joueur enregistré pour l'instant.</p>
                @else
                    <div class="grid sm:grid-cols-2 gap-3">
                        @foreach ($team->players as $player)
                            <a href="{{ route('players.show', $player) }}"
                               class="flex items-center justify-between rounded-xl bg-navy-800/60 hover:bg-navy-800 border border-white/5 px-4 py-3">
                                <div>
                                    <div class="text-white font-semibold">{{ $player->name }}</div>
                                    <div class="text-xs text-navy-300">{{ $player->position }} · {{ $player->nationality }}</div>
                                </div>
                                @if ($player->shirt_number)
                                    <span class="w-8 h-8 rounded-full bg-gold-gradient flex items-center justify-center text-navy-950 font-bold text-sm">{{ $player->shirt_number }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5">
                <div class="section-kicker">Prochains matchs</div>
                <h3 class="text-lg font-display text-white mb-3">Calendrier</h3>
                <ul class="space-y-2">
                    @forelse ($upcoming as $m)
                        <li>
                            <a href="{{ route('matches.show', $m) }}" class="block rounded-xl bg-navy-800/60 hover:bg-navy-800 px-3 py-2 text-xs border border-white/5">
                                <div class="text-white">{{ $m->homeTeam?->tla }} vs {{ $m->awayTeam?->tla }}</div>
                                <div class="text-navy-300">{{ $m->kickoff_at->format('d/m/Y H:i') }}</div>
                            </a>
                        </li>
                    @empty
                        <li class="text-navy-300 text-sm">Aucun match programmé.</li>
                    @endforelse
                </ul>
            </div>

            <div class="card p-5">
                <div class="section-kicker">Résultats</div>
                <h3 class="text-lg font-display text-white mb-3">Derniers matchs</h3>
                <ul class="space-y-2">
                    @forelse ($past as $m)
                        <li>
                            <a href="{{ route('matches.show', $m) }}" class="block rounded-xl bg-navy-800/60 hover:bg-navy-800 px-3 py-2 text-xs border border-white/5">
                                <div class="text-white font-semibold">{{ $m->homeTeam?->tla }} {{ $m->home_score }} — {{ $m->away_score }} {{ $m->awayTeam?->tla }}</div>
                                <div class="text-navy-300">{{ $m->kickoff_at->format('d/m/Y') }}</div>
                            </a>
                        </li>
                    @empty
                        <li class="text-navy-300 text-sm">Pas encore de résultat.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
