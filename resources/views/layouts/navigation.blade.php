@php
    $navItems = [
        ['name' => 'Accueil', 'route' => 'home'],
        ['name' => 'Équipes', 'route' => 'teams.index'],
        ['name' => 'Joueurs', 'route' => 'players.index'],
        ['name' => 'Classement', 'route' => 'standings.index'],
        ['name' => 'Matchs', 'route' => 'matches.index'],
        ['name' => 'Posts', 'route' => 'posts.index'],
        ['name' => 'Communauté', 'route' => 'users.index'],
    ];
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-navy-950/85 backdrop-blur border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group" title="Retour à l'accueil">
                    <img src="{{ asset('images/logo.png') }}" alt="Rêve de Foot"
                         class="h-12 w-12 object-contain drop-shadow-[0_4px_14px_rgba(207,170,88,0.35)] group-hover:scale-105 transition-transform">
                    <div class="hidden sm:block leading-tight">
                        <div class="font-display text-xl text-white tracking-wide">Rêve<span class="text-gold-400">·</span>de<span class="text-gold-400">·</span>Foot</div>
                        <div class="uppercase tracking-[0.3em] text-[10px] text-gold-300">Champions League Social</div>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-6">
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="nav-link {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'nav-link-active' : '' }}">
                            {{ $item['name'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <form action="{{ route('search') }}" method="GET" class="flex items-center">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher équipes, joueurs…"
                           class="input-dark text-sm py-2 px-4 w-72">
                </form>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-ghost">Admin</a>
                    @endif
                    <a href="{{ route('posts.create') }}" class="btn-primary">Publier</a>
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 text-sm text-navy-100 hover:text-gold-300 transition">
                            <span class="w-9 h-9 rounded-full bg-gold-gradient flex items-center justify-center text-navy-950 font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span>{{ auth()->user()->name }}</span>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-transition class="absolute right-0 mt-2 w-52 card p-2 text-sm" style="display: none;">
                            <a href="{{ route('users.show', auth()->user()) }}" class="block px-3 py-2 rounded-lg hover:bg-white/5">Mon profil</a>
                            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-white/5">Paramètres</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5 text-red-300">Déconnexion</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Connexion</a>
                    <a href="{{ route('register') }}" class="btn-primary">Inscription</a>
                @endauth
            </div>

            <button @click="open = !open" class="lg:hidden text-navy-100 hover:text-gold-300">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-transition class="lg:hidden border-t border-white/5" style="display:none;">
        <div class="px-4 py-4 space-y-2">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" class="block nav-link py-2">{{ $item['name'] }}</a>
            @endforeach
            <form action="{{ route('search') }}" method="GET">
                <input type="search" name="q" placeholder="Rechercher…" class="input-dark w-full text-sm py-2 px-4">
            </form>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block nav-link py-2">Admin</a>
                @endif
                <a href="{{ route('posts.create') }}" class="block nav-link py-2">Publier un post</a>
                <a href="{{ route('users.show', auth()->user()) }}" class="block nav-link py-2">Mon profil</a>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="block nav-link py-2 text-red-300">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block nav-link py-2">Connexion</a>
                <a href="{{ route('register') }}" class="block nav-link py-2">Inscription</a>
            @endauth
        </div>
    </div>
</nav>
