@php
    $breadcrumbs = [
        ['label' => 'Joueurs', 'url' => route('players.index')],
        ['label' => $player->name],
    ];
    $following = auth()->check() ? auth()->user()->isFollowing($player) : false;
    $followersCount = $player->followers()->count();
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs" :title="$player->name">
    <section class="card-gold p-8 mb-8">
        <div class="flex items-start gap-6 flex-wrap">
            <div class="w-24 h-24 rounded-2xl bg-gold-gradient flex items-center justify-center text-4xl font-bold text-navy-950">
                {{ $player->shirt_number ?? strtoupper(substr($player->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="section-kicker">{{ $player->team?->name ?? 'Libre' }}</div>
                <h1 class="text-3xl md:text-4xl font-display text-white mb-3">{{ $player->name }}</h1>
                <div class="flex flex-wrap gap-2">
                    @if ($player->position) <span class="chip">⚽ {{ $player->position }}</span> @endif
                    @if ($player->nationality) <span class="chip">🌍 {{ $player->nationality }}</span> @endif
                    @if ($player->date_of_birth) <span class="chip">🎂 {{ $player->date_of_birth->format('d/m/Y') }} ({{ $player->date_of_birth->age }} ans)</span> @endif
                    <span class="chip">👥 {{ $followersCount }} abonné{{ $followersCount > 1 ? 's' : '' }}</span>
                </div>
                @auth
                    <form method="POST" action="{{ route('follow.player', $player) }}" class="mt-4">
                        @csrf
                        <button class="{{ $following ? 'btn-ghost' : 'btn-primary' }}">
                            {{ $following ? '✓ Abonné — Ne plus suivre' : '+ Suivre ce joueur' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-primary mt-4 inline-block">Connecte-toi pour suivre ce joueur</a>
                @endauth
            </div>
        </div>
    </section>

    @if ($player->hasStats())
        <section class="card p-6 mb-6">
            <div class="section-kicker">Saison en cours</div>
            <h2 class="text-xl font-display text-white mb-4">Statistiques UEFA Champions League</h2>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                <div class="rounded-xl bg-navy-900/60 border border-white/5 p-4 text-center">
                    <div class="text-3xl font-display text-gold-300">{{ $player->appearances ?? 0 }}</div>
                    <div class="text-xs text-navy-300 uppercase tracking-widest mt-1">Matchs</div>
                </div>
                <div class="rounded-xl bg-navy-900/60 border border-white/5 p-4 text-center">
                    <div class="text-3xl font-display text-gold-300">{{ $player->goals ?? 0 }}</div>
                    <div class="text-xs text-navy-300 uppercase tracking-widest mt-1">Buts</div>
                </div>
                <div class="rounded-xl bg-navy-900/60 border border-white/5 p-4 text-center">
                    <div class="text-3xl font-display text-gold-300">{{ $player->assists ?? 0 }}</div>
                    <div class="text-xs text-navy-300 uppercase tracking-widest mt-1">Passes déc.</div>
                </div>
                <div class="rounded-xl bg-navy-900/60 border border-white/5 p-4 text-center">
                    <div class="text-3xl font-display text-yellow-300">{{ $player->yellow_cards ?? 0 }}</div>
                    <div class="text-xs text-navy-300 uppercase tracking-widest mt-1">🟨 Cartons</div>
                </div>
                <div class="rounded-xl bg-navy-900/60 border border-white/5 p-4 text-center">
                    <div class="text-3xl font-display text-red-400">{{ $player->red_cards ?? 0 }}</div>
                    <div class="text-xs text-navy-300 uppercase tracking-widest mt-1">🟥 Cartons</div>
                </div>
            </div>
            <p class="text-xs text-navy-400 mt-3">Source : API ESPN · mises à jour à chaque <code class="text-gold-300">php artisan app:sync-ucl</code>.</p>
        </section>
    @endif

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <div class="section-kicker">Club actuel</div>
            @if ($player->team)
                <a href="{{ route('teams.show', $player->team) }}" class="flex items-center gap-4 mt-3">
                    @if ($player->team->crest)
                        <img src="{{ $player->team->crest }}" class="h-16 w-16" alt="">
                    @endif
                    <div>
                        <div class="text-xl font-display text-white">{{ $player->team->name }}</div>
                        <div class="text-xs text-navy-300">{{ $player->team->country }} · {{ $player->team->venue }}</div>
                    </div>
                </a>
            @else
                <p class="text-navy-300 mt-3">Aucun club renseigné.</p>
            @endif
        </div>

        <div class="card p-6">
            <div class="section-kicker">Évènements</div>
            <h3 class="text-lg font-display text-white mb-3">Entraînements & conférences</h3>
            <ul class="space-y-2">
                @forelse ($player->events as $event)
                    <li class="rounded-xl bg-navy-800/60 border border-white/5 px-3 py-2">
                        <div class="flex justify-between items-center">
                            <span class="text-white font-semibold">{{ $event->title }}</span>
                            <span class="chip-gold">{{ ucfirst($event->type) }}</span>
                        </div>
                        <div class="text-xs text-navy-300">{{ optional($event->start_at)->format('d/m/Y H:i') }} · {{ $event->location }}</div>
                    </li>
                @empty
                    <li class="text-sm text-navy-300">Aucun évènement.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
