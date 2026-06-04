@extends('layouts.admin')

@section('title', 'Aucune edition')

@section('content')
<div class="text-center py-20">
    <h2 class="text-2xl font-bold text-gray-400 mb-4">Aucune edition configuree</h2>
    <p class="text-gray-500">Lancez le seeder pour creer la premiere edition :</p>
    <code class="bg-gray-200 px-4 py-2 rounded mt-2 inline-block">php artisan db:seed</code>
</div>
@endsection
