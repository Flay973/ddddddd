<footer class="border-t border-white/5 mt-16 py-10 bg-navy-950/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-3 gap-8 text-sm text-navy-200">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <img src="{{ asset('images/logo.png') }}" alt="Rêve de Foot" class="h-10 w-10 object-contain">
                <span class="font-display text-lg text-white">Rêve de Foot</span>
            </div>
            <p>Le réseau social des passionnés de la <span class="text-gold-300">Ligue des Champions</span>.</p>
        </div>
        <div>
            <h4 class="text-white font-semibold mb-3 uppercase tracking-widest text-xs">Explorer</h4>
            <ul class="space-y-1.5">
                <li><a href="{{ route('teams.index') }}" class="hover:text-gold-300">Équipes UCL</a></li>
                <li><a href="{{ route('players.index') }}" class="hover:text-gold-300">Joueurs</a></li>
                <li><a href="{{ route('matches.index') }}" class="hover:text-gold-300">Calendrier</a></li>
                <li><a href="{{ route('posts.index') }}" class="hover:text-gold-300">Fil d'actu</a></li>
            </ul>
        </div>
        <div>
            <h4 class="text-white font-semibold mb-3 uppercase tracking-widest text-xs">Données</h4>
            <p>Statistiques fournies par <a href="https://www.espn.com/soccer/" class="text-gold-300 hover:underline">ESPN</a>.</p>
            <p class="mt-2 text-navy-300">© {{ date('Y') }} Rêve de Foot — BUT Informatique.</p>
        </div>
    </div>
</footer>
