@extends('layouts.public')

@section('title', 'Choix de navette')

@section('content')
<div x-data="{ selectedAller: {{ $registrant->shuttle_aller_id ?? 'null' }}, selectedRetour: {{ $registrant->shuttle_retour_id ?? 'null' }}, showConfirm: false }">
    <!-- Infos inscrit -->
    <div class="card mb-6 flex justify-between items-center">
        <div>
            <p class="font-semibold">{{ $registrant->nomComplet() }}</p>
            <p class="text-sm text-gray-500">{{ $registrant->category->nom }}</p>
        </div>
        @if($registrant->shuttleAller)
            <span class="badge bg-blue-100 text-blue-700">
                Aller {{ $registrant->shuttleAller->horaire }} / Retour {{ $registrant->shuttleRetour->horaire }}
            </span>
        @else
            <span class="badge bg-gray-100 text-gray-500">
                Aucune navette choisie
            </span>
        @endif
    </div>

    <!-- Légende -->
    <div class="flex gap-4 mb-6 text-sm">
        <span class="flex items-center gap-1"><span class="w-4 h-4 bg-green-100 border border-green-400 rounded inline-block"></span> Disponible</span>
        <span class="flex items-center gap-1"><span class="w-4 h-4 bg-orange-100 border border-orange-400 rounded inline-block"></span> Presque pleine</span>
        <span class="flex items-center gap-1"><span class="w-4 h-4 bg-red-100 border border-red-400 rounded inline-block"></span> Complete</span>
        <span class="flex items-center gap-1"><span class="w-4 h-4 bg-purple-100 border border-purple-400 rounded inline-block"></span> Votre choix</span>
    </div>

    <!-- Navettes Aller -->
    <h3 class="text-lg font-bold mb-3">Navette aller</h3>
    <div class="grid grid-cols-3 gap-4 mb-8">
        @foreach($shuttlesAller as $shuttle)
            @php
                $isMine = $registrant->shuttle_aller_id === $shuttle->id;
                $isFull = $shuttle->occupees >= $shuttle->capacite && !$isMine;
                $isAlmostFull = $shuttle->capacite - $shuttle->occupees <= 10 && $shuttle->capacite - $shuttle->occupees > 0;
            @endphp
            <button
                class="border-2 rounded-lg p-6 text-center transition"
                :class="{
                    'bg-purple-100 border-purple-400 ring-2 ring-purple-500': selectedAller === {{ $shuttle->id }},
                    @if($isFull)
                        'bg-red-100 border-red-300 opacity-50 cursor-not-allowed': selectedAller !== {{ $shuttle->id }},
                    @elseif($isAlmostFull)
                        'bg-orange-100 border-orange-400 hover:bg-orange-200 cursor-pointer': selectedAller !== {{ $shuttle->id }},
                    @else
                        'bg-green-100 border-green-400 hover:bg-green-200 cursor-pointer': selectedAller !== {{ $shuttle->id }},
                    @endif
                }"
                @if(!$isFull)
                    @click="selectedAller = {{ $shuttle->id }}"
                @endif
                {{ $isFull ? 'disabled' : '' }}
            >
                <p class="font-bold text-2xl">{{ $shuttle->horaire }}</p>
                <p class="text-sm text-gray-600 mt-1">{{ $shuttle->occupees }}/{{ $shuttle->capacite }} places</p>
            </button>
        @endforeach
    </div>

    <!-- Navettes Retour -->
    <h3 class="text-lg font-bold mb-3">Navette retour</h3>
    <div class="grid grid-cols-3 gap-4 mb-8">
        @foreach($shuttlesRetour as $shuttle)
            @php
                $isMine = $registrant->shuttle_retour_id === $shuttle->id;
                $isFull = $shuttle->occupees >= $shuttle->capacite && !$isMine;
                $isAlmostFull = $shuttle->capacite - $shuttle->occupees <= 10 && $shuttle->capacite - $shuttle->occupees > 0;
            @endphp
            <button
                class="border-2 rounded-lg p-6 text-center transition"
                :class="{
                    'bg-purple-100 border-purple-400 ring-2 ring-purple-500': selectedRetour === {{ $shuttle->id }},
                    @if($isFull)
                        'bg-red-100 border-red-300 opacity-50 cursor-not-allowed': selectedRetour !== {{ $shuttle->id }},
                    @elseif($isAlmostFull)
                        'bg-orange-100 border-orange-400 hover:bg-orange-200 cursor-pointer': selectedRetour !== {{ $shuttle->id }},
                    @else
                        'bg-green-100 border-green-400 hover:bg-green-200 cursor-pointer': selectedRetour !== {{ $shuttle->id }},
                    @endif
                }"
                @if(!$isFull)
                    @click="selectedRetour = {{ $shuttle->id }}"
                @endif
                {{ $isFull ? 'disabled' : '' }}
            >
                <p class="font-bold text-2xl">{{ $shuttle->horaire }}</p>
                <p class="text-sm text-gray-600 mt-1">{{ $shuttle->occupees }}/{{ $shuttle->capacite }} places</p>
            </button>
        @endforeach
    </div>

    <!-- Bouton Valider -->
    <div class="text-center">
        <button
            @click="if (selectedAller && selectedRetour) showConfirm = true"
            :disabled="!selectedAller || !selectedRetour"
            :class="selectedAller && selectedRetour ? 'btn-primary' : 'opacity-40 cursor-not-allowed bg-gray-300 text-white rounded-full px-8 py-3'"
            class="transition"
        >
            Valider mon choix de navette
        </button>
    </div>

    <!-- Modal de confirmation -->
    <div x-show="showConfirm" x-cloak class="fixed inset-0 modal-overlay flex items-center justify-center z-50" @click.self="showConfirm = false">
        <div class="card shadow-xl max-w-sm mx-4 w-full">
            <h3 class="text-xl font-semibold mb-3">Confirmer votre choix</h3>
            <p class="text-gray-500 mb-6">Voulez-vous confirmer vos navettes aller et retour ?</p>
            <form method="POST" action="{{ route('public.choose-navettes') }}">
                @csrf
                <input type="hidden" name="shuttle_aller_id" :value="selectedAller">
                <input type="hidden" name="shuttle_retour_id" :value="selectedRetour">
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary flex-1 justify-center">Confirmer</button>
                    <button type="button" @click="showConfirm = false" class="btn-secondary flex-1 justify-center">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
