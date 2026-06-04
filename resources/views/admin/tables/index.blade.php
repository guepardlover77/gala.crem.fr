@extends('layouts.admin')

@section('title', 'Tables')

@section('content')
<h2 class="text-2xl font-bold mb-6">Plan de salle ({{ $edition->nb_tables }} tables de {{ $edition->places_par_table }})</h2>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    @foreach($tables as $table)
        @php
            $placesRestantes = $edition->places_par_table - $table->registrants_count;
            $bgColor = $table->registrants_count === 0 ? 'bg-gray-50 border-gray-200' :
                       ($placesRestantes === 0 ? 'bg-green-50 border-green-300' : 'bg-yellow-50 border-yellow-300');
        @endphp
        <div class="rounded-lg shadow border-2 {{ $bgColor }} p-4" x-data="{ open: false }">
            <div class="flex justify-between items-center cursor-pointer" @click="open = !open">
                <h3 class="font-bold">Table {{ $table->numero }}</h3>
                <span class="text-sm font-semibold {{ $placesRestantes === 0 ? 'text-green-700' : ($table->registrants_count > 0 ? 'text-yellow-700' : 'text-gray-500') }}">
                    {{ $table->registrants_count }}/{{ $edition->places_par_table }}
                </span>
            </div>

            <div x-show="open" x-collapse class="mt-3">
                @forelse($table->registrants as $reg)
                    <div class="flex items-center justify-between py-1 text-sm border-b last:border-0">
                        <span>{{ $reg->nomComplet() }} <span class="text-gray-400">({{ $reg->category->nom }})</span></span>
                        <div class="flex gap-1">
                            <form method="POST" action="{{ route('admin.tables.remove', $reg) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-red-500 hover:text-red-700 text-xs" title="Retirer">&times;</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">Vide</p>
                @endforelse

                @if($table->registrants_count > 0 && $placesRestantes > 0)
                    <p class="text-xs text-gray-400 mt-2">{{ $placesRestantes }} place(s) restante(s)</p>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection
