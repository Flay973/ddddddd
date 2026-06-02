@php
    $breadcrumbs = [['label' => 'Posts']];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <div class="section-kicker">Communauté</div>
                <h1 class="section-title">Fil d'actualité</h1>
            </div>
            @auth
                <a href="{{ route('posts.create') }}" class="btn-primary">+ Nouveau post</a>
            @endauth
        </div>
    </x-slot>

    <div class="space-y-5">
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
                    <h3 class="text-xl font-display text-white mb-2"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                @endif
                <p class="text-navy-100/90 whitespace-pre-line">{{ \Illuminate\Support\Str::limit($post->content, 250) }}</p>
                <div class="mt-3 flex items-center gap-4 text-xs text-navy-300">
                    <span>❤️ {{ $post->likes_count ?? 0 }}</span>
                    <span>💬 {{ $post->comments_count ?? 0 }}</span>
                    <a href="{{ route('posts.show', $post) }}" class="ml-auto text-gold-300 hover:underline">Lire et commenter →</a>
                </div>
            </article>
        @empty
            <div class="card p-8 text-center text-navy-200">Aucun post pour l'instant.</div>
        @endforelse
    </div>

    <div class="mt-8">{{ $posts->links() }}</div>
</x-app-layout>
