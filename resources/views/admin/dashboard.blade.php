@php
    $breadcrumbs = [['label' => 'Admin']];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div>
            <div class="section-kicker">Modération</div>
            <h1 class="section-title">Tableau de bord administrateur</h1>
        </div>
    </x-slot>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        @php
            $tiles = [
                ['Utilisateurs', $stats['users'], route('admin.users'), '👥'],
                ['Admins', $stats['admins'], route('admin.users'), '🛡️'],
                ['Posts', $stats['posts'], route('admin.posts'), '📝'],
                ['Signalements', $stats['reports'], route('admin.posts'), '🚨'],
                ['Posts flagged', $stats['flagged_posts'], route('admin.posts'), '⚠️'],
                ['Équipes', $stats['teams'], route('teams.index'), '⚽'],
                ['Matchs', $stats['matches'], route('matches.index'), '🏟️'],
            ];
        @endphp
        @foreach ($tiles as [$label, $value, $link, $icon])
            <a href="{{ $link }}" class="card-gold p-5 hover:brightness-110 transition">
                <div class="text-2xl mb-1">{{ $icon }}</div>
                <div class="text-3xl font-display text-white">{{ $value }}</div>
                <div class="text-xs uppercase tracking-widest text-gold-300">{{ $label }}</div>
            </a>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="card p-6">
            <h2 class="text-lg font-display text-white mb-3">Derniers inscrits</h2>
            <table class="w-full text-sm">
                <tbody>
                    @foreach ($latestUsers as $u)
                        <tr class="border-b border-white/5">
                            <td class="py-2 text-white">{{ $u->name }}</td>
                            <td class="py-2 text-navy-300">{{ $u->email }}</td>
                            <td class="py-2 text-navy-300">{{ $u->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <a href="{{ route('admin.users') }}" class="text-xs text-gold-300 hover:underline mt-3 inline-block">Tout voir →</a>
        </div>

        <div class="card p-6">
            <h2 class="text-lg font-display text-white mb-3">⚠️ Posts signalés</h2>
            @forelse ($flaggedPosts as $post)
                <div class="border-b border-white/5 py-3 flex items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('posts.show', $post) }}" class="text-white font-semibold hover:text-gold-300">
                            {{ \Illuminate\Support\Str::limit($post->title ?? $post->content, 50) }}
                        </a>
                        <div class="text-xs text-navy-300">par {{ $post->user->name }} · {{ $post->reports_count }} signalement(s)</div>
                    </div>
                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                        @csrf @method('DELETE')
                        <button class="btn-danger">Supprimer</button>
                    </form>
                </div>
            @empty
                <p class="text-navy-300 text-sm">Aucun post signalé pour le moment.</p>
            @endforelse
            <a href="{{ route('admin.posts') }}" class="text-xs text-gold-300 hover:underline mt-3 inline-block">Tout voir →</a>
        </div>
    </div>
</x-app-layout>
