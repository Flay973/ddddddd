@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Posts'],
    ];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <h1 class="section-title">Modération des posts ({{ $posts->total() }})</h1>
    </x-slot>

    <div class="space-y-3">
        @foreach ($posts as $post)
            <div class="card p-5">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        @if ($post->flagged)
                            <span class="chip-gold mb-2 inline-block">⚠️ Flagged · {{ $post->reports_count }} signalement(s)</span>
                        @elseif ($post->reports_count > 0)
                            <span class="chip mb-2 inline-block text-gold-200">{{ $post->reports_count }} signalement(s)</span>
                        @endif
                        @if ($post->title)
                            <h3 class="text-lg font-display text-white"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                        @endif
                        <p class="text-navy-100/90 text-sm">{{ \Illuminate\Support\Str::limit($post->content, 200) }}</p>
                        <div class="text-xs text-navy-300 mt-2">par <a href="{{ route('users.show', $post->user) }}" class="hover:text-gold-300">{{ $post->user->name }}</a> · {{ $post->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="flex flex-col gap-2">
                        @if ($post->flagged)
                            <form method="POST" action="{{ route('admin.posts.unflag', $post) }}">
                                @csrf
                                <button class="btn-ghost">Réhabiliter</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Supprimer ce post ?')">
                            @csrf @method('DELETE')
                            <button class="btn-danger">Supprimer</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
</x-app-layout>
