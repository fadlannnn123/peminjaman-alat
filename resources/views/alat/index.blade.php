<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Alat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-slate-100 font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gradient-to-b from-indigo-700 to-purple-700 text-white p-6 shadow-xl">
        <h1 class="text-2xl font-bold mb-10"> peminjaman alat</h1>

        <nav class="space-y-4">
            <a href="/dashboard" class="block px-4 py-3 rounded-xl bg-white/20">
                 Dashboard
            </a>
            <a href="{{ route('alat.index') }}" class="block px-4 py-3 rounded-xl hover:bg-white/20">
                 Data Alat
            

    </aside>

    <!-- MAIN -->
    <main class="flex-1 p-10">

        <!-- NAVBAR -->
        <div class="flex justify-between items-center mb-10">
            <h2 class="text-3xl font-bold text-gray-800">📦 Data Alat</h2>
            <span class="text-gray-600">Halo, {{ auth()->user()->name ?? 'User' }}</span>
        </div>

        <!-- STAT CARD -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white rounded-2xl p-6 shadow">
                <p class="text-gray-500 text-sm">Total Alat</p>
                <p class="text-3xl font-bold">{{ $alats->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow">
                <p class="text-gray-500 text-sm">Tersedia</p>
                <p class="text-3xl font-bold text-green-600">
                    {{ $alats->where('status','tersedia')->count() }}
                </p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow">
                <p class="text-gray-500 text-sm">Dipinjam</p>
                <p class="text-3xl font-bold text-red-600">
                    {{ $alats->where('status','dipinjam')->count() }}
                </p>
            </div>
        </div>

        <!-- FORM TAMBAH -->
        <div class="bg-white rounded-2xl shadow p-8 mb-10">
            <h3 class="text-xl font-semibold mb-6">➕ Tambah Alat</h3>

            <form action="{{ route('alat.store') }}" method="POST" class="grid md:grid-cols-3 gap-6">
                @csrf
                <input type="text" name="nama" placeholder="Nama alat" required
                       class="px-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500">

                <input type="text" name="kategori" placeholder="Kategori" required
                       class="px-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500">

                <button
                    class="bg-indigo-600 text-white rounded-xl px-6 py-3 hover:bg-indigo-700 transition">
                    Simpan
                </button>
            </form>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-slate-100 text-gray-600 text-sm">
                <tr>
                    <th class="p-4 text-center">No</th>
                    <th class="p-4 text-left">Nama</th>
                    <th class="p-4 text-center">Kategori</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($alats as $alat)
                    <tr class="hover:bg-indigo-50">
                        <td class="p-4 text-center">{{ $loop->iteration }}</td>
                        <td class="p-4 font-semibold">{{ $alat->nama }}</td>
                        <td class="p-4 text-center">{{ $alat->kategori }}</td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs
                            {{ $alat->status == 'tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($alat->status) }}
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <form action="{{ route('alat.destroy',$alat->id) }}" method="POST"
                                  onsubmit="return confirmDelete(event)">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-10 text-center text-gray-400">
                            Data alat belum ada
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <footer class="mt-10 text-center text-gray-400 text-sm">
            
        </footer>

    </main>
</div>

<!-- SWEETALERT -->
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        timer: 2000,
        showConfirmButton: false
    })
</script>
@endif

<script>
    function confirmDelete(e){
        e.preventDefault()
        Swal.fire({
            title: 'Yakin?',
            text: 'Data akan dihapus permanen',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus'
        }).then((result)=>{
            if(result.isConfirmed){
                e.target.submit()
            }
        })
    }
</script>

</body>
</html>
