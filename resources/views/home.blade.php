<x-app-layout>
    {{-- Hero --}}
    <section class="relative overflow-hidden rounded-3xl card-gold p-8 md:p-14 mb-10 bg-hero-radial">
        <div class="relative grid lg:grid-cols-2 gap-10 items-center">
            <div>
                <div class="section-kicker">UEFA Champions League Social</div>
                <h1 class="text-4xl md:text-6xl font-display font-bold leading-tight text-white mb-5">
                    Le réseau des passionnés<br>
                    <span class="bg-gold-gradient bg-clip-text text-transparent">du plus grand stade d'Europe.</span>
                </h1>
                <p class="text-navy-100/80 max-w-xl mb-8">
                    Suis tes équipes et tes joueurs préférés, publie tes analyses, vibre en direct sur les résultats de la Ligue des Champions.
                </p>
                <div class="flex flex-wrap gap-3">
                    @guest
                        <a href="{{ route('register') }}" class="btn-primary">Rejoindre la communauté</a>
                        <a href="{{ route('matches.index') }}" class="btn-ghost">Voir les matchs</a>
                    @else
                        <a href="{{ route('posts.create') }}" class="btn-primary">Publier un post</a>
                        <a href="{{ route('teams.index') }}" class="btn-ghost">Découvrir les équipes</a>
                    @endguest
                </div>
            </div>
            <div class="relative flex justify-center lg:justify-end">
                <div class="absolute inset-0 bg-gold-500/10 blur-3xl rounded-full"></div>
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="relative h-72 w-72 object-contain drop-shadow-[0_10px_40px_rgba(207,170,88,0.35)]">
            </div>
        </div>
    </section>

    <div class="grid lg:grid-cols-3 gap-8">
        {{-- Fil d'actu --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="section-kicker">Fil d'actu</div>
                    <h2 class="section-title">Derniers posts</h2>
                </div>
                @auth
                    <a href="{{ route('posts.create') }}" class="btn-ghost">+ Nouveau post</a>
                @endauth
            </div>

            @forelse ($posts as $post)
                <article class="card p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <a href="{{ route('users.show', $post->user) }}" class="w-10 h-10 rounded-full bg-gold-gradient flex items-center justify-center text-navy-950 font-bold">
                            {{ strtoupper(substr($post->user->name, 0, 1)) }}
                        </a>
                        <div>
                            <a href="{{ route('users.show', $post->user) }}" class="text-white font-semibold hover:text-gold-300">{{ $post->user->name }}</a>
                            <div class="text-xs text-navy-300">{{ $post->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @if ($post->title)
                        <h3 class="text-xl font-display text-white mb-2">
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h3>
                    @endif
                    <p class="text-navy-100/90 whitespace-pre-line">{{ \Illuminate\Support\Str::limit($post->content, 300) }}</p>
                    <div class="mt-4 flex items-center gap-3 text-xs">
                        <a href="{{ route('posts.show', $post) }}" class="text-gold-300 hover:underline">Lire →</a>
                        @auth
                            <form method="POST" action="{{ route('posts.report', $post) }}" class="inline">
                                @csrf
                                <input type="hidden" name="reason" value="other">
                                <button class="text-red-300 hover:underline">Signaler</button>
                            </form>
                        @endauth
                    </div>
                </article>
            @empty
                <div class="card p-6 text-center text-navy-200">
                    Pas encore de posts. Soyez le premier à publier !
                </div>
            @endforelse
        </div>

        {{-- Colonne droite --}}
        <aside class="space-y-6">
            <div class="card p-5">
                <div class="section-kicker">Prochainement</div>
                <h3 class="text-lg font-display text-white mb-3">Matchs à venir</h3>
                <ul class="space-y-3">
                    @forelse ($upcomingMatches as $m)
                        <li>
                            <a href="{{ route('matches.show', $m) }}" class="flex items-center justify-between gap-2 rounded-xl bg-navy-800/60 hover:bg-navy-800 px-3 py-2 border border-white/5">
                                <div class="flex items-center gap-2">
                                    @if ($m->homeTeam?->crest) <img src="{{ $m->homeTeam->crest }}" class="h-6 w-6" alt=""> @endif
                                    <span class="text-xs font-semibold text-white">{{ $m->homeTeam?->tla ?? $m->homeTeam?->short_name }}</span>
                                    <span class="text-navy-300 text-xs">vs</span>
                                    <span class="text-xs font-semibold text-white">{{ $m->awayTeam?->tla ?? $m->awayTeam?->short_name }}</span>
                                    @if ($m->awayTeam?->crest) <img src="{{ $m->awayTeam->crest }}" class="h-6 w-6" alt=""> @endif
                                </div>
                                <span class="chip-gold">{{ $m->kickoff_at->format('d/m') }}</span>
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
                <ul class="space-y-3">
                    @forelse ($pastMatches as $m)
                        <li>
                            <a href="{{ route('matches.show', $m) }}" class="block rounded-xl bg-navy-800/60 hover:bg-navy-800 px-3 py-2 border border-white/5">
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <span class="text-white font-semibold">{{ $m->homeTeam?->tla }}</span>
                                    <span class="text-gold-300 font-bold">{{ $m->home_score ?? '-' }} — {{ $m->away_score ?? '-' }}</span>
                                    <span class="text-white font-semibold">{{ $m->awayTeam?->tla }}</span>
                                </div>
                                <div class="text-[10px] text-navy-300 mt-1">{{ $m->kickoff_at->format('d/m/Y') }} · {{ $m->stage }}</div>
                            </a>
                        </li>
                    @empty
                        <li class="text-navy-300 text-sm">Pas encore de résultats.</li>
                    @endforelse
                </ul>
            </div>

            <div class="card-gold p-5">
                <div class="section-kicker">À suivre</div>
                <h3 class="text-lg font-display text-white mb-3">Clubs phares</h3>
                <div class="grid grid-cols-4 gap-3">
                    @foreach ($featuredTeams as $team)
                        <a href="{{ route('teams.show', $team) }}" class="flex flex-col items-center gap-1 group" title="{{ $team->name }}">
                            @if ($team->crest)
                                <img src="{{ $team->crest }}" alt="{{ $team->name }}" class="h-10 w-10 object-contain group-hover:scale-110 transition">
                            @else
                                <span class="w-10 h-10 rounded-full bg-navy-800 flex items-center justify-center text-[10px] font-bold text-gold-300">{{ $team->tla }}</span>
                            @endif
                            <span class="text-[10px] text-navy-200 truncate w-full text-center">{{ $team->tla ?? $team->short_name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</x-app-layout>
