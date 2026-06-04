@extends('layouts.admin')

@section('title', 'Ajouter un inscrit')

@section('content')
<h2 class="text-2xl font-bold mb-6">Ajouter un inscrit</h2>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.registrants.store') }}">
        @csrf

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prenom *</label>
                <input type="text" name="prenom" value="{{ old('prenom') }}" required class="w-full border rounded px-3 py-2 @error('prenom') border-red-500 @enderror">
                @error('prenom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                <input type="text" name="nom" value="{{ old('nom') }}" required class="w-full border rounded px-3 py-2 @error('nom') border-red-500 @enderror">
                @error('nom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2 @error('email') border-red-500 @enderror">
            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Regime alimentaire *</label>
            <input type="text" name="regime_alimentaire" value="{{ old('regime_alimentaire') }}" placeholder="Vegetarien, sans gluten, etc." required class="w-full border rounded px-3 py-2 @error('regime_alimentaire') border-red-500 @enderror">
            @error('regime_alimentaire')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Categorie *</label>
                <select name="category_id" required class="w-full border rounded px-3 py-2">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }} ({{ $cat->est_gratuit ? 'Gratuit' : $cat->prix . ' EUR' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut paiement *</label>
                <select name="statut_paiement" required class="w-full border rounded px-3 py-2">
                    <option value="paye" {{ old('statut_paiement') == 'paye' ? 'selected' : '' }}>Paye</option>
                    <option value="en_attente" {{ old('statut_paiement') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                    <option value="gratuit" {{ old('statut_paiement') == 'gratuit' ? 'selected' : '' }}>Gratuit</option>
                </select>
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-1">Table (optionnel)</label>
            <select name="table_id" class="w-full border rounded px-3 py-2">
                <option value="">Pas de table</option>
                @foreach($tables as $t)
                    <option value="{{ $t->id }}" {{ old('table_id') == $t->id ? 'selected' : '' }} {{ $t->registrants_count >= $edition->places_par_table ? 'disabled' : '' }}>
                        Table {{ $t->numero }} ({{ $t->registrants_count }}/{{ $edition->places_par_table }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Ajouter</button>
            <a href="{{ route('admin.registrants.index') }}" class="text-gray-600 px-6 py-2 hover:text-gray-800">Annuler</a>
        </div>
    </form>
</div>
@endsection
