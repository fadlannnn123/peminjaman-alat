<x-layouts.admin title="Dashboard" header="Dashboard">

    <!-- STAT CARD -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-sm text-gray-500">Total Alat</h3>
            <p class="text-3xl font-bold text-indigo-600">
                {{ $totalAlat }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-sm text-gray-500">Sedang Dipinjam</h3>
            <p class="text-3xl font-bold text-yellow-500">
                {{ $sedangDipinjam ?? 0 }}

            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-sm text-gray-500">Dikembalikan</h3>
            <p class="text-3xl font-bold text-green-600">
                {{ $dikembalikan ?? 0 }}

            </p>
        </div>

    </div>

    <!-- WELCOME -->
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-semibold mb-2">Selamat Datang 👋</h2>
        <p class="text-gray-600">
            Anda login sebagai
            <strong>{{ Auth::user()->name }}</strong>.
            Silakan pilih menu di samping.
        </p>
    </div>

</x-layouts.admin>
