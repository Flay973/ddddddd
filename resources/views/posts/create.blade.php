@php
    $breadcrumbs = [
        ['label' => 'Posts', 'url' => route('posts.index')],
        ['label' => 'Nouveau post'],
    ];
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <div class="max-w-2xl mx-auto">
        <div class="section-kicker text-center">Prends la parole</div>
        <h1 class="section-title text-center mb-8">Publier un post</h1>

        <form method="POST" action="{{ route('posts.store') }}" class="card p-8 space-y-5">
            @csrf
            <div>
                <label class="block text-xs uppercase tracking-widest text-gold-300 mb-2" for="title">Titre (optionnel)</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" maxlength="255"
                       class="input-dark w-full py-3 px-4" placeholder="Un titre accrocheur…">
                @error('title') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs uppercase tracking-widest text-gold-300 mb-2" for="content">Ton message</label>
                <textarea id="content" name="content" rows="8" class="input-dark w-full py-3 px-4" required
                          placeholder="Analyse tactique, réaction à un match, pronostic…">{{ old('content') }}</textarea>
                @error('content') <p class="text-red-300 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ url()->previous() }}" class="btn-ghost">Annuler</a>
                <button class="btn-primary">Publier</button>
            </div>
        </form>
    </div>
</x-app-layout>
