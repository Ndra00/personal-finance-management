@extends('layouts.app')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-8">
    
    {{-- Header Halaman --}}
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Pengaturan Profil</h1>
        <p class="text-gray-500 mt-2">Kelola informasi identitas, keamanan kata sandi, dan privasi akun kelolaBidjak Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- Sisi Kiri: Navigasi Cepat (Opsi Tambahan agar tidak kosong) --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 text-2xl font-bold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900">{{ Auth::user()->name }}</h2>
                        <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <nav class="space-y-1">
                    <div class="px-4 py-3 bg-blue-50 text-blue-700 rounded-xl font-bold text-sm flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Informasi Umum
                    </div>
                    <div class="px-4 py-3 text-gray-500 hover:bg-gray-50 rounded-xl font-medium text-sm flex items-center gap-3 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        Keamanan
                    </div>
                </nav>
            </div>
        </div>

        {{-- Sisi Kanan: Form-Form Pengaturan --}}
        <div class="lg:col-span-8 space-y-8">
            
            {{-- Update Informasi Profil --}}
            <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-sm border border-gray-100">
                <div class="max-w-xl">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Informasi Profil</h3>
                    <p class="text-sm text-gray-500 mb-8">Perbarui nama lengkap dan alamat email akun Anda.</p>
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password --}}
            <div class="bg-white p-6 sm:p-10 rounded-2xl shadow-sm border border-gray-100">
                <div class="max-w-xl">
                    <h3 class="text-lg font-bold text-gray-900 mb-1">Perbarui Password</h3>
                    <p class="text-sm text-gray-500 mb-8">Pastikan akun Anda menggunakan password yang panjang dan acak untuk tetap aman.</p>
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Hapus Akun --}}
            <div class="bg-red-50 p-6 sm:p-10 rounded-2xl border border-red-100">
                <div class="max-w-xl">
                    <h3 class="text-lg font-bold text-red-900 mb-1">Hapus Akun</h3>
                    <p class="text-sm text-red-700 mb-8">Sekali Anda menghapus akun, semua data transaksi dan anggaran akan dihapus secara permanen. Mohon berhati-hati.</p>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</div>
@endsection