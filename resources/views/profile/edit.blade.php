@php
    $breadcrumbs = [
        ['label' => 'Mon profil', 'url' => route('users.show', auth()->user())],
        ['label' => 'Paramètres'],
    ];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <div class="max-w-3xl mx-auto space-y-8">
        <div>
            <div class="section-kicker">Mon compte</div>
            <h1 class="section-title">Paramètres du profil</h1>
        </div>

        <div class="card p-8">
            <h2 class="text-lg font-display text-white mb-4">Informations</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('patch')

                <div>
                    <label for="name" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Nom</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                           class="input-dark w-full py-2.5 px-4">
                    @error('name') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                           class="input-dark w-full py-2.5 px-4">
                    @error('email') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="bio" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Bio (max 500 caractères)</label>
                    <textarea id="bio" name="bio" rows="3" class="input-dark w-full py-2.5 px-4" placeholder="Parle-nous de toi et de ta passion pour le foot…">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Sports suivis</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                        @foreach ($sports as $sport)
                            @php($checked = in_array($sport->id, old('sports', $user->sports->pluck('id')->all())))
                            <label class="flex items-center gap-2 rounded-xl bg-navy-800/60 border border-white/5 px-3 py-2 cursor-pointer hover:border-gold-500/40">
                                <input type="checkbox" name="sports[]" value="{{ $sport->id }}" {{ $checked ? 'checked' : '' }}
                                       class="rounded bg-navy-800 border-white/10 text-gold-500 focus:ring-gold-500">
                                <span>{{ $sport->icon }} {{ $sport->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button class="btn-primary">Enregistrer</button>
                    @if (session('status') === 'profile-updated')
                        <span class="text-gold-300 text-sm">Enregistré !</span>
                    @endif
                </div>
            </form>
        </div>

        <div class="card p-8">
            <h2 class="text-lg font-display text-white mb-4">Mot de passe</h2>
            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('put')

                <div>
                    <label for="current_password" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Mot de passe actuel</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="input-dark w-full py-2.5 px-4">
                    @error('current_password', 'updatePassword') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Nouveau mot de passe</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" class="input-dark w-full py-2.5 px-4">
                    @error('password', 'updatePassword') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Confirmation</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input-dark w-full py-2.5 px-4">
                </div>
                <button class="btn-primary">Mettre à jour</button>
            </form>
        </div>

        <div class="card p-8 border-red-500/30">
            <h2 class="text-lg font-display text-white mb-2">Supprimer mon compte</h2>
            <p class="text-sm text-navy-200 mb-4">Cette action est définitive : posts, abonnements et signalements seront effacés.</p>
            <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Cette action est définitive. Continuer ?')" class="flex gap-3 items-end">
                @csrf
                @method('delete')
                <div class="flex-1">
                    <label for="password_delete" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Mot de passe</label>
                    <input id="password_delete" name="password" type="password" class="input-dark w-full py-2.5 px-4">
                    @error('password', 'userDeletion') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button class="btn-danger">Supprimer mon compte</button>
            </form>
        </div>
    </div>
</x-app-layout>
