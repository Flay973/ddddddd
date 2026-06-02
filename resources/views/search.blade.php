@php
    $breadcrumbs = [['label' => 'Recherche']];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div>
            <div class="section-kicker">Recherche full-text</div>
            <h1 class="section-title">Résultats pour « {{ $query ?: '…' }} »</h1>
        </div>
    </x-slot>

    <form action="{{ route('search') }}" method="GET" class="card p-4 flex gap-3 mb-8">
        <input type="search" name="q" value="{{ $query }}" placeholder="Recherche un joueur, une équipe, un utilisateur…"
               class="input-dark flex-1 py-3 px-4" autofocus>
        <button class="btn-primary">Rechercher</button>
    </form>

    @if ($query === '')
        <p class="text-navy-200 text-center">Entre un terme pour lancer la recherche.</p>
    @else
        <div class="space-y-8">
            {{-- Joueurs --}}
            <section>
                <div class="flex items-baseline justify-between mb-4">
                    <h2 class="font-display text-xl text-white">Joueurs <span class="text-navy-300 text-sm">({{ $players->count() }})</span></h2>
                </div>

                @if ($players->isEmpty())
                    <p class="text-navy-300 text-sm">Aucun joueur trouvé.</p>
                @else
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($players as $player)
                            @php($following = auth()->check() ? auth()->user()->isFollowing($player) : false)
                            <div class="card p-4">
                                <a href="{{ route('players.show', $player) }}" class="flex items-center gap-3 mb-3">
                                    @if ($player->team?->crest)
                                        <img src="{{ $player->team->crest }}" class="h-10 w-10 object-contain" alt="">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-gold-gradient flex items-center justify-center text-navy-950 font-bold">{{ $player->shirt_number ?? '?' }}</div>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="text-white font-semibold truncate hover:text-gold-300">{{ $player->name }}</div>
                                        <div class="text-xs text-navy-300 truncate">{{ $player->position }} · {{ $player->team?->name }}</div>
                                    </div>
                                </a>
                                @auth
                                    <form method="POST" action="{{ route('follow.player', $player) }}">
                                        @csrf
                                        <button class="w-full {{ $following ? 'btn-ghost' : 'btn-primary' }} text-xs py-2">
                                            {{ $following ? '✓ Abonné' : '+ Suivre' }}
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Équipes --}}
            <section>
                <h2 class="font-display text-xl text-white mb-4">Équipes <span class="text-navy-300 text-sm">({{ $teams->count() }})</span></h2>

                @if ($teams->isEmpty())
                    <p class="text-navy-300 text-sm">Aucune équipe trouvée.</p>
                @else
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($teams as $team)
                            @php($following = auth()->check() ? auth()->user()->isFollowing($team) : false)
                            <div class="card p-4">
                                <a href="{{ route('teams.show', $team) }}" class="flex items-center gap-3 mb-3">
                                    @if ($team->crest)
                                        <img src="{{ $team->crest }}" class="h-12 w-12 object-contain" alt="">
                                    @endif
                                    <div>
                                        <div class="text-white font-semibold hover:text-gold-300">{{ $team->name }}</div>
                                        <div class="text-xs text-navy-300">{{ $team->country }}</div>
                                    </div>
                                </a>
                                @auth
                                    <form method="POST" action="{{ route('follow.team', $team) }}">
                                        @csrf
                                        <button class="w-full {{ $following ? 'btn-ghost' : 'btn-primary' }} text-xs py-2">
                                            {{ $following ? '✓ Abonné' : '+ Suivre' }}
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Utilisateurs + Évènements --}}
            <div class="grid md:grid-cols-2 gap-6">
                <div class="card p-5">
                    <div class="section-kicker">Utilisateurs ({{ $users->count() }})</div>
                    <ul class="space-y-2 mt-3">
                        @forelse ($users as $user)
                            <li><a href="{{ route('users.show', $user) }}" class="text-white hover:text-gold-300">{{ $user->name }}</a></li>
                        @empty
                            <li class="text-navy-300 text-sm">Aucun résultat.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="card p-5">
                    <div class="section-kicker">Évènements ({{ $events->count() }})</div>
                    <ul class="space-y-2 mt-3">
                        @forelse ($events as $event)
                            <li>
                                <div class="text-white">{{ $event->title }}</div>
                                <div class="text-xs text-navy-300">{{ ucfirst($event->type) }} · {{ optional($event->start_at)->format('d/m/Y') }}</div>
                            </li>
                        @empty
                            <li class="text-navy-300 text-sm">Aucun résultat.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
