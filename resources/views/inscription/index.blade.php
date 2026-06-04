@extends('layouts.inscription')

@section('title', 'Inscriptions')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">Inscriptions</h2>
        <p class="text-gray-500 text-sm">{{ $totalInscrits }} / {{ $totalPlaces }} places occupees</p>
    </div>
    <a href="{{ route('inscription.create') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 font-semibold">
        + Nouvelle inscription
    </a>
</div>

<!-- Recherche -->
<form method="GET" class="mb-6">
    <div class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom, prenom ou identifiant..." class="border rounded-lg px-4 py-2 flex-1">
        <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Rechercher</button>
        @if(request('search'))
            <a href="{{ route('inscription.index') }}" class="text-gray-500 px-3 py-2">Effacer</a>
        @endif
    </div>
</form>

<!-- Liste -->
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left font-semibold">Identifiant</th>
                <th class="px-4 py-3 text-left font-semibold">Nom</th>
                <th class="px-4 py-3 text-left font-semibold">Prenom</th>
                <th class="px-4 py-3 text-left font-semibold">Categorie</th>
                <th class="px-4 py-3 text-left font-semibold">Paiement</th>
                <th class="px-4 py-3 text-left font-semibold">Date</th>
                <th class="px-4 py-3 text-left font-semibold">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($registrants as $r)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-mono font-bold text-indigo-600">{{ $r->identifiant ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $r->nom }}</td>
                    <td class="px-4 py-3">{{ $r->prenom }}</td>
                    <td class="px-4 py-3">{{ $r->category->nom ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @if($r->mode_paiement)
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-green-100 text-green-800">
                                {{ match($r->mode_paiement) { 'especes' => 'Especes', 'cheque' => 'Cheque', 'cb' => 'CB' } }}
                            </span>
                        @else
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-blue-100 text-blue-800">Gratuit</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $r->created_at->format('d/m H:i') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('inscription.show', $r) }}" class="text-indigo-600 hover:underline">Voir</a>
                            <a href="{{ route('inscription.edit', $r) }}" class="text-blue-600 hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('inscription.destroy', $r) }}" x-data @submit.prevent="if(confirm('Supprimer {{ $r->nomComplet() }} ?')) $el.submit()">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-400">Aucune inscription.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $registrants->links() }}
</div>
@endsection
