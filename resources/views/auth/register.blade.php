<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Sistem Peminjaman Alat</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500">

    <!-- KIRI -->
    <div class="hidden lg:flex w-1/2 p-16 text-white flex-col justify-center">
        <h1 class="text-5xl font-extrabold mb-6 leading-tight">
            Sistem<br>Peminjaman Alat
        </h1>
        <p class="text-lg text-white/90 leading-relaxed">
            Kelola peminjaman, pengembalian, dan inventaris alat
            dengan sistem yang rapi, cepat, dan profesional.
        </p>

        <div class="mt-10 space-y-3 text-white/80">
            <p>✔ Mudah digunakan</p>
            <p>✔ Aman & terstruktur</p>
            <p>✔ Cocok untuk instansi & sekolah</p>
        </div>
    </div>

    <!-- KANAN -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6">
        <div class="w-full max-w-md backdrop-blur-lg bg-white/90 rounded-2xl shadow-2xl p-8">

            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                Buat Akun
            </h2>
            <p class="text-gray-600 mb-6">
                Daftarkan akun untuk mulai menggunakan sistem
            </p>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="Nama lengkap" required>
                    @error('name')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="email@example.com" required>
                    @error('email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password"
                        class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="••••••••" required>
                    @error('password')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi -->
                <div>
                    <label class="text-sm font-medium text-gray-700">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        class="mt-1 w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="••••••••" required>
                </div>

                <!-- Button -->
                <button type="submit"
                    class="w-full py-3 mt-4 rounded-lg bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold tracking-wide hover:opacity-90 transition">
                    DAFTAR
                </button>

                <p class="text-center text-sm text-gray-600 mt-4">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">
                        Login
                    </a>
                </p>
            </form>
        </div>
    </div>

</body>
</html>
