@extends('layouts.public')

@section('title', 'Confirmation')

@section('content')
<div class="max-w-lg mx-auto mt-8">
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <div class="text-green-500 mb-4">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h2 class="text-2xl font-bold mb-2">C'est confirme !</h2>
        <p class="text-gray-600 mb-6">
            <strong>{{ $registrant->nomComplet() }}</strong>, vous etes a la
            <strong class="text-blue-600">Table {{ $registrant->table->numero }}</strong>.
        </p>

        @if($registrant->table->registrants->count() > 1)
            <div class="bg-gray-50 rounded-lg p-4 text-left mb-6">
                <h3 class="font-semibold mb-2">A votre table :</h3>
                <ul class="space-y-1">
                    @foreach($registrant->table->registrants as $companion)
                        @if($companion->id !== $registrant->id)
                            <li class="text-gray-700">{{ $companion->nomComplet() }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex gap-3 justify-center">
            <a href="{{ route('public.tables') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                Changer de table
            </a>
        </div>
    </div>
</div>
@endsection
