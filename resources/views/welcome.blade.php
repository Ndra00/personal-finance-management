<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Manajer Keuangan') }}</title>
    
    {{-- Font Google: Plus Jakarta Sans (Sangat populer untuk aplikasi FinTech) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="antialiased bg-white text-gray-800 selection:bg-blue-100 selection:text-blue-900">

    {{-- ================= NAVBAR ================= --}}
    <nav class="absolute top-0 w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-6 flex justify-between items-center">
            {{-- Logo --}}
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-gray-900">Kelola<span class="text-blue-600">Bidjak</span></span>
            </div>

            {{-- Auth Links --}}
            <div class="hidden md:flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-600 hover:text-blue-600 transition">Ke Dashboard &rarr;</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600 hover:text-blue-600 transition">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 text-sm font-bold text-white bg-gray-900 hover:bg-gray-800 rounded-xl transition shadow-md">Daftar Gratis</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    {{-- ================= HERO SECTION ================= --}}
    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        {{-- Background Gradient & Dekorasi --}}
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-blue-50 via-white to-white -z-10"></div>
        <div class="absolute top-20 right-0 w-96 h-96 bg-blue-100/50 rounded-full blur-3xl -z-10"></div>
        <div class="absolute bottom-0 left-10 w-72 h-72 bg-emerald-50/60 rounded-full blur-3xl -z-10"></div>

        <div class="max-w-7xl mx-auto px-6 text-center">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-bold uppercase tracking-widest mb-8">
                <span class="relative flex h-2 w-2">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                </span>
                Aplikasi Keuangan No. 1
            </div>

            {{-- Judul Utama --}}
            <h1 class="text-5xl lg:text-7xl font-extrabold text-gray-900 tracking-tight leading-tight mb-6">
                Atur Keuangan Jadi <br class="hidden lg:block">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-emerald-500">Lebih Menyenangkan</span>
            </h1>
            
            {{-- Subjudul --}}
            <p class="max-w-2xl mx-auto text-lg text-gray-500 mb-10 leading-relaxed">
                Pantau pengeluaran, buat anggaran bulanan, dan capai kebebasan finansial Anda dengan platform manajemen keuangan yang sederhana dan modern.
            </p>

            {{-- Call to Action Buttons --}}
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto px-8 py-4 text-base font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-2xl shadow-lg shadow-blue-200 transition-all hover:-translate-y-1 flex items-center justify-center gap-2">
                            Lanjut ke Dashboard <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-4 text-base font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-2xl shadow-lg shadow-blue-200 transition-all hover:-translate-y-1 flex items-center justify-center gap-2">
                                Mulai Sekarang, Gratis!
                            </a>
                        @endif
                        <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-4 text-base font-bold text-gray-700 bg-white border-2 border-gray-100 hover:border-gray-200 rounded-2xl transition-all hover:-translate-y-1 flex items-center justify-center">
                            Masuk ke Akun
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </div>

    {{-- ================= FITUR HIGHLIGHT ================= --}}
    <div class="max-w-7xl mx-auto px-6 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Fitur 1 --}}
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow duration-300">
                <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Catat Transaksi</h3>
                <p class="text-gray-500 leading-relaxed text-sm">Lacak setiap pemasukan dan pengeluaran harian Anda dengan mudah dan rapi.</p>
            </div>

            {{-- Fitur 2 --}}
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow duration-300">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Manajemen Anggaran</h3>
                <p class="text-gray-500 leading-relaxed text-sm">Tetapkan batas anggaran bulanan agar Anda tidak pernah *overbudget* lagi.</p>
            </div>

            {{-- Fitur 3 --}}
            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl transition-shadow duration-300">
                <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Kelola Banyak Dompet</h3>
                <p class="text-gray-500 leading-relaxed text-sm">Pisahkan saldo Bank, E-Wallet, dan uang tunai Anda dalam satu tempat praktis.</p>
            </div>
        </div>
    </div>

</body>
</html>