<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'kelolaBidjak') }}</title>
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect x='2' y='2' width='20' height='20' rx='5' fill='%232563eb'/%3E%3Cpath d='M12 7v10m-5-5h10' stroke='white' stroke-width='2.5' stroke-linecap='round'/%3E%3C/svg%3E">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Timpa font bawaan Tailwind dengan Plus Jakarta Sans */
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            
            @keyframes slide-up {
                from { transform: translateY(100%); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
            .animate-slide-up { animation: slide-up 0.4s ease-out; }
        </style>
    </head>
    <body class="antialiased bg-gray-50 text-gray-800 selection:bg-blue-100 selection:text-blue-900">
        <div class="min-h-screen">
            
            {{-- Panggil Navbar Utama --}}
            @include('layouts.navigation')

            {{-- Header (Jika Ada) --}}
            @isset($header)
                <header class="bg-white shadow-sm border-b border-gray-100 relative z-10">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            {{-- Konten Halaman --}}
            <main class="py-6">
                 @yield('content')
            </main>
        </div>

        {{-- ================= POPUP NOTIFIKASI ANGGARAN ================= --}}
        @if(auth()->check() && auth()->user()->unreadNotifications->count())
            @php
                $notif = auth()->user()->unreadNotifications->first();
            @endphp

            {{-- Backdrop Hitam Transparan --}}
            <div class="fixed inset-0 flex items-center justify-center bg-gray-900/60 z-[9999] px-4 backdrop-blur-sm transition-opacity">
                
                {{-- Kotak Putih Popup --}}
                <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-sm border-t-4 border-red-500 relative flex flex-col animate-slide-up">
                    
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-red-100 rounded-full mr-3 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h3 class="font-bold text-lg text-gray-900 leading-tight">Peringatan Anggaran!</h3>
                    </div>

                    <p class="text-gray-600 text-sm mb-6 leading-relaxed">
                        {{ $notif->data['message'] ?? 'Ada pengeluaran yang melampaui batas bulan ini.' }}
                    </p>

                    {{-- Form & Tombol Tutup --}}
                    <form method="POST" action="{{ route('notif.read') }}" class="mt-auto">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-bold transition-colors shadow-md shadow-red-200">
                            Saya Mengerti & Tutup
                        </button>
                    </form>

                </div>
            </div>
        @endif
        
      {{-- SweetAlert2 CDN & Global Script --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // 1. POP-UP UNTUK KONFIRMASI HAPUS
            const deleteForms = document.querySelectorAll('.form-delete');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault(); 
                    const pesan = form.getAttribute('data-confirm') || 'Data yang dihapus tidak dapat dikembalikan.';

                    Swal.fire({
                        title: 'Apakah Anda Yakin?',
                        text: pesan,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444', 
                        cancelButtonColor: '#9ca3af', 
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal',
                        customClass: {
                            popup: 'rounded-2xl',
                            confirmButton: 'px-4 py-2 rounded-xl font-bold text-white bg-red-500 hover:bg-red-600 transition',
                            cancelButton: 'px-4 py-2 rounded-xl font-bold text-white bg-gray-400 hover:bg-gray-500 transition'
                        },
                        buttonsStyling: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); 
                        }
                    });
                });
            });

            // 2. POP-UP UNTUK NOTIFIKASI BERHASIL (SUCCESS)
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2500,
                    customClass: { popup: 'rounded-2xl' }
                });
            @endif

            // 3. POP-UP UNTUK NOTIFIKASI GAGAL/ERROR
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{!! session('error') !!}',
                    confirmButtonColor: '#3b82f6',
                    customClass: { 
                        popup: 'rounded-2xl',
                        confirmButton: 'px-4 py-2 rounded-xl font-bold text-white bg-blue-500 hover:bg-blue-600 transition'
                    },
                    buttonsStyling: false
                });
            @endif

        });
    </script>
</body>
    </body>
</html>