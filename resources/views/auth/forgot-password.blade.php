<x-guest-layout>
    <div class="section-kicker text-center">Oublié ?</div>
    <h1 class="text-2xl font-display text-white text-center mb-4">Réinitialiser le mot de passe</h1>

    <p class="text-sm text-navy-200 mb-4">Entre ton email, nous t'enverrons un lien pour choisir un nouveau mot de passe.</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs uppercase tracking-widest text-gold-300 mb-2">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="input-dark w-full py-2.5 px-4">
            @error('email') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end">
            <button class="btn-primary">Envoyer le lien</button>
        </div>
    </form>
</x-guest-layout>
