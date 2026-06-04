@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<h2 class="text-2xl font-bold mb-6">Tableau de bord - Gala {{ $edition->annee }}</h2>

<!-- Jauge globale -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Places occupees</p>
        <p class="text-3xl font-bold">{{ $totalInscrits }} <span class="text-lg text-gray-400">/ {{ $totalPlaces }}</span></p>
        <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $totalPlaces > 0 ? min(100, round($totalInscrits / $totalPlaces * 100)) : 0 }}%"></div>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Avec table</p>
        <p class="text-3xl font-bold text-green-600">{{ $inscritsAvecTable }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Sans table</p>
        <p class="text-3xl font-bold text-orange-500">{{ $totalInscrits - $inscritsAvecTable }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Places restantes</p>
        <p class="text-3xl font-bold text-gray-600">{{ $totalPlaces - $totalInscrits }}</p>
    </div>
</div>

<!-- Phases -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
        <div>
            <p class="font-semibold">Phase Inscription</p>
            <p class="text-sm text-gray-500">Inscriptions manuelles</p>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $edition->phase_inscription_ouverte ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
            {{ $edition->phase_inscription_ouverte ? 'Ouverte' : 'Fermee' }}
        </span>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
        <div>
            <p class="font-semibold">Phase Choix de table</p>
            <p class="text-sm text-gray-500">Portail public</p>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $edition->phase_tables_ouverte ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
            {{ $edition->phase_tables_ouverte ? 'Ouverte' : 'Fermee' }}
        </span>
    </div>
    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
        <div>
            <p class="font-semibold">Phase Choix de navette</p>
            <p class="text-sm text-gray-500">Portail public</p>
        </div>
        <span class="px-3 py-1 rounded-full text-sm font-semibold {{ $edition->phase_navettes_ouverte ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
            {{ $edition->phase_navettes_ouverte ? 'Ouverte' : 'Fermee' }}
        </span>
    </div>
</div>

<!-- Stats détaillées -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Par catégorie -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold mb-4">Par categorie</h3>
        @forelse($parCategorie as $nom => $total)
            <div class="flex justify-between py-2 border-b last:border-0">
                <span>{{ $nom }}</span>
                <span class="font-semibold">{{ $total }}</span>
            </div>
        @empty
            <p class="text-gray-400">Aucun inscrit</p>
        @endforelse
    </div>

    <!-- Par statut -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold mb-4">Par statut de paiement</h3>
        @foreach(['paye' => 'Paye', 'en_attente' => 'En attente', 'gratuit' => 'Gratuit'] as $key => $label)
            <div class="flex justify-between py-2 border-b last:border-0">
                <span>{{ $label }}</span>
                <span class="font-semibold">{{ $parStatut[$key] ?? 0 }}</span>
            </div>
        @endforeach
    </div>

    <!-- Tables -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold mb-4">Tables</h3>
        <div class="flex justify-between py-2 border-b">
            <span class="text-green-600">Completes</span>
            <span class="font-semibold">{{ $tablesCompletes }}</span>
        </div>
        <div class="flex justify-between py-2 border-b">
            <span class="text-orange-500">Partielles</span>
            <span class="font-semibold">{{ $tablesPartielles }}</span>
        </div>
        <div class="flex justify-between py-2">
            <span class="text-gray-400">Vides</span>
            <span class="font-semibold">{{ $tablesVides }}</span>
        </div>
    </div>
</div>

<!-- Navettes -->
@if($shuttles->isNotEmpty())
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold mb-4">Navettes aller</h3>
        @foreach($shuttles->where('direction', 'aller') as $shuttle)
            <div class="flex justify-between items-center py-2 border-b last:border-0">
                <span>{{ $shuttle->horaire }}</span>
                <div class="flex items-center gap-2">
                    <div class="w-24 bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $shuttle->capacite > 0 ? min(100, round($shuttle->occupees / $shuttle->capacite * 100)) : 0 }}%"></div>
                    </div>
                    <span class="font-semibold text-sm">{{ $shuttle->occupees }}/{{ $shuttle->capacite }}</span>
                </div>
            </div>
        @endforeach
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold mb-4">Navettes retour</h3>
        @foreach($shuttles->where('direction', 'retour') as $shuttle)
            <div class="flex justify-between items-center py-2 border-b last:border-0">
                <span>{{ $shuttle->horaire }}</span>
                <div class="flex items-center gap-2">
                    <div class="w-24 bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $shuttle->capacite > 0 ? min(100, round($shuttle->occupees / $shuttle->capacite * 100)) : 0 }}%"></div>
                    </div>
                    <span class="font-semibold text-sm">{{ $shuttle->occupees }}/{{ $shuttle->capacite }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Régimes alimentaires -->
@if($parRegime->isNotEmpty())
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="font-semibold mb-4">Regimes alimentaires</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($parRegime as $regime => $total)
            <div class="text-center p-3 bg-gray-50 rounded">
                <p class="text-2xl font-bold">{{ $total }}</p>
                <p class="text-sm text-gray-600">{{ $regime }}</p>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
