<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Gala CREM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white min-h-screen fixed">
            <div class="p-6">
                <h1 class="text-xl font-bold">Gala CREM</h1>
                <p class="text-gray-400 text-sm">Administration</p>
            </div>
            <nav class="mt-4">
                <a href="{{ route('admin.dashboard') }}" class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    Tableau de bord
                </a>
                <a href="{{ route('admin.registrants.index') }}" class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.registrants.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    Inscrits
                </a>
                <a href="{{ route('admin.tables.index') }}" class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.tables.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    Tables
                </a>
                <a href="{{ route('admin.edition.edit') }}" class="block px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('admin.edition.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    Edition
                </a>
                <div class="border-t border-gray-700 mt-4 pt-4">
                    <p class="px-6 text-xs text-gray-500 uppercase mb-2">Exports</p>
                    <a href="{{ route('admin.exports.registrants') }}" class="block px-6 py-2 text-sm hover:bg-gray-800">
                        Liste des inscrits
                    </a>
                    <a href="{{ route('admin.exports.seating') }}" class="block px-6 py-2 text-sm hover:bg-gray-800">
                        Plan de salle
                    </a>
                    <a href="{{ route('admin.exports.dietary') }}" class="block px-6 py-2 text-sm hover:bg-gray-800">
                        Regimes alimentaires
                    </a>
                </div>
            </nav>
            <div class="absolute bottom-0 w-full border-t border-gray-700">
                @if(in_array(auth()->user()->email, config('services.vente_emails', [])))
                    <a href="{{ route('inscription.index') }}" class="block px-6 py-3 text-sm text-indigo-400 hover:bg-gray-800 hover:text-indigo-300">
                        Espace Vente
                    </a>
                @endif
                <div class="flex items-center justify-between p-4 border-t border-gray-700">
                    <span class="text-sm text-gray-400">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-400 hover:text-red-300">Deconnexion</button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Content -->
        <main class="ml-64 flex-1 p-8">
            @if(session('success'))
                <div class="alert bg-green-50 border-green-300 text-green-700 mb-6" x-data="{ show: true }" x-show="show">
                    {{ session('success') }}
                    <button @click="show = false" class="float-right text-green-500 hover:text-green-700">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert bg-red-50 border-red-300 text-red-700 mb-6" x-data="{ show: true }" x-show="show">
                    {{ session('error') }}
                    <button @click="show = false" class="float-right text-red-400 hover:text-red-600">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
