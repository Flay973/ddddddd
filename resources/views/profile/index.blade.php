@php
    $breadcrumbs = [['label' => 'Communauté']];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div>
            <div class="section-kicker">Membres</div>
            <h1 class="section-title">La communauté Rêve de Foot</h1>
        </div>
    </x-slot>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($users as $u)
            <a href="{{ route('users.show', $u) }}" class="card p-5 flex items-center gap-4 hover:border-gold-500/50">
                <div class="w-14 h-14 rounded-full bg-gold-gradient flex items-center justify-center text-navy-950 font-bold text-lg">
                    {{ strtoupper(substr($u->name, 0, 1)) }}
                </div>
                <div>
                    <div class="text-white font-semibold">{{ $u->name }}</div>
                    <div class="text-xs text-navy-300">{{ \Illuminate\Support\Str::limit($u->bio, 50) ?: 'Membre de la communauté' }}</div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8">{{ $users->links() }}</div>
</x-app-layout>
