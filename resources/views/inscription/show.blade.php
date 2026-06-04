@extends('layouts.inscription')

@section('title', 'Confirmation inscription')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <div class="text-green-500 mb-4">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h2 class="text-2xl font-bold mb-2">Inscription enregistree !</h2>

        <div class="bg-gray-50 rounded-lg p-6 my-6 text-left">
            <div class="mb-3">
                <p class="text-sm text-gray-500">Nom</p>
                <p class="font-semibold text-lg">{{ $registrant->nomComplet() }}</p>
            </div>
            <div class="mb-3">
                <p class="text-sm text-gray-500">Categorie</p>
                <p class="font-semibold">{{ $registrant->category->nom }} ({{ $registrant->category->est_gratuit ? 'Gratuit' : $registrant->category->prix . ' EUR' }})</p>
            </div>
            @if($registrant->mode_paiement)
            <div class="mb-3">
                <p class="text-sm text-gray-500">Mode de paiement</p>
                <p class="font-semibold">{{ match($registrant->mode_paiement) { 'especes' => 'Especes', 'cheque' => 'Cheque', 'cb' => 'CB' } }}</p>
            </div>
            @endif
        </div>

        <div class="bg-indigo-50 border-2 border-indigo-200 rounded-lg p-6 mb-6">
            <p class="text-sm text-indigo-600 mb-1">Identifiant pour le choix de table</p>
            <p class="text-4xl font-mono font-bold text-indigo-700 tracking-widest">{{ $registrant->identifiant }}</p>
            <p class="text-xs text-indigo-500 mt-2">Communiquez cet identifiant a l'inscrit</p>
        </div>

        <div class="flex gap-3 justify-center">
            <a href="{{ route('inscription.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 font-semibold">
                Nouvelle inscription
            </a>
            <a href="{{ route('inscription.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                Retour a la liste
            </a>
        </div>
    </div>
</div>
@endsection
