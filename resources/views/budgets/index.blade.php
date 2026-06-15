@extends('layouts.app')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Anggaran</h1>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-8 flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- ================= KIRI: FORM TAMBAH BUDGET ================= --}}
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 lg:sticky lg:top-24 z-10 relative">
            <h2 class="text-lg font-bold mb-5 text-gray-800">Set Anggaran Baru</h2>
            <form method="POST" action="{{ route('budgets.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="text-sm font-semibold text-gray-700 block mb-1.5">Kategori Pengeluaran</label>
                    <select id="category_select" name="category_id" class="w-full rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                        <option value="NEW_CATEGORY" class="font-bold text-blue-600 bg-blue-50">✨ + Tambah Kategori Baru</option>
                    </select>
                </div>
                {{-- Input Nominal --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5 block">Batas Anggaran (Rp)</label>
                    
                    {{-- Ini yang dilihat user (bisa ngetik titik otomatis) --}}
                    <input type="text" id="budget_display" required autocomplete="off" class="w-full px-4 py-2.5 rounded-xl border-gray-200 focus:ring-blue-500 shadow-sm text-sm font-bold" placeholder="Contoh: 1.000.000">
                    
                    {{-- Ini yang dikirim ke database (angka bersih tanpa titik) --}}
                    <input type="hidden" name="limit_amount" id="budget_real"> 
                </div>
                <div class="pt-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl transition shadow-sm">
                        Simpan Anggaran
                    </button>
                </div>
            </form>
        </div>

        {{-- ================= KANAN: DAFTAR BUDGET & FILTER ================= --}}
        <div class="lg:col-span-8 space-y-6">
            
            {{-- FILTER BULAN & TAHUN --}}
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Riwayat Anggaran</h2>
                    <p class="text-sm text-gray-500">Periode: {{ \Carbon\Carbon::create()->month($currentMonth)->translatedFormat('F') }} {{ $currentYear }}</p>
                </div>
                <form method="GET" action="{{ route('budgets.index') }}" class="flex gap-2 w-full sm:w-auto">
                    <select name="month" class="rounded-xl border-gray-200 text-sm font-semibold focus:ring-blue-500 bg-gray-50 py-2">
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ $currentMonth == $m ? 'selected' : '' }}>
                                {{ substr(\Carbon\Carbon::create()->month($m)->translatedFormat('F'), 0, 3) }}
                            </option>
                        @endforeach
                    </select>
                    <select name="year" class="rounded-xl border-gray-200 text-sm font-semibold focus:ring-blue-500 bg-gray-50 py-2">
                        @for($y = now()->year; $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ $currentYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-bold rounded-xl transition">
                        Filter
                    </button>
                </form>
            </div>

            {{-- DAFTAR ANGGARAN --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="space-y-6">
                    @forelse ($budgets as $budget)
                        @php
                        $terpakai = $budget->terpakai_bulan_ini ?? 0;
                        $batas = $budget->limit_amount;
                        $persen = $batas > 0 ? ($terpakai / $batas) * 100 : 0;
                        $isOver = $terpakai > $batas;
                        $lebarBar = round($persen > 100 ? 100 : $persen);
                        @endphp

                    <div class="block p-4 rounded-xl border relative z-0 {{ $isOver ? 'border-red-200 bg-red-50/50' : 'border-gray-100 bg-gray-50/50' }} hover:shadow-md transition">
                        
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center flex-wrap gap-2">
                                <span class="text-base font-bold text-gray-900">{{ $budget->category->name }}</span>
                                @if($isOver)
                                    <span class="text-[10px] font-bold text-white bg-red-500 px-2 py-0.5 rounded-md animate-pulse">OVER LIMIT</span>
                                @endif
                            </div>

                            {{-- TOMBOL EDIT & DELETE --}}
                            <div class="flex items-center gap-1">
                                {{-- Tombol Edit --}}
                                <a href="{{ route('budgets.edit', $budget->id) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Limit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                
                                {{-- Tombol Delete --}}
                                <form action="{{ route('budgets.destroy', $budget->id) }}" method="POST" class="form-delete" data-confirm="Anggaran ini akan dihapus. Riwayat transaksi Anda akan tetap aman.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Anggaran">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                            </div>
                        </div>

                        {{-- Angka Limit --}}
                        <div class="text-right mb-2">
                            <span class="text-sm font-bold {{ $isOver ? 'text-red-600' : 'text-gray-800' }}">Rp {{ number_format($terpakai, 0, ',', '.') }}</span>
                            <span class="text-xs text-gray-500 font-medium hidden sm:inline"> / Rp {{ number_format($batas, 0, ',', '.') }}</span>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                            <div class="h-2.5 rounded-full transition-all duration-700 progress-bar" 
                                data-width="{{ $lebarBar }}%"
                                style="width: 0%; background-color: {{ $isOver ? '#ef4444' : '#3b82f6' }};">
                            </div>
                        </div>
                        
                        <div class="flex justify-between mt-2">
                            <span class="text-[10px] text-gray-500 uppercase font-bold">Pemakaian: {{ $lebarBar }}%</span>
                            <span class="text-[10px] font-bold {{ $isOver ? 'text-red-500' : 'text-emerald-500' }}">
                                @if(!$isOver)
                                    Sisa: Rp {{ number_format($batas - $terpakai, 0, ',', '.') }}
                                @else
                                    Minus: Rp {{ number_format($terpakai - $batas, 0, ',', '.') }}
                                @endif
                            </span>
                        </div>
                    </div>
                    @empty
                        <div class="py-12 flex flex-col items-center justify-center text-gray-400 border-2 border-dashed border-gray-100 rounded-xl">
                            <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="font-medium text-sm">Belum ada anggaran yang diatur.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH KATEGORI KHUSUS PENGELUARAN --}}
<div id="categoryModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden items-center justify-center z-[100] p-4 backdrop-blur-sm transition-opacity">
    <div class="bg-white p-6 rounded-2xl shadow-2xl w-full max-w-sm">
        <h3 class="text-lg font-bold mb-4 text-gray-800 border-b pb-2">Buat Kategori Pengeluaran</h3>
        <div class="space-y-4">
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Nama Kategori</label>
                <input type="text" id="new_category_name" class="w-full mt-1 px-4 py-2 rounded-xl border border-gray-300 focus:ring-blue-500" placeholder="Misal: Belanja Bulanan">
            </div>
            {{-- Karena ini halaman Budget, otomatis tipenya Expense (Pengeluaran) --}}
            <input type="hidden" id="new_category_type" value="expense">
        </div>
        <div class="flex justify-end mt-6 gap-3">
            <button type="button" id="closeModal" class="px-5 py-2 text-sm text-gray-500 font-bold hover:bg-gray-100 rounded-lg transition">Batal</button>
            <button type="button" id="saveCategory" class="px-5 py-2 text-sm bg-blue-600 text-white rounded-lg font-bold hover:bg-blue-700 shadow-md transition">Simpan</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // ==========================================
    // 1. ANIMASI PROGRESS BAR
    // ==========================================
    setTimeout(() => {
        const progressBars = document.querySelectorAll('.progress-bar');
        progressBars.forEach(bar => {
            bar.style.width = bar.getAttribute('data-width');
        });
    }, 100); 

    // ==========================================
    // 2. FORMAT RUPIAH OTOMATIS
    // ==========================================
    const budgetDisplay = document.getElementById('budget_display');
    const budgetReal = document.getElementById('budget_real');

    if (budgetDisplay) {
        budgetDisplay.addEventListener('keyup', function(e) {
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
            budgetReal.value = value.replace(/\./g, ''); 
        });
    }

    // ==========================================
    // 3. SCRIPT KATEGORI MODAL AJAX
    // ==========================================
    const categorySelect = document.getElementById('category_select');
    const categoryModal = document.getElementById('categoryModal');
    
    if (categorySelect && categoryModal) {
        // Tampilkan modal kalau pilih "Tambah Kategori"
        categorySelect.addEventListener('change', function() {
            if (this.value === 'NEW_CATEGORY') {
                categoryModal.classList.remove('hidden');
                categoryModal.classList.add('flex');
                this.value = ''; // Reset select
            }
        });

        // Tombol Tutup Modal
        document.getElementById('closeModal').addEventListener('click', () => {
            categoryModal.classList.add('hidden');
            categoryModal.classList.remove('flex');
        });

        // Tombol Simpan Kategori via AJAX
        document.getElementById('saveCategory').addEventListener('click', async function() {
            const nameInput = document.getElementById('new_category_name');
            const typeInput = document.getElementById('new_category_type');
            
            if (!nameInput.value.trim()) return alert('Nama kategori tidak boleh kosong!');

            this.disabled = true;
            this.innerHTML = "Menyimpan...";

            try {
                const response = await fetch("{{ route('categories.ajax.store') }}", {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                        'Accept': 'application/json' 
                    },
                    body: JSON.stringify({ name: nameInput.value, type: typeInput.value })
                });
                const data = await response.json();
                
                if (response.ok) {
                    // Buat elemen opsi baru
                    const opt = document.createElement('option');
                    opt.value = data.id; 
                    opt.text = data.name;
                    opt.selected = true; // Langsung dipilih
                    
                    // Sisipkan sebelum opsi "Tambah Kategori Baru"
                    categorySelect.insertBefore(opt, categorySelect.lastElementChild);
                    
                    // Tutup modal dan bersihkan form
                    categoryModal.classList.add('hidden');
                    categoryModal.classList.remove('flex');
                    nameInput.value = '';
                } else {
                    alert('Gagal: ' + (data.message || 'Error'));
                }
            } catch(error) {
                alert('Terjadi kesalahan koneksi.');
            } finally {
                this.disabled = false;
                this.innerHTML = "Simpan";
            }
        });
    }
});
</script>
@endsection