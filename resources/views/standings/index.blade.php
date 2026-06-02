@php
    $breadcrumbs = [['label' => 'Classement']];

    // Bornes de qualif pour la phase finale, d'après le règlement UCL 2024-
    // 2025 : top 8 direct en 8es, 9-24 en barrages, 25-36 éliminés.
    $qualifyDirect = 8;
    $playoff = 24;
@endphp
<x-app-layout :breadcrumbs="$breadcrumbs">
    <x-slot name="header">
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <div class="section-kicker">UEFA Champions League</div>
                <h1 class="section-title">Classement — Phase de ligue</h1>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('standings.index') }}" class="btn-primary">Phase de ligue</a>
                <a href="{{ route('standings.knockouts') }}" class="btn-ghost">Phase à élimination</a>
            </div>
        </div>
    </x-slot>

    @if (empty($rows))
        <div class="card p-8 text-center text-navy-200">
            Impossible de récupérer le classement pour le moment.
        </div>
    @else
        <div class="card overflow-hidden p-0">
            <table class="w-full text-sm">
                <thead class="bg-navy-900/60 text-navy-200 text-[11px] uppercase tracking-widest">
                    <tr>
                        <th class="py-3 px-3 text-left">#</th>
                        <th class="py-3 px-3 text-left">Club</th>
                        <th class="py-3 px-2 text-center">J</th>
                        <th class="py-3 px-2 text-center">V</th>
                        <th class="py-3 px-2 text-center">N</th>
                        <th class="py-3 px-2 text-center">D</th>
                        <th class="py-3 px-2 text-center">BP</th>
                        <th class="py-3 px-2 text-center">BC</th>
                        <th class="py-3 px-2 text-center">DB</th>
                        <th class="py-3 px-3 text-center">Pts</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        @php
                            // Code couleur de la barre à gauche de chaque ligne
                            // selon la zone : qualif directe / barrage / éliminé.
                            $zone = match (true) {
                                $row['rank'] <= $qualifyDirect => 'bg-emerald-400',
                                $row['rank'] <= $playoff => 'bg-gold-400',
                                default => 'bg-red-400/70',
                            };
                        @endphp
                        <tr class="border-t border-white/5 hover:bg-white/5">
                            <td class="py-2 pl-0 pr-3 text-center relative">
                                <span class="absolute left-0 top-0 bottom-0 w-1 {{ $zone }}"></span>
                                <span class="font-bold text-white">{{ $row['rank'] }}</span>
                            </td>
                            <td class="py-2 px-3">
                                <div class="flex items-center gap-3">
                                    @if (!empty($row['logo']))
                                        <img src="{{ $row['logo'] }}" alt="" class="h-7 w-7 object-contain">
                                    @endif
                                    <span class="text-white">{{ $row['name'] }}</span>
                                </div>
                            </td>
                            <td class="py-2 px-2 text-center text-navy-100">{{ $row['played'] }}</td>
                            <td class="py-2 px-2 text-center text-emerald-300">{{ $row['wins'] }}</td>
                            <td class="py-2 px-2 text-center text-navy-200">{{ $row['draws'] }}</td>
                            <td class="py-2 px-2 text-center text-red-300">{{ $row['losses'] }}</td>
                            <td class="py-2 px-2 text-center text-navy-100">{{ $row['goals_for'] }}</td>
                            <td class="py-2 px-2 text-center text-navy-100">{{ $row['goals_against'] }}</td>
                            <td class="py-2 px-2 text-center text-navy-100">{{ $row['goal_diff'] }}</td>
                            <td class="py-2 px-3 text-center font-bold text-gold-300">{{ $row['points'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex flex-wrap gap-4 text-xs text-navy-200">
            <div class="flex items-center gap-2"><span class="inline-block w-3 h-3 bg-emerald-400 rounded-sm"></span> Qualification directe en 8es (1-{{ $qualifyDirect }})</div>
            <div class="flex items-center gap-2"><span class="inline-block w-3 h-3 bg-gold-400 rounded-sm"></span> Barrages (9-{{ $playoff }})</div>
            <div class="flex items-center gap-2"><span class="inline-block w-3 h-3 bg-red-400/70 rounded-sm"></span> Éliminés ({{ $playoff + 1 }}-36)</div>
        </div>

        <p class="mt-4 text-xs text-navy-300">
            Classement en cache 10 minutes, source : API publique ESPN.
        </p>
    @endif
</x-app-layout>
