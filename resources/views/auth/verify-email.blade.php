<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email - kelolaBidjak</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], } } } }
    </script>
</head>
<body class="antialiased font-sans text-gray-800 flex min-h-screen bg-white">

    {{-- KIRI: Bagian Info & Tombol Verifikasi --}}
    <div class="w-full lg:w-1/2 flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-24 xl:px-32 relative">

        <div class="w-full max-w-sm mx-auto">
            <div class="mb-8">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h1 class="text-3xl font-extrabold text-gray-900 mb-4">Cek Email Anda ✉️</h1>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Terima kasih telah bergabung dengan kelolaBidjak! Sebelum memulai, mohon verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan. 
                    <br><br>
                    Jika Anda tidak menemukan email dari kami, coba periksa folder spam atau minta kami mengirim ulang.
                </p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-8 p-4 bg-emerald-50 text-emerald-700 rounded-xl shadow-sm font-medium border border-emerald-200 flex items-start gap-3">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-sm leading-tight">Tautan verifikasi baru telah berhasil dikirimkan ke alamat email Anda.</span>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">
                <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-200 transition-all hover:-translate-y-0.5">
                        Kirim Ulang Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto text-center sm:text-right">
                    @csrf
                    <button type="submit" class="text-sm font-bold text-gray-500 hover:text-red-600 transition-colors">
                        Keluar Akun
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- KANAN: Bagian Ilustrasi/Branding (Sembunyi di HP) --}}
    <div class="hidden lg:flex lg:w-1/2 bg-cyan-600 relative overflow-hidden items-center justify-center">
        {{-- Dekorasi Latar Belakang --}}
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-cyan-400 via-cyan-600 to-cyan-900"></div>
        <div class="absolute top-1/3 right-1/4 w-72 h-72 bg-emerald-400 rounded-full mix-blend-multiply filter blur-2xl opacity-40 animate-blob"></div>
        <div class="absolute bottom-1/4 left-1/3 w-80 h-80 bg-blue-400 rounded-full mix-blend-multiply filter blur-2xl opacity-40 animate-blob animation-delay-2000"></div>
        
        <div class="relative z-10 px-12 text-center text-white">
            <h2 class="text-4xl font-extrabold tracking-tight mb-4">kelolaBidjak</h2>
            <p class="text-cyan-50 text-lg leading-relaxed">Satu langkah kecil lagi. Lindungi akun Anda dan mulailah perjalanan finansial yang lebih baik.</p>
        </div>
    </div>

</body>
</html>