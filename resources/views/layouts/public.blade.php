<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gala CREM')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">
    <header class="nav-frosted sticky top-0 z-40">
        <div class="max-w-4xl mx-auto px-6 py-4">
            <h1 class="text-xl font-semibold text-gray-900 tracking-tight">Gala du CREM</h1>
        </div>
    </header>

    <main class="flex-1 max-w-4xl mx-auto px-4 py-8 w-full">
        @if(session('error'))
            <div class="alert bg-red-50 border-red-300 text-red-700 mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert bg-green-50 border-green-300 text-green-700 mb-6">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer mt-auto text-center">
        CREM — Comité Régional des Étudiants en Médecine
    </footer>
</body>
</html>
