@extends('layouts.app')

@section('content')
<div class="w-full max-w-3xl mx-auto px-4 sm:px-6 py-10">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Catat Transaksi Baru</h1>
            <p class="text-sm text-gray-500 mt-1">Masukkan detail pengeluaran atau pemasukan secara lengkap.</p>
        </div>
        <a href="{{ route('transactions.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-800 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
        <form action="{{ route('transactions.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Nominal --}}
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Nominal (Rp)</label>
                    <input type="text" id="amount_display" required placeholder="Contoh: 50.000" class="w-full rounded-xl border-gray-200 focus:ring-blue-500 px-4 py-3 font-bold">
                    <input type="hidden" name="amount" id="amount">
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Kategori</label>
                    <select name="category_id" id="category_id" required class="w-full rounded-xl border-gray-200 focus:ring-blue-500 px-4 py-3">
                        <option value="" disabled selected>-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Deskripsi / Catatan (Opsional)</label>
                <textarea name="description" rows="3" placeholder="Beli makan siang..." class="w-full rounded-xl border-gray-200 focus:ring-blue-500 px-4 py-3"></textarea>
            </div>

            <div class="flex gap-3 pt-6 mt-2 border-t border-gray-50">
                <a href="{{ route('transactions.index') }}" class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-bold text-center hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold hover:bg-blue-700 shadow-md transition">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const amountDisplay = document.getElementById('amount_display');
    const amountInput = document.getElementById('amount');

    amountDisplay.addEventListener('keyup', function(e) {
        let value = this.value.replace(/[^,\d]/g, '').toString();
        let split = value.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if(ribuan){
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        this.value = rupiah;
        amountInput.value = value.replace(/\./g, ''); 
    });
});
</script>
@endsection