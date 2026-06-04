<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inscription') - Gala CREM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <header class="bg-indigo-700 text-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <h1 class="text-xl font-bold">Gala CREM - Inscription</h1>
                <nav class="flex gap-4 text-sm">
                    <a href="{{ route('inscription.index') }}" class="hover:text-indigo-200 {{ request()->routeIs('inscription.index') ? 'underline' : '' }}">Liste</a>
                    <a href="{{ route('inscription.create') }}" class="hover:text-indigo-200 {{ request()->routeIs('inscription.create') ? 'underline' : '' }}">+ Nouvelle inscription</a>
                </nav>
            </div>
            <div class="flex items-center gap-4 text-sm">
                @if(in_array(auth()->user()->email, config('services.admin_emails', [])))
                    <a href="{{ route('admin.dashboard') }}" class="text-indigo-200 hover:text-white">Administration</a>
                @endif
                <span class="text-indigo-200">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-indigo-300 hover:text-white">Deconnexion</button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-6">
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
</body>
</html>
