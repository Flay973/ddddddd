<x-guest-layout>
    <div class="section-kicker text-center">Rejoins-nous</div>
    <h1 class="text-2xl font-display text-white text-center mb-6">Créer un compte</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Nom</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="input-dark w-full py-2.5 px-4">
            @error('name') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username"
                   class="input-dark w-full py-2.5 px-4">
            @error('email') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Mot de passe</label>
            <input id="password" name="password" type="password" required autocomplete="new-password"
                   class="input-dark w-full py-2.5 px-4">
            @error('password') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Confirmation</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="input-dark w-full py-2.5 px-4">
        </div>

        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('login') }}" class="text-xs text-navy-200 hover:text-gold-300">Déjà inscrit ?</a>
            <button class="btn-primary">S'inscrire</button>
        </div>
    </form>
</x-guest-layout>
