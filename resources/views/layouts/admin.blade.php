<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>

    <!-- ✅ Tailwind CDN instead of Vite -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body class="bg-gray-100 flex">

    <!-- ========== SIDEBAR ========== -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen p-4">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold">JokiGame Admin</h2>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('admin.dashboard') }}"
                class="block p-3 rounded hover:bg-gray-700 transition">
                Dashboard
            </a>

            <a href="{{ route('admin.games.index') }}"
                class="block p-3 rounded hover:bg-gray-700 transition">
                Games
            </a>

            <a href="{{ route('admin.ranks.index') }}"
                class="block p-3 rounded hover:bg-gray-700 transition">
                Ranks
            </a>

            <a href="{{ route('admin.packages.index') }}"
                class="block p-3 rounded hover:bg-gray-700 transition">
                Packages
            </a>

            <a href="{{ route('admin.orders.index') }}"
                class="block p-3 rounded hover:bg-gray-700 transition">
                Orders
            </a>
        </nav>
    </aside>

    <!-- ========== MAIN CONTENT ========== -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</body>
</html>
