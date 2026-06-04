@extends('layouts.public')

@section('title', 'Confirmation navette')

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
            <strong>{{ $registrant->nomComplet() }}</strong>, vos navettes sont reservees.
        </p>

        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex justify-around">
                <div class="text-center">
                    <p class="text-sm text-gray-500 mb-1">Aller</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $registrant->shuttleAller->horaire }}</p>
                </div>
                <div class="text-center">
                    <p class="text-sm text-gray-500 mb-1">Retour</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $registrant->shuttleRetour->horaire }}</p>
                </div>
            </div>
        </div>

        <div class="flex gap-3 justify-center">
            <a href="{{ route('public.navettes') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">
                Changer de navette
            </a>
        </div>
    </div>
</div>
@endsection
