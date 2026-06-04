@extends('layouts.admin')

@section('title', 'Inscrits')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Inscrits ({{ $registrants->total() }})</h2>
    <a href="{{ route('admin.registrants.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Ajouter un inscrit
    </a>
</div>

<!-- Filtres -->
<form method="GET" class="bg-white rounded-lg shadow p-4 mb-6 flex flex-wrap gap-4 items-end">
    <div>
        <label class="block text-sm text-gray-600 mb-1">Recherche</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nom, prenom ou email..." class="border rounded px-3 py-2 w-64">
    </div>
    <div>
        <label class="block text-sm text-gray-600 mb-1">Categorie</label>
        <select name="category_id" class="border rounded px-3 py-2">
            <option value="">Toutes</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm text-gray-600 mb-1">Statut paiement</label>
        <select name="statut_paiement" class="border rounded px-3 py-2">
            <option value="">Tous</option>
            <option value="paye" {{ request('statut_paiement') == 'paye' ? 'selected' : '' }}>Paye</option>
            <option value="en_attente" {{ request('statut_paiement') == 'en_attente' ? 'selected' : '' }}>En attente</option>
            <option value="gratuit" {{ request('statut_paiement') == 'gratuit' ? 'selected' : '' }}>Gratuit</option>
        </select>
    </div>
    <div class="flex items-center gap-2">
        <input type="checkbox" name="sans_table" value="1" id="sans_table" {{ request('sans_table') ? 'checked' : '' }}>
        <label for="sans_table" class="text-sm">Sans table</label>
    </div>
    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">Filtrer</button>
    <a href="{{ route('admin.registrants.index') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2">Reinitialiser</a>
</form>

<!-- Tableau -->
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left font-semibold">Nom</th>
                <th class="px-4 py-3 text-left font-semibold">Prenom</th>
                <th class="px-4 py-3 text-left font-semibold">Email</th>
                <th class="px-4 py-3 text-left font-semibold">Categorie</th>
                <th class="px-4 py-3 text-left font-semibold">Table</th>
                <th class="px-4 py-3 text-left font-semibold">Paiement</th>
                <th class="px-4 py-3 text-left font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($registrants as $r)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $r->nom }}</td>
                    <td class="px-4 py-3">{{ $r->prenom }}</td>
                    <td class="px-4 py-3">{{ $r->email }}</td>
                    <td class="px-4 py-3">{{ $r->category->nom ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $r->table ? 'Table ' . $r->table->numero : '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $r->statut_paiement === 'paye' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $r->statut_paiement === 'en_attente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $r->statut_paiement === 'gratuit' ? 'bg-blue-100 text-blue-800' : '' }}">
                            {{ $r->statut_paiement === 'paye' ? 'Paye' : ($r->statut_paiement === 'en_attente' ? 'En attente' : 'Gratuit') }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.registrants.edit', $r) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.registrants.destroy', $r) }}" x-data @submit.prevent="if(confirm('Supprimer {{ $r->nomComplet() }} ?')) $el.submit()">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Aucun inscrit trouve.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $registrants->links() }}
</div>
@endsection
