<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Password - kelolaBidjak</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], } } } }
    </script>
</head>
<body class="antialiased font-sans text-gray-800 flex min-h-screen bg-white">

    {{-- KIRI: Bagian Form Lupa Password --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-24 xl:px-32 relative">

        {{-- Tombol Kembali --}}
        <a href="{{ route('login') }}" class="absolute top-8 left-8 text-sm font-semibold text-gray-500 hover:text-gray-800 transition flex items-center gap-2">
            &larr; Kembali ke Login
        </a>

        <div class="w-full max-w-sm mx-auto">
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Lupa Password? 🔑</h1>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Jangan khawatir! Masukkan alamat email Anda yang terdaftar, dan kami akan mengirimkan tautan aman untuk membuat password baru.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl shadow-sm font-medium border border-emerald-200 flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm leading-tight">{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Alamat Email Terdaftar</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 focus:bg-white transition-colors" placeholder="nama@email.com">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-500" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-blue-200 transition-all hover:-translate-y-0.5">
                        Kirim Tautan Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- KANAN: Bagian Ilustrasi/Branding (Sembunyi di HP) --}}
    <div class="hidden lg:flex lg:w-1/2 bg-teal-600 relative overflow-hidden items-center justify-center">
        {{-- Dekorasi Latar Belakang --}}
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_bottom_right,_var(--tw-gradient-stops))] from-teal-400 via-teal-600 to-teal-900"></div>
        <div class="absolute top-1/4 right-1/4 w-64 h-64 bg-emerald-400 rounded-full mix-blend-multiply filter blur-2xl opacity-50 animate-blob"></div>
        <div class="absolute bottom-1/4 left-1/4 w-72 h-72 bg-cyan-400 rounded-full mix-blend-multiply filter blur-2xl opacity-50 animate-blob animation-delay-2000"></div>
        
        <div class="relative z-10 px-12 text-center text-white">
            <h2 class="text-4xl font-extrabold tracking-tight mb-4">Kelola Bidjak</h2>
            <p class="text-teal-50 text-lg leading-relaxed">Kehilangan akses? Kami di sini untuk membantu Anda memulihkan akun dengan aman dan cepat.</p>
        </div>
    </div>

</body>
</html>