@extends('layouts.app')

@section('content')
<div class="w-full max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('transactions.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Edit Transaksi</h1>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-xl border border-red-200 font-medium">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100">
        <form method="POST" action="{{ route('transactions.update', $transaction->id) }}" class="space-y-5">
            @csrf
            @method('PUT')
            
            {{-- Jenis --}}
            <input type="hidden" name="type" value="{{ $transaction->category->type }}">
            <div class="p-3 bg-gray-50 rounded-xl border border-gray-200">
                <span class="text-xs font-bold text-gray-500 uppercase tracking-wider block mb-1">Jenis Transaksi (Tidak bisa diubah)</span>
                <span class="font-bold {{ $transaction->category->type == 'income' ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ $transaction->category->type == 'income' ? 'Pemasukan (+)' : 'Pengeluaran (-)' }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Nominal --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Nominal (Rp)</label>
                    <input type="text" id="amount_display" required autocomplete="off" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm text-sm font-bold" value="{{ number_format($transaction->amount, 0, ',', '.') }}">
                    <input type="hidden" name="amount" id="amount" value="{{ $transaction->amount }}">
                </div>

                {{-- Tanggal --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Tanggal</label>
                    <input type="date" name="date" required value="{{ \Carbon\Carbon::parse($transaction->date)->format('Y-m-d') }}" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                {{-- Kategori --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Kategori</label>
                    <select name="category_id" required class="w-full rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm px-4 py-2.5 text-sm">
                        @foreach($categories->where('type', $transaction->category->type) as $cat)
                            <option value="{{ $cat->id }}" {{ $transaction->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Dompet --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Dompet</label>
                    <select name="account_id" required class="w-full rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm px-4 py-2.5 text-sm">
                        @foreach($accounts as $acc)
                            <option value="{{ $acc->id }}" {{ $transaction->account_id == $acc->id ? 'selected' : '' }}>{{ $acc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Keterangan --}}
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Keterangan (Opsional)</label>
                <input type="text" name="description" value="{{ $transaction->description }}" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm text-sm" placeholder="Contoh: Beli makan siang">
            </div>

            <div class="pt-4 border-t mt-6 flex gap-3">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const amountDisplay = document.getElementById('amount_display');
    const amountInput = document.getElementById('amount');

    if (amountDisplay) {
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
    }
});
</script>
@endsection