<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sistem Peminjaman Alat' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-indigo-700 text-white flex flex-col">
        <div class="px-6 py-4 text-xl font-bold border-b border-indigo-600">
            Peminjaman Alat
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('dashboard') }}"
               class="block px-4 py-2 rounded hover:bg-indigo-800 {{ request()->routeIs('dashboard') ? 'bg-indigo-800' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('alat.index') }}"
               class="block px-4 py-2 rounded hover:bg-indigo-800 {{ request()->routeIs('alat.*') ? 'bg-indigo-800' : '' }}">
                Data Alat
            </a>
        </nav>

        <div class="px-6 py-4 border-t border-indigo-600">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left text-red-200 hover:text-white">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- CONTENT -->
    <main class="flex-1">

        <!-- TOPBAR -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-semibold text-gray-800">
                {{ $header ?? '' }}
            </h1>
            <span class="text-sm text-gray-600">
                {{ Auth::user()->name }}
            </span>
        </header>

        <!-- MAIN -->
        <section class="p-6">
            {{ $slot }}
        </section>

    </main>

</div>

@stack('scripts')
</body>
</html>
