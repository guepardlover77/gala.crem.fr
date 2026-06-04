@extends('layouts.admin')

@section('title', 'Edition')

@section('content')
<h2 class="text-2xl font-bold mb-6">Edition {{ $edition->annee }}</h2>

<!-- Paramètres de l'édition -->
<div class="bg-white rounded-lg shadow p-6 max-w-2xl mb-8">
    <h3 class="font-semibold text-lg mb-4">Parametres</h3>
    <form method="POST" action="{{ route('admin.edition.update') }}">
        @csrf @method('PUT')

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                <input type="date" name="date" value="{{ old('date', $edition->date?->format('Y-m-d')) }}" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lieu</label>
                <input type="text" name="lieu" value="{{ old('lieu', $edition->lieu) }}" class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre de tables</label>
                <input type="number" name="nb_tables" value="{{ old('nb_tables', $edition->nb_tables) }}" min="1" required class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Places par table</label>
                <input type="number" name="places_par_table" value="{{ old('places_par_table', $edition->places_par_table) }}" min="1" required class="w-full border rounded px-3 py-2">
            </div>
        </div>

        <div class="flex gap-6 mb-6">
            <label class="flex items-center gap-2">
                <input type="hidden" name="phase_inscription_ouverte" value="0">
                <input type="checkbox" name="phase_inscription_ouverte" value="1" {{ $edition->phase_inscription_ouverte ? 'checked' : '' }} class="rounded">
                <span>Inscriptions ouvertes</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="hidden" name="phase_tables_ouverte" value="0">
                <input type="checkbox" name="phase_tables_ouverte" value="1" {{ $edition->phase_tables_ouverte ? 'checked' : '' }} class="rounded">
                <span>Choix de table ouvert</span>
            </label>
            <label class="flex items-center gap-2">
                <input type="hidden" name="phase_navettes_ouverte" value="0">
                <input type="checkbox" name="phase_navettes_ouverte" value="1" {{ $edition->phase_navettes_ouverte ? 'checked' : '' }} class="rounded">
                <span>Choix de navette ouvert</span>
            </label>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Enregistrer</button>
    </form>
</div>

<!-- Catégories -->
<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <h3 class="font-semibold text-lg mb-4">Categories de tarif</h3>

    @foreach($categories as $cat)
        <form method="POST" action="{{ route('admin.categories.update', $cat) }}" class="flex items-center gap-3 mb-3 pb-3 border-b last:border-0">
            @csrf @method('PUT')
            <input type="text" name="nom" value="{{ $cat->nom }}" required class="border rounded px-3 py-2 flex-1">
            <input type="number" name="prix" value="{{ $cat->prix }}" step="0.01" min="0" class="border rounded px-3 py-2 w-24">
            <span class="text-gray-500 text-sm">EUR</span>
            <label class="flex items-center gap-1 text-sm">
                <input type="hidden" name="est_gratuit" value="0">
                <input type="checkbox" name="est_gratuit" value="1" {{ $cat->est_gratuit ? 'checked' : '' }}>
                Gratuit
            </label>
            <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">Sauver</button>
            @if(!$cat->registrants()->exists())
                </form>
                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="inline" x-data>
                    @csrf @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm" @click.prevent="if(confirm('Supprimer ?')) $el.closest('form').submit()">&times;</button>
                </form>
            @else
                </form>
            @endif
    @endforeach

    <form method="POST" action="{{ route('admin.categories.store') }}" class="flex items-center gap-3 mt-4 pt-4 border-t">
        @csrf
        <input type="text" name="nom" placeholder="Nouvelle categorie" required class="border rounded px-3 py-2 flex-1">
        <input type="number" name="prix" value="0" step="0.01" min="0" class="border rounded px-3 py-2 w-24">
        <span class="text-gray-500 text-sm">EUR</span>
        <label class="flex items-center gap-1 text-sm">
            <input type="hidden" name="est_gratuit" value="0">
            <input type="checkbox" name="est_gratuit" value="1">
            Gratuit
        </label>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm">Ajouter</button>
    </form>
</div>
@endsection
