@extends('layouts.app')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-8">

    {{-- Notifikasi --}}
    @if(session('warning'))
        <div class="mb-6 p-4 border-l-4 border-red-500 bg-red-50 rounded-r-xl shadow-sm flex items-start gap-3 animate-pulse">
            <svg class="w-6 h-6 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h3 class="text-sm font-bold text-red-800">Peringatan Anggaran!</h3>
                <p class="text-sm text-red-700 mt-1">{{ session('warning') }}</p>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl shadow-sm font-medium border border-emerald-200 flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Header & Action --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Transaksi</h1>
            <p class="text-gray-500 text-sm mt-1">Catat dan pantau seluruh arus kas Anda.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('transactions.export-pdf', ['month' => $currentMonth, 'year' => $currentYear, 'type' => $typeFilter, 'account_id' => $accountFilter]) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl transition shadow-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            Cetak Laporan PDF
            </a>
        </div>
    </div>

    {{-- ================= FORM TAMBAH TRANSAKSI ================= --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="p-6 sm:p-8">
            <h2 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Catat Transaksi Cepat
            </h2>

            <form method="POST" action="{{ route('transactions.store') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-5">
                @csrf
                {{-- Jenis --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Jenis</label>
                    <select name="type" id="type" class="w-full rounded-xl border-gray-200 focus:ring-blue-500 focus:border-blue-500 shadow-sm transition bg-gray-50 px-4 py-2.5 text-sm font-semibold">
                        <option value="expense" selected>Pengeluaran (-)</option>
                        <option value="income">Pemasukan (+)</option>
                    </select>
                </div>

                {{-- Nominal --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Nominal (Rp)</label>
                    <input type="text" id="amount_display" required autocomplete="off" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:ring-blue-500 focus:border-blue-500 shadow-sm text-sm font-bold" placeholder="50.000">
                    <input type="hidden" name="amount" id="amount">
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Kategori</label>
                    <select name="category_id" id="category_select" required class="w-full rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm px-4 py-2.5 text-sm"></select>
                </div>

                {{-- Dompet --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Dompet</label>
                    
                    @if($accounts->isEmpty())
                        {{-- Kalau belum punya dompet, tampilkan tombol ini --}}
                        <a href="{{ route('accounts.index') }}" class="flex items-center justify-center w-full rounded-xl bg-orange-100 text-orange-700 border border-orange-200 hover:bg-orange-200 shadow-sm px-4 py-2.5 text-sm font-bold transition-all">
                            ⚠️ Buat Dompet Dulu!
                        </a>
                    @else
                        {{-- Kalau sudah punya dompet, tampilkan dropdown seperti biasa --}}
                        <select name="account_id" required class="w-full rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm px-4 py-2.5 text-sm">
                            <option value="" disabled selected>Pilih Dompet</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>

                {{-- Tanggal & Submit (Digabung biar hemat ruang) --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider block">Tanggal</label>
                    <div class="flex gap-2">
                        <input type="date" name="date" required value="{{ date('Y-m-d') }}" class="w-full rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm px-3 py-2.5 text-sm">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-xl shadow-md transition-all active:scale-95 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

   {{-- FILTER TRANSAKSI MEMANJANG (HORIZONTAL) --}}
<div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-8">
    <div>
        <h2 class="text-lg font-bold text-gray-900">Riwayat Transaksi</h2>
        <p class="text-xs text-gray-500 font-medium">Periode: {{ \Carbon\Carbon::create()->month($currentMonth)->translatedFormat('F') }} {{ $currentYear }}</p>
    </div>

    <form method="GET" action="{{ route('transactions.index') }}" class="flex flex-wrap gap-2 w-full lg:w-auto">
        {{-- Pilih Bulan --}}
        <select name="month" class="rounded-xl border-gray-200 text-sm font-bold focus:ring-blue-500 bg-gray-50 py-2">
            @foreach(range(1, 12) as $m)
                <option value="{{ $m }}" {{ $currentMonth == $m ? 'selected' : '' }}>
                    {{ substr(\Carbon\Carbon::create()->month($m)->translatedFormat('F'), 0, 3) }}
                </option>
            @endforeach
        </select>

        {{-- Pilih Tahun --}}
        <select name="year" class="rounded-xl border-gray-200 text-sm font-bold focus:ring-blue-500 bg-gray-50 py-2">
            @for($y = now()->year; $y >= 2022; $y--)
                <option value="{{ $y }}" {{ $currentYear == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>

        {{-- Pilih Jenis --}}
        <select name="type" class="rounded-xl border-gray-200 text-sm font-bold focus:ring-blue-500 bg-gray-50 py-2">
            <option value="">Semua Jenis</option>
            <option value="income" {{ $typeFilter == 'income' ? 'selected' : '' }}>Pemasukan</option>
            <option value="expense" {{ $typeFilter == 'expense' ? 'selected' : '' }}>Pengeluaran</option>
        </select>

        {{-- Pilih Dompet --}}
        <select name="account_id" class="rounded-xl border-gray-200 text-sm font-bold focus:ring-blue-500 bg-gray-50 py-2">
            <option value="">Semua Dompet</option>
            @foreach($accounts as $acc)
                <option value="{{ $acc->id }}" {{ $accountFilter == $acc->id ? 'selected' : '' }}>{{ $acc->name }}</option>
            @endforeach
        </select>

        <button type="submit" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-xl transition shadow-sm">
            Filter
        </button>

        {{-- Tombol Reset (Opsional) --}}
        <a href="{{ route('transactions.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-500 rounded-xl transition flex items-center shadow-sm" title="Reset Filter">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
        </a>
    </form>
</div>

    {{-- ================= LIST TRANSAKSI (Dengan Tombol Aksi) ================= --}}
    <div class="space-y-6">
        {{-- TABLE (Desktop) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hidden md:block">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 font-bold uppercase tracking-widest text-[10px]">
                    <tr>
                        <th class="p-4 text-left">Tanggal</th>
                        <th class="p-4 text-center">Jenis</th>
                        <th class="p-4 text-left">Kategori & Akun</th>
                        <th class="p-4 text-right">Nominal</th>
                        <th class="p-4 text-center">Aksi</th> {{-- Kolom Aksi --}}
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transactions as $t)
                    <tr class="hover:bg-gray-50 transition group">
                        <td class="p-4 text-gray-600 font-medium whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($t->date)->translatedFormat('d F Y') }}
                        </td>
                        <td class="p-4 text-center">
                            <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase {{ $t->category->type == 'income' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $t->category->type == 'income' ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="font-bold text-gray-800">{{ $t->category->name }}</div>
                            <div class="text-xs text-gray-400 font-medium">{{ $t->account->name }}</div>
                        </td>
                        <td class="p-4 text-right font-black text-base {{ $t->category->type == 'income' ? 'text-emerald-600' : 'text-gray-900' }}">
                            {{ $t->category->type == 'income' ? '+' : '-' }} Rp{{ number_format($t->amount,0,',','.') }}
                        </td>
                        <td class="p-4 text-center">
                            <div class="flex justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('transactions.edit', $t->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </a>
                                {{-- Tombol Hapus --}}
                                <form action="{{ route('transactions.destroy', $t->id) }}" method="POST" class="form-delete-transaction inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-500 hover:text-white hover:bg-red-600 rounded-lg transition-all shadow-sm" title="Hapus Transaksi">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-10 text-center text-gray-400 font-medium">Belum ada data transaksi yang sesuai filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- CARDS (Mobile View) --}}
        <div class="md:hidden space-y-3">
            @forelse($transactions as $t)
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 relative">
                <div class="flex justify-between items-center mb-3">
                    <div class="flex gap-3 items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg {{ $t->category->type == 'income' ? 'bg-emerald-100 text-emerald-600' : 'bg-red-100 text-red-600' }}">
                            {!! $t->category->type == 'income' ? '&darr;' : '&uarr;' !!}
                        </div>
                        <div>
                            <p class="font-bold text-gray-800 text-sm">{{ $t->category->name }}</p>
                            <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($t->date)->translatedFormat('d M Y') }} • {{ $t->account->name }}</p>
                        </div>
                    </div>
                    <div class="text-right font-bold text-sm {{ $t->category->type == 'income' ? 'text-emerald-600' : 'text-gray-900' }}">
                        {{ $t->category->type == 'income' ? '+' : '-' }}<br>Rp{{ number_format($t->amount,0,',','.') }}
                    </div>
                </div>
                {{-- Aksi Mobile --}}
                <div class="flex gap-2 border-t border-gray-50 pt-3 mt-1">
                    <a href="{{ route('transactions.edit', $t->id) }}" class="flex-1 text-center text-xs font-bold text-blue-600 bg-blue-50 py-2 rounded-lg">Edit</a>
                    <form action="{{ route('transactions.destroy', $t->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Hapus transaksi ini?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full text-center text-xs font-bold text-red-600 bg-red-50 py-2 rounded-lg">Hapus</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white p-8 rounded-xl text-center text-gray-400 shadow-sm border border-gray-100">
                Belum ada data transaksi.
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Modal Kategori Baru & Script (Tetap Sama Seperti Sebelumnya) --}}
<div id="categoryModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden items-center justify-center z-[100] p-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white p-6 rounded-2xl shadow-2xl w-full max-w-sm">
        <h3 class="text-lg font-bold mb-4 text-gray-800 border-b pb-2">Buat Kategori Baru</h3>
        <div class="space-y-4">
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Nama Kategori</label>
                <input type="text" id="new_category_name" class="w-full mt-1 px-4 py-2 rounded-xl border border-gray-300 focus:ring-blue-500" placeholder="Misal: Uang Jajan">
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Tipe</label>
                <input type="text" id="new_category_type_display" readonly class="w-full mt-1 px-4 py-2 rounded-xl border-gray-200 bg-gray-100 text-gray-600 font-semibold cursor-not-allowed">
                <input type="hidden" id="new_category_type">
            </div>
        </div>
        <div class="flex justify-end mt-6 gap-3">
            <button type="button" id="closeModal" class="px-5 py-2 text-sm text-gray-500 font-bold hover:bg-gray-100 rounded-lg">Batal</button>
            <button type="button" id="saveCategory" class="px-5 py-2 text-sm bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow-md">Simpan</button>
        </div>
    </div>
</div>

<script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    
    // ==========================================
    // 1. SCRIPT FORMAT RUPIAH OTOMATIS
    // ==========================================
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

    // ==========================================
    // 2. SCRIPT KATEGORI MODAL AJAX
    // ==========================================
    let incomeCategories = @json($incomeCategories ?? []);
    let expenseCategories = @json($expenseCategories ?? []);

    const typeSelect = document.getElementById('type');
    const categorySelect = document.getElementById('category_select');
    const categoryModal = document.getElementById('categoryModal');
    
    function loadCategories(selectedId = null) {
        if (!categorySelect) return;
        categorySelect.innerHTML = '<option value="" disabled selected>-- Pilih Kategori --</option>';
        const data = typeSelect.value === 'income' ? incomeCategories : expenseCategories;
        
        data.forEach(cat => {
            const opt = document.createElement('option');
            opt.value = cat.id; 
            opt.text = cat.name;
            if(selectedId && cat.id == selectedId) opt.selected = true;
            categorySelect.appendChild(opt);
        });

        const optNew = document.createElement('option');
        optNew.value = "NEW_CATEGORY";
        optNew.text = "✨ + Buat Kategori Baru...";
        optNew.className = "font-bold text-blue-600 bg-blue-50";
        categorySelect.appendChild(optNew);
    }

    if (typeSelect && categorySelect) {
        typeSelect.addEventListener('change', () => loadCategories());

        categorySelect.addEventListener('change', function() {
            if (this.value === 'NEW_CATEGORY') {
                const typeValue = typeSelect.value;
                document.getElementById('new_category_type').value = typeValue;
                document.getElementById('new_category_type_display').value = typeValue === 'income' ? 'Pemasukan (+)' : 'Pengeluaran (-)';
                
                categoryModal.classList.remove('hidden');
                categoryModal.classList.add('flex');
                this.value = ''; 
            }
        });

        loadCategories();
    }

    if (document.getElementById('closeModal')) {
        document.getElementById('closeModal').addEventListener('click', () => {
            categoryModal.classList.add('hidden');
            categoryModal.classList.remove('flex');
        });
    }

    if (document.getElementById('saveCategory')) {
        document.getElementById('saveCategory').addEventListener('click', async function() {
            const nameInput = document.getElementById('new_category_name');
            const typeInput = document.getElementById('new_category_type');
            
            if (!nameInput.value.trim()) return alert('Nama kategori tidak boleh kosong!');

            this.disabled = true;
            this.innerHTML = "Menyimpan...";

            try {
                const response = await fetch("{{ route('categories.ajax.store') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                    body: JSON.stringify({ name: nameInput.value, type: typeInput.value })
                });
                const data = await response.json();
                
                if (response.ok) {
                    if (typeInput.value === 'income') incomeCategories.push(data);
                    else expenseCategories.push(data);
                    
                    loadCategories(data.id);
                    categoryModal.classList.add('hidden');
                    categoryModal.classList.remove('flex');
                    nameInput.value = '';
                } else alert('Gagal: ' + (data.message || 'Error'));
            } catch(error) {
                alert('Terjadi kesalahan.');
            } finally {
                this.disabled = false;
                this.innerHTML = "Simpan";
            }
        });
    }

    // ==========================================
    // 3. SCRIPT SWEETALERT HAPUS TRANSAKSI
    // ==========================================
    const deleteForms = document.querySelectorAll('.form-delete-transaction');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault(); 
            Swal.fire({
                title: 'Hapus Transaksi?',
                text: "Data ini akan dihapus permanen dan saldo dompet akan disesuaikan kembali.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444', 
                cancelButtonColor: '#94a3b8',  
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); 
                }
            });
        });
    });

    // ==========================================
    // 4. SCRIPT NOTIFIKASI ERROR (SATPAM SALDO)
    // ==========================================
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            html: '{!! session('error') !!}' 
        });
    @endif

});
</script>
@endsection
