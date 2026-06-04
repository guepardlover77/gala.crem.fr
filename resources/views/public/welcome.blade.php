@extends('layouts.public')

@section('title', 'Gala CREM')

@section('content')
<div class="max-w-md mx-auto mt-12 space-y-6">
    @if($edition)
        <p class="text-gray-600 text-center text-lg">Gala {{ $edition->annee }}{{ $edition->lieu ? ' - ' . $edition->lieu : '' }}</p>
    @endif

    @if($edition && ($edition->phase_tables_ouverte || $edition->phase_navettes_ouverte))
        <div class="card" x-data="{ identifiant: '{{ old('identifiant') }}' }">
            <h2 class="text-xl font-semibold mb-2 text-center">Bienvenue au Gala</h2>
            <p class="text-gray-500 text-center mb-6 text-base">Entrez votre identifiant pour acceder a vos choix.</p>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-2">Votre identifiant</label>
                <input type="text" x-model="identifiant" placeholder="ABC123" maxlength="6"
                       class="w-full border border-gray-200 rounded-2xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-center text-lg font-mono uppercase tracking-widest bg-white">
                <p class="text-xs text-gray-500 mt-2">Identifiant à 6 caractères reçu lors de votre inscription.</p>
            </div>

            <div class="space-y-3">
                @if($edition->phase_tables_ouverte)
                    <form method="POST" action="{{ route('public.identify') }}">
                        @csrf
                        <input type="hidden" name="redirect_to" value="tables">
                        <input type="hidden" name="identifiant" :value="identifiant">
                        <button type="submit" class="btn-primary w-full justify-center">
                            Accéder au choix de table
                        </button>
                    </form>
                @endif

                @if($edition->phase_navettes_ouverte)
                    <form method="POST" action="{{ route('public.identify') }}">
                        @csrf
                        <input type="hidden" name="redirect_to" value="navettes">
                        <input type="hidden" name="identifiant" :value="identifiant">
                        <button type="submit" class="btn-secondary w-full justify-center">
                            Accéder au choix de navette
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif

    {{-- Aucune phase ouverte --}}
    @if($edition && !$edition->phase_tables_ouverte && !$edition->phase_navettes_ouverte)
        <div class="card text-center">
            <h2 class="text-xl font-semibold mb-4">Gala {{ $edition->annee }}</h2>
            <p class="text-gray-500">Les choix de table et de navette ne sont pas encore ouverts.</p>
            <p class="text-gray-400 mt-2 text-sm">Revenez plus tard !</p>
        </div>
    @endif

    @if(!$edition)
        <div class="card text-center">
            <h2 class="text-xl font-semibold mb-4">Gala CREM</h2>
            <p class="text-gray-500">Aucune édition en cours.</p>
        </div>
    @endif
</div>
@endsection
