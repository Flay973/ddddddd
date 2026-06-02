<x-guest-layout>
    <div class="section-kicker text-center">Bienvenue</div>
    <h1 class="text-2xl font-display text-white text-center mb-6">Connexion</h1>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="input-dark w-full py-2.5 px-4">
            @error('email') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Mot de passe</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="input-dark w-full py-2.5 px-4">
            @error('password') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-sm text-navy-100">
            <input type="checkbox" name="remember" class="rounded bg-navy-800 border-white/10 text-gold-500 focus:ring-gold-500">
            Se souvenir de moi
        </label>

        <div class="flex items-center justify-between pt-2">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-xs text-navy-200 hover:text-gold-300">Mot de passe oublié ?</a>
            @endif
            <button class="btn-primary">Se connecter</button>
        </div>

        <p class="text-center text-xs text-navy-300 pt-3">
            Pas encore de compte ? <a href="{{ route('register') }}" class="text-gold-300 hover:underline">Créer un compte</a>
        </p>
    </form>
</x-guest-layout>
