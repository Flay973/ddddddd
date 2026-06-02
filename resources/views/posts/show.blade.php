@php
    $breadcrumbs = [
        ['label' => 'Posts', 'url' => route('posts.index')],
        ['label' => \Illuminate\Support\Str::limit($post->title ?? $post->content, 40)],
    ];
    $me = auth()->user();
    $liked = $post->isLikedBy($me);
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <article class="card p-8">
        <div class="flex items-center gap-3 mb-5">
            <a href="{{ route('users.show', $post->user) }}" class="w-12 h-12 rounded-full bg-gold-gradient flex items-center justify-center text-navy-950 font-bold text-lg">
                {{ strtoupper(substr($post->user->name, 0, 1)) }}
            </a>
            <div>
                <a href="{{ route('users.show', $post->user) }}" class="text-white font-semibold hover:text-gold-300">{{ $post->user->name }}</a>
                <div class="text-xs text-navy-300">{{ $post->created_at->format('d/m/Y · H:i') }}</div>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-xl border border-gold-500/40 bg-gold-500/10 text-gold-100 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if ($post->flagged)
            <div class="mb-5 rounded-xl border border-red-500/40 bg-red-500/10 text-red-100 px-4 py-3 text-sm">
                ⚠️ Ce post a été signalé plusieurs fois et mis en attente de modération.
            </div>
        @elseif ($post->reports_count > 0)
            <div class="mb-5 rounded-xl border border-gold-500/40 bg-gold-500/10 text-gold-100 px-4 py-3 text-sm">
                ⚠️ Ce post a reçu {{ $post->reports_count }} signalement(s). Nos administrateurs y jettent un œil.
            </div>
        @endif

        @if ($post->title)
            <h1 class="text-3xl md:text-4xl font-display text-white mb-4">{{ $post->title }}</h1>
        @endif
        <div class="prose prose-invert max-w-none text-navy-100 whitespace-pre-line">{{ $post->content }}</div>

        <div class="mt-6 flex items-center gap-4 border-t border-white/5 pt-4 text-sm">
            @auth
                <form method="POST" action="{{ route('posts.like', $post) }}">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-2 px-3 py-2 rounded-lg border transition
                                {{ $liked ? 'bg-red-500/20 border-red-500/50 text-red-200' : 'border-white/10 text-navy-200 hover:border-gold-500/40 hover:text-gold-200' }}">
                        <span class="text-lg">{{ $liked ? '❤️' : '🤍' }}</span>
                        <span class="font-semibold">{{ $post->likes_count }}</span>
                        <span>{{ $liked ? 'Je n\'aime plus' : 'J\'aime' }}</span>
                    </button>
                </form>
            @else
                <div class="flex items-center gap-2 px-3 py-2 rounded-lg border border-white/10 text-navy-300">
                    <span>❤️ {{ $post->likes_count }}</span>
                </div>
            @endauth

            <div class="flex items-center gap-2 text-navy-200">
                <span>💬</span>
                <span class="font-semibold">{{ $post->comments_count }}</span>
                <span>commentaire{{ $post->comments_count > 1 ? 's' : '' }}</span>
            </div>

            @auth
                <form method="POST" action="{{ route('posts.report', $post) }}" class="ml-auto flex items-end gap-2">
                    @csrf
                    <select name="reason" class="input-dark text-xs py-2">
                        @foreach (\App\Models\Report::REASONS as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn-danger">Signaler</button>
                </form>

                @if (auth()->id() === $post->user_id || auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Supprimer ce post ?')">
                        @csrf @method('DELETE')
                        <button class="btn-danger">Supprimer</button>
                    </form>
                @endif
            @endauth
        </div>
    </article>

    <section class="mt-6 card p-6">
        <h2 class="font-display text-white text-xl mb-4">Commentaires ({{ $post->comments_count }})</h2>

        @auth
            <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="mb-6">
                @csrf
                <textarea name="content" required rows="3" maxlength="2000"
                          class="input-dark w-full text-sm"
                          placeholder="Écris un commentaire…">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-xs text-red-300 mt-1">{{ $message }}</p>
                @enderror
                <div class="mt-2 flex justify-end">
                    <button class="btn-primary">Publier</button>
                </div>
            </form>
        @else
            <div class="mb-6 rounded-xl border border-white/10 bg-navy-900/40 px-4 py-3 text-sm text-navy-200">
                <a href="{{ route('login') }}" class="text-gold-300 hover:underline">Connecte-toi</a> pour commenter.
            </div>
        @endauth

        <div class="space-y-4">
            @forelse ($post->comments->sortByDesc('created_at') as $comment)
                <div class="flex gap-3">
                    <a href="{{ route('users.show', $comment->user) }}"
                       class="w-9 h-9 rounded-full bg-gold-gradient flex items-center justify-center text-navy-950 font-bold text-sm shrink-0">
                        {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                    </a>
                    <div class="flex-1 bg-navy-900/50 rounded-xl border border-white/5 px-4 py-3">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <a href="{{ route('users.show', $comment->user) }}" class="text-sm font-semibold text-white hover:text-gold-300">{{ $comment->user->name }}</a>
                            <span class="text-xs text-navy-300">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-sm text-navy-100 whitespace-pre-line">{{ $comment->content }}</p>

                        @auth
                            @if ($me->id === $comment->user_id || $me->isAdmin())
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="mt-2" onsubmit="return confirm('Supprimer ce commentaire ?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-300 hover:underline">Supprimer</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            @empty
                <p class="text-sm text-navy-300 italic">Aucun commentaire pour l'instant. Lance la discussion !</p>
            @endforelse
        </div>
    </section>
</x-app-layout>
