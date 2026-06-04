@extends('layouts.inscription')

@section('title', 'Modifier inscription')

@section('content')
<h2 class="text-2xl font-bold mb-6">Modifier : {{ $registrant->nomComplet() }}</h2>

<div class="bg-white rounded-lg shadow p-6 max-w-xl">
    <div class="bg-indigo-50 border border-indigo-200 rounded p-3 mb-6 text-center">
        <span class="text-sm text-indigo-600">Identifiant :</span>
        <span class="font-mono font-bold text-indigo-700 text-lg ml-2">{{ $registrant->identifiant }}</span>
    </div>

    <form method="POST" action="{{ route('inscription.update', $registrant) }}">
        @csrf @method('PUT')

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Prenom *</label>
                <input type="text" name="prenom" value="{{ old('prenom', $registrant->prenom) }}" required class="w-full border rounded px-3 py-2 @error('prenom') border-red-500 @enderror">
                @error('prenom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label>
                <input type="text" name="nom" value="{{ old('nom', $registrant->nom) }}" required class="w-full border rounded px-3 py-2 @error('nom') border-red-500 @enderror">
                @error('nom')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email (optionnel)</label>
            <input type="email" name="email" value="{{ old('email', $registrant->email) }}" class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Regime alimentaire *</label>
            <input type="text" name="regime_alimentaire" value="{{ old('regime_alimentaire', $registrant->regime_alimentaire) }}" required class="w-full border rounded px-3 py-2 @error('regime_alimentaire') border-red-500 @enderror">
            @error('regime_alimentaire')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Allergies</label>
            <input type="text" name="allergies" value="{{ old('allergies', $registrant->allergies) }}" placeholder="Arachides, lactose, fruits de mer..." class="w-full border rounded px-3 py-2">
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Categorie *</label>
                <select name="category_id" required class="w-full border rounded px-3 py-2">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $registrant->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nom }} ({{ $cat->est_gratuit ? 'Gratuit' : $cat->prix . ' EUR' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mode de paiement *</label>
                <select name="mode_paiement" required class="w-full border rounded px-3 py-2">
                    <option value="especes" {{ old('mode_paiement', $registrant->mode_paiement) == 'especes' ? 'selected' : '' }}>Especes</option>
                    <option value="cheque" {{ old('mode_paiement', $registrant->mode_paiement) == 'cheque' ? 'selected' : '' }}>Cheque</option>
                    <option value="cb" {{ old('mode_paiement', $registrant->mode_paiement) == 'cb' ? 'selected' : '' }}>CB</option>
                </select>
            </div>
        </div>

        <div class="flex gap-4">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 font-semibold">Enregistrer</button>
            <a href="{{ route('inscription.index') }}" class="text-gray-600 px-6 py-2 hover:text-gray-800">Annuler</a>
        </div>
    </form>
</div>
@endsection
