@extends('layouts.app')

@section('content')
<div class="w-full max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Limit Anggaran</h1>
            <p class="text-sm text-gray-500 mt-1">Sesuaikan batas pengeluaran untuk kategori ini.</p>
        </div>
        <a href="{{ route('budgets.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-xl font-medium text-sm transition shadow-sm">
            Kembali
        </a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100">
        <form action="{{ route('budgets.update', $budget->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Nama Kategori (Read-Only) --}}
            <div>
                <label class="text-sm font-semibold text-gray-700 block mb-1.5">Kategori Pengeluaran</label>
                <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-gray-500 font-bold flex items-center gap-2 cursor-not-allowed">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    {{ $budget->category->name }}
                </div>
                <p class="text-xs text-gray-400 mt-2">Kategori tidak dapat diubah. Jika ingin mengganti kategori, hapus anggaran ini dan buat baru.</p>
            </div>

            {{-- Input Limit Baru (Dengan Format Rupiah) --}}
            <div>
                <label class="text-sm font-semibold text-gray-700 block mb-1.5">Nominal Limit Baru</label>
                <div class="relative">
                    {{-- Teks Rp Permanen di Kiri --}}
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        
                    </div>
                    
                    {{-- Input Teks yang dilihat User (Diformat pakai JS) --}}
                    <input type="text" 
                           id="rupiah_input"
                           value="{{ number_format(old('limit_amount', $budget->limit_amount), 0, ',', '.') }}" 
                           class="w-full pl-12 rounded-xl border-gray-200 focus:ring-blue-500 focus:border-blue-500 shadow-sm text-lg font-bold text-gray-900 py-3" 
                           placeholder="500.000"
                           required>
                           
                    {{-- Input Hidden yang dikirim ke Database (Angka Murni) --}}
                    <input type="hidden" name="limit_amount" id="limit_amount_hidden" value="{{ old('limit_amount', $budget->limit_amount) }}">
                </div>
                @error('limit_amount') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-6 border-t border-gray-50 flex justify-end gap-3">
                <a href="{{ route('budgets.index') }}" class="px-6 py-3 text-gray-600 bg-gray-100 hover:bg-gray-200 font-bold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition shadow-sm flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- SCRIPT FORMAT RUPIAH --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rupiahInput = document.getElementById('rupiah_input');
        const hiddenInput = document.getElementById('limit_amount_hidden');

        rupiahInput.addEventListener('input', function(e) {
            // Bersihkan huruf/simbol, sisakan angka murni
            let angkaMurni = this.value.replace(/[^0-9]/g, '');
            
            // Simpan angka murni ke input hidden buat dikirim ke backend
            hiddenInput.value = angkaMurni;

            // Format angka murni jadi ada titik-titiknya buat ditampilin
            if (angkaMurni) {
                this.value = formatRupiah(angkaMurni);
            } else {
                this.value = '';
            }
        });

        function formatRupiah(angka) {
            let number_string = angka.toString(),
                sisa    = number_string.length % 3,
                rupiah  = number_string.substr(0, sisa),
                ribuan  = number_string.substr(sisa).match(/\d{3}/g);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }
            return rupiah;
        }
    });
</script>
@endsection