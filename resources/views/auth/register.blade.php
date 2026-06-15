<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Kelola Bidjak</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], } } } }
    </script>
</head>
<body class="antialiased font-sans text-gray-800 flex min-h-screen bg-white">

    {{-- KIRI: Bagian Form Register --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-24 xl:px-32 relative">
        
        {{-- Tombol Kembali --}}
        <a href="/" class="absolute top-8 left-8 text-sm font-semibold text-gray-500 hover:text-gray-800 transition flex items-center gap-2">
            &larr; Beranda
        </a>

        <div class="w-full max-w-sm mx-auto">
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Buat Akun Baru </h1>
                <p class="text-gray-500 text-sm">Daftar secara gratis dan mulai atur keuangan Anda hari ini.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition-colors" placeholder="Misal: Budi Santoso">
                    <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-red-500" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition-colors" placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-500" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition-colors" placeholder="Minimal 8 karakter">
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-500" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition-colors" placeholder="Ulangi password">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-red-500" />
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-200 transition-all hover:-translate-y-0.5">
                        Daftar Sekarang
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-700 transition">Masuk di sini</a>
            </p>
        </div>
    </div>

    {{-- KANAN: Bagian Ilustrasi/Branding (Sembunyi di HP) --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gray-900 relative overflow-hidden items-center justify-center">
        {{-- Dekorasi Latar Belakang --}}
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_left,_var(--tw-gradient-stops))] from-blue-900 via-gray-900 to-black"></div>
        <div class="absolute top-1/4 right-1/4 w-64 h-64 bg-blue-500 rounded-full mix-blend-screen filter blur-[100px] opacity-40"></div>
        <div class="absolute bottom-1/4 left-1/4 w-64 h-64 bg-emerald-500 rounded-full mix-blend-screen filter blur-[100px] opacity-20"></div>
        
        <div class="relative z-10 px-12 text-center text-white">
            <h2 class="text-4xl font-extrabold tracking-tight mb-4">Kelola Bidjak</h2>
            <p class="text-gray-400 text-lg">Kelola dan catat Keuangan Anda dengan Bidjak.</p>
        </div>
    </div>

</body>
</html>