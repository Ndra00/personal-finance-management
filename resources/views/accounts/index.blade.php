@extends('layouts.app')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-8">
    
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800">Metode Pembayaran / Akun</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola daftar rekening bank dan dompet digital Anda.</p>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-8 flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- ================= FORM TAMBAH AKUN (Format Atas-Bawah) ================= --}}
    {{-- max-w-2xl agar form tidak melebar ke ujung kanan --}}
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-12 max-w-2xl">
        <h2 class="text-lg font-bold mb-6 text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Akun Baru
        </h2>
        
        <form method="POST" action="{{ route('accounts.store') }}" class="space-y-5">
            @csrf
            
            {{-- Nama Akun --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Rekening / E-Wallet</label>
                <input type="text" 
                       name="name" 
                       autocomplete="off"
                       class="w-full rounded-xl border-gray-200 focus:ring-blue-500 focus:border-blue-500 shadow-sm" 
                       placeholder="Contoh: BCA, GoPay, Uang Tunai" 
                       required>
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            {{-- Saldo Awal (Dengan Format Rupiah) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Saldo Awal (Rp)</label>
                
                {{-- Input yang dilihat User (Bisa diketik titik) --}}
                <input type="text" 
                       id="balance_display"
                       class="w-full rounded-xl border-gray-200 focus:ring-blue-500 focus:border-blue-500 shadow-sm" 
                       placeholder="Contoh: 100.000">
                       
                {{-- Input tersembunyi yang dikirim ke Laravel (Angka bersih) --}}
                <input type="hidden" name="balance" id="balance_hidden" value="0">
                
                <p class="text-[10px] text-gray-400 mt-1.5">*Kosongkan jika saldo awal Rp 0</p>
            </div>

            <div class="pt-2">
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3 rounded-xl transition duration-200 shadow-sm flex items-center gap-2">
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>

    {{-- ================= LIST AKUN DALAM BENTUK KARTU (Grid 3 Kolom) ================= --}}
    <h2 class="text-lg font-bold mb-5 text-gray-800">Daftar Akun Anda</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($accounts as $account)
            <div class="relative overflow-hidden p-6 bg-gradient-to-br from-white to-blue-50/30 border border-blue-100 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                
                {{-- Dekorasi Latar --}}
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-100 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                
                <div class="relative z-10 flex justify-between items-start">
                    <div>
                        <p class="text-xs text-blue-600 uppercase tracking-widest font-bold mb-1">{{ $account->name }}</p>
                        <p class="text-sm font-medium text-gray-500 mb-0.5">Total Saldo</p>
                        <h3 class="text-2xl font-black text-gray-900 tracking-tight">
                        Rp {{ number_format(max(0, $account->balance), 0, ',', '.') }}
                        </h3>
                    </div>

                    {{-- LOGIKA TOMBOL HAPUS DOMPET PINTAR --}}
                    <div class="flex items-center">
                        @if($account->balance == 0)
                            {{-- Jika saldo Rp 0, tampilkan tombol hapus warna merah --}}
                           <form action="{{ route('accounts.destroy', $account->id) }}" method="POST" class="form-delete" data-confirm="Dompet ini akan dihapus secara permanen beserta seluruh riwayatnya.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:text-white hover:bg-red-600 rounded-lg transition-all shadow-sm" title="Hapus Dompet">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        @else
                            {{-- Jika saldo MASIH ADA, tombol warna abu-abu & kursor dilarang --}}
                            <button type="button" onclick="alert('Dompet ini tidak bisa dihapus karena masih ada saldo (Rp {{ number_format($account->balance, 0, ',', '.') }}). Pindahkan atau habiskan uangnya terlebih dahulu!')" class="p-2 text-gray-300 cursor-not-allowed hover:bg-gray-50 rounded-lg transition-all" title="Kosongkan saldo untuk menghapus">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        @endif
                    </div>
                        
                    {{-- Ikon Dompet --}}
                    <div class="bg-white p-3 rounded-full shadow-sm border border-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 py-12 flex flex-col items-center justify-center text-gray-400 bg-white rounded-2xl border-2 border-dashed border-gray-200">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                </div>
                <p class="font-medium text-gray-500">Belum ada akun yang terdaftar.</p>
                <p class="text-sm mt-1">Silakan tambah rekening atau dompet digital Anda di atas.</p>
            </div>
        @endforelse
    </div>
    
</div>

{{-- Script untuk Format Rupiah Otomatis --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const displayInput = document.getElementById('balance_display');
        const hiddenInput = document.getElementById('balance_hidden');

        displayInput.addEventListener('keyup', function(e) {
            // Hilangkan semua karakter selain angka
            let rawValue = this.value.replace(/[^,\d]/g, '').toString();
            
            // Format tampilannya pakai fungsi formatRupiah
            this.value = formatRupiah(rawValue);
            
            // Simpan angka aslinya (tanpa titik) ke input tersembunyi
            // Inilah yang akan dikirim ke database
            hiddenInput.value = rawValue ? rawValue : 0;
        });

        // Fungsi format titik ribuan
        function formatRupiah(angka) {
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            return split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        }
    });
</script>
@endsection