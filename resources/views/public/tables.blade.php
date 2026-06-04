@extends('layouts.public')

@section('title', 'Choix de table')

@section('content')
<div x-data="{ selectedTable: null, showConfirm: false }">
    <!-- Infos inscrit -->
    <div class="card mb-6 flex justify-between items-center">
        <div>
            <p class="font-semibold">{{ $registrant->nomComplet() }}</p>
            <p class="text-sm text-gray-500">{{ $registrant->category->nom }}</p>
        </div>
        @if($registrant->table)
            <span class="badge bg-blue-100 text-blue-700">
                Table {{ $registrant->table->numero }}
            </span>
        @else
            <span class="badge bg-gray-100 text-gray-500">
                Aucune table choisie
            </span>
        @endif
    </div>

    <!-- Légende -->
    <div class="flex gap-4 mb-4 text-sm">
        <span class="flex items-center gap-1"><span class="w-4 h-4 bg-green-100 border border-green-400 rounded inline-block"></span> Disponible</span>
        <span class="flex items-center gap-1"><span class="w-4 h-4 bg-orange-100 border border-orange-400 rounded inline-block"></span> Presque pleine</span>
        <span class="flex items-center gap-1"><span class="w-4 h-4 bg-red-100 border border-red-400 rounded inline-block"></span> Complete</span>
        <span class="flex items-center gap-1"><span class="w-4 h-4 bg-blue-100 border border-blue-400 rounded inline-block"></span> Votre table</span>
    </div>

    <!-- Grille des tables -->
    <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-3">
        @foreach($tables as $table)
            @php
                $isMine = $registrant->table_id === $table->id;
                $isFull = $table->places_restantes <= 0 && !$isMine;
                $isAlmostFull = $table->places_restantes <= 2 && $table->places_restantes > 0;

                if ($isMine) {
                    $colorClass = 'bg-blue-100 border-blue-400 hover:bg-blue-200';
                } elseif ($isFull) {
                    $colorClass = 'bg-red-100 border-red-300 opacity-50 cursor-not-allowed';
                } elseif ($isAlmostFull) {
                    $colorClass = 'bg-orange-100 border-orange-400 hover:bg-orange-200 cursor-pointer';
                } else {
                    $colorClass = 'bg-green-100 border-green-400 hover:bg-green-200 cursor-pointer';
                }
            @endphp

            <button
                class="border-2 rounded-lg p-3 text-center transition {{ $colorClass }}"
                {{ $isFull ? 'disabled' : '' }}
                @if(!$isFull)
                    @click="selectedTable = {{ $table->id }}; showConfirm = true"
                @endif
            >
                <p class="font-bold text-lg">{{ $table->numero }}</p>
                <p class="text-xs text-gray-600">{{ $edition->places_par_table - $table->places_restantes }}/{{ $edition->places_par_table }}</p>
            </button>
        @endforeach
    </div>

    <!-- Modal de confirmation -->
    <div x-show="showConfirm" x-cloak class="fixed inset-0 modal-overlay flex items-center justify-center z-50" @click.self="showConfirm = false">
        <div class="card shadow-xl max-w-sm mx-4 w-full">
            <h3 class="text-xl font-semibold mb-3">Confirmer votre choix</h3>
            <p class="text-gray-500 mb-6">Voulez-vous vous placer à cette table ?</p>
            <form method="POST" action="{{ route('public.choose-table') }}">
                @csrf
                <input type="hidden" name="table_id" :value="selectedTable">
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary flex-1 justify-center">Confirmer</button>
                    <button type="button" @click="showConfirm = false" class="btn-secondary flex-1 justify-center">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
