@php
    $breadcrumbs = [
        ['label' => 'Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Utilisateurs'],
    ];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <h1 class="section-title">Utilisateurs ({{ $users->total() }})</h1>
    </x-slot>

    <div class="card overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-navy-800/60 text-gold-300 uppercase text-xs tracking-widest">
                <tr>
                    <th class="text-left px-4 py-3">Nom</th>
                    <th class="text-left px-4 py-3">Email</th>
                    <th class="text-left px-4 py-3">Posts</th>
                    <th class="text-left px-4 py-3">Rôle</th>
                    <th class="text-left px-4 py-3">Inscrit</th>
                    <th class="text-right px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $u)
                    <tr class="border-t border-white/5">
                        <td class="px-4 py-3 text-white">
                            <a href="{{ route('users.show', $u) }}" class="hover:text-gold-300">{{ $u->name }}</a>
                        </td>
                        <td class="px-4 py-3 text-navy-200">{{ $u->email }}</td>
                        <td class="px-4 py-3 text-navy-200">{{ $u->posts_count }}</td>
                        <td class="px-4 py-3">
                            @if ($u->is_admin) <span class="chip-gold">Admin</span> @else <span class="chip">Membre</span> @endif
                        </td>
                        <td class="px-4 py-3 text-navy-300">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn-danger">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</x-app-layout>
