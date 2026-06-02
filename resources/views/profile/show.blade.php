@php
    $breadcrumbs = [
        ['label' => 'Communauté', 'url' => route('users.index')],
        ['label' => $user->name],
    ];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs" :title="$user->name">
    <section class="card-gold p-8 mb-8">
        <div class="flex items-start gap-6 flex-wrap">
            <div class="w-24 h-24 rounded-full bg-gold-gradient flex items-center justify-center text-4xl font-bold text-navy-950">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="section-kicker">Membre depuis {{ $user->created_at->translatedFormat('F Y') }}</div>
                <h1 class="text-3xl md:text-4xl font-display text-white mb-2">
                    {{ $user->name }}
                    @if ($user->isAdmin())
                        <span class="chip-gold ml-2">Admin</span>
                    @endif
                </h1>
                @if ($user->bio)
                    <p class="text-navy-100/90 mb-4 max-w-2xl">{{ $user->bio }}</p>
                @endif
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach ($user->sports as $sport)
                        <span class="chip">{{ $sport->icon }} {{ $sport->name }}</span>
                    @endforeach
                </div>
                @auth
                    @if (auth()->id() !== $user->id)
                        <form method="POST" action="{{ route('follow.user', $user) }}">@csrf
                            @php($following = auth()->user()->isFollowing($user))
                            <button class="{{ $following ? 'btn-ghost' : 'btn-primary' }}">
                                {{ $following ? 'Ne plus suivre' : 'Suivre' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('profile.edit') }}" class="btn-ghost">Modifier mon profil</a>
                    @endif
                @endauth
            </div>
        </div>
    </section>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            <h2 class="section-title">Posts de {{ $user->name }}</h2>
            @forelse ($user->posts as $post)
                <article class="card p-5">
                    @if ($post->title)
                        <h3 class="text-lg font-display text-white mb-1"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                    @endif
                    <div class="text-xs text-navy-300 mb-2">{{ $post->created_at->diffForHumans() }}</div>
                    <p class="text-navy-100/90">{{ \Illuminate\Support\Str::limit($post->content, 200) }}</p>
                </article>
            @empty
                <div class="card p-6 text-center text-navy-300">Pas encore de posts.</div>
            @endforelse
        </div>

        <aside class="space-y-6">
            <div class="card p-5">
                <div class="section-kicker">Équipes suivies</div>
                <div class="mt-3 space-y-2">
                    @forelse ($followedTeams as $t)
                        <a href="{{ route('teams.show', $t) }}" class="flex items-center gap-2 hover:text-gold-300">
                            @if ($t->crest) <img src="{{ $t->crest }}" class="h-6 w-6" alt=""> @endif
                            <span>{{ $t->name }}</span>
                        </a>
                    @empty
                        <div class="text-navy-300 text-sm">Aucune équipe suivie.</div>
                    @endforelse
                </div>
            </div>

            <div class="card p-5">
                <div class="section-kicker">Suivi par</div>
                <div class="mt-3 flex flex-wrap gap-2">
                    @forelse ($followers as $f)
                        <a href="{{ route('users.show', $f) }}" class="chip">{{ $f->name }}</a>
                    @empty
                        <div class="text-navy-300 text-sm">Aucun follower.</div>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</x-app-layout>
