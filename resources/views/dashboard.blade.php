@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8  bg-gray-50/50 min-h-screen">
   
    {{-- Header Section --}}
    <div class="mb-4 flex flex-col md:flex-row items-start justify-between "> 
        <div class="mb-4">
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Financial Overview</h1>
            <p class="text-gray-500 mt-1">Pantau arus kas dan kesehatan finansial Anda.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('transactions.export-pdf', ['month' => $currentMonth, 'year' => $currentYear]) }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg transition-all shadow-sm">
                PDF Laporan
            </a>
            <a href="{{ route('transactions.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition-all shadow-sm">
                Manage Data
            </a>
        </div>
    </div>

{{-- ================= FILTER BULAN & TAHUN ================= --}}
    <div class="mb-8 bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-gray-900">Ringkasan Keuangan</h2>
            <p class="text-sm font-medium text-blue-600 mt-1">
                Periode: {{ \Carbon\Carbon::create()->month($currentMonth)->translatedFormat('F') }} {{ $currentYear }}
            </p>
        </div>
        
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap sm:flex-nowrap gap-2 w-full sm:w-auto">
            {{-- Dropdown Bulan --}}
            <select name="month" class="flex-1 sm:w-auto rounded-xl border-gray-200 text-sm font-semibold focus:ring-blue-500 bg-gray-50 px-4 py-2.5">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $currentMonth == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                    </option>
                @endforeach
            </select>
            
            {{-- Dropdown Tahun --}}
            <select name="year" class="flex-1 sm:w-auto rounded-xl border-gray-200 text-sm font-semibold focus:ring-blue-500 bg-gray-50 px-4 py-2.5">
                @for($y = now()->year; $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ $currentYear == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select>
            
            {{-- Tombol Tampilkan --}}
            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl transition-all shadow-md shadow-blue-200 flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                Filter
            </button>
        </form>
    </div>

   {{-- ================= SUMMARY CARDS ================= --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex items-center justify-between mb-3">
            <div class="p-2 bg-blue-50 rounded-lg group-hover:bg-blue-100 transition-colors">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path></svg>
            </div>
            <span class="text-xs font-bold px-2 py-1 rounded-md {{ $incomePercentage >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50' }}">
                {{ $incomePercentage >= 0 ? '+' : '' }}{{ number_format($incomePercentage, 1) }}%
            </span>
        </div>
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Income</p>
        <h2 class="text-xl font-bold mt-1 text-gray-900">
            Rp {{ number_format($totalIncome,0,',','.') }}
        </h2>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex items-center justify-between mb-3">
            <div class="p-2 bg-red-50 rounded-lg group-hover:bg-red-100 transition-colors">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path></svg>
            </div>
            <span class="text-xs font-bold px-2 py-1 rounded-md {{ $expensePercentage >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50' }}">
             {{ $expensePercentage >= 0 ? '+' : '' }}{{ number_format($expensePercentage, 1) }}%
        </span>
        </div>
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Expense</p>
        <h2 class="text-xl font-bold mt-1 text-gray-900">
            Rp {{ number_format($totalExpense,0,',','.') }}
        </h2>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow group">
        <div class="flex items-center justify-between mb-3 text-black/80">
            <div class="p-2 bg-black/10 rounded-lg">
                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
            </div>
        </div>
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Net Balance</p>
        <h2 class="text-xl font-bold mt-1 text-black">
            Rp {{ number_format($totalBalance,0,',','.') }}
        </h2>
    </div>
</div>

{{-- Container Utama --}}
<div class="w-full max-w-7xl mx-auto px-4 py-6">

    {{-- UBAH DI SINI: Gunakan md:grid-cols-2 agar lebih cepat menjadi 2 kolom --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        
        {{-- KIRI: Chart Arus Kas --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 w-full">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-800 text-lg">Arus Kas Bulanan</h3>
                <select class="text-sm border-gray-200 rounded-lg py-1 pl-3 pr-8">
                    <option>Bulan Ini</option>
                </select>
            </div>
            {{-- Menggunakan tinggi spesifik h-[300px] agar pas, tidak terlalu tinggi/pendek --}}
            <div class="relative h-[300px] w-full"> 
                <canvas id="incomeChart"></canvas>
            </div>
        </div>

        {{-- KANAN: Alokasi Pengeluaran --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 w-full">
            <h3 class="font-bold text-gray-800 mb-4 text-lg">Alokasi Pengeluaran</h3>
            <div class="relative h-[300px] w-full flex justify-center items-center">
                <canvas id="expenseChart"></canvas>
            </div>
        </div>

    </div>

</div>

{{-- Container Daftar Transaksi --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 flex flex-col w-full mt-6">
    
    {{-- Bagian Header --}}
    <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center">
        <h3 class="font-bold text-gray-800 text-lg">Riwayat Transaksi</h3>
        <span class="text-xs font-medium bg-gray-50 text-gray-500 py-1 px-3 rounded-full border border-gray-100">
            Terbaru
        </span>
    </div>
    
    {{-- Area List Transaksi (Bisa di-scroll) --}}
    <div class="p-4 overflow-y-auto max-h-[500px]">
        <div class="space-y-2"> {{-- Jarak antar item sedikit dirapatkan agar solid --}}
            @forelse($transactions->take(6) as $t)
                <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-xl transition-all duration-200 group">
                    
                    <div class="flex items-center gap-4">
                        {{-- Ikon Dinamis: Merah untuk Pengeluaran, Hijau untuk Pemasukan --}}
                        @if($t->category->type == 'expense')
                            <div class="w-10 h-10 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0 group-hover:bg-red-100 transition-colors">
                                {{-- Ikon panah ke bawah (Keluar) --}}
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                            </div>
                        @else
                            <div class="w-10 h-10 rounded-full bg-emerald-50 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-100 transition-colors">
                                {{-- Ikon panah ke atas (Masuk) --}}
                                <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            </div>
                        @endif
                        
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $t->category->name }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($t->date)->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>
                    
                    {{-- Nominal Dinamis dengan tanda + atau - --}}
                    <div class="text-right">
                        <p class="text-sm font-bold {{ $t->category->type == 'expense' ? 'text-red-500' : 'text-emerald-600' }}">
                            {{ $t->category->type == 'expense' ? '-' : '+' }} Rp{{ number_format($t->amount, 0, ',', '.') }}
                        </p>
                    </div>
                    
                </div>
            @empty
                {{-- Tampilan Kosong (Empty State) yang lebih elegan --}}
                <div class="text-center py-10">
                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <p class="text-gray-500 text-sm font-medium">Belum ada transaksi</p>
                    <p class="text-gray-400 text-xs mt-1">Transaksi Anda akan muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Bagian Footer / Tombol --}}
    <div class="p-4 border-t border-gray-100">
        <a href="#" class="block w-full text-center py-2.5 text-sm font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-xl transition-colors">
            Lihat Semua Riwayat
        </a>
    </div>
    
</div>

   {{-- ================= ACCOUNTS & BUDGETS SECTION ================= --}}
<div class="space-y-10 mb-10 w-full max-w-7xl mx-auto px-4 py-6">
    
    {{-- ================= SECTION REKENING ================= --}}
    <div>
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-xl font-bold text-gray-800">Sisa Saldo Dompet</h3>
            <a href="#" class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition">Kelola Rekening &rarr;</a>
        </div>
        
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            @forelse($accounts as $account)
                <div class="relative overflow-hidden p-6 bg-gradient-to-br from-white to-blue-50/30 border border-blue-100 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
                    
                    {{-- Dekorasi Latar (Aksen Biru Samarsamar) --}}
                    <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-100 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-4">
                            {{-- Ikon Dompet --}}
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            </div>
                            <p class="text-sm font-bold text-gray-600 uppercase tracking-wider">{{ $account->name }}</p>
                        </div>
                        
                        {{-- Nominal Saldo --}}
                        <h4 class="text-2xl font-black text-gray-900 tracking-tight">
                           Rp {{ number_format(max(0, $account->balance), 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-3 text-center py-10 bg-white rounded-2xl border border-dashed border-gray-300">
                    <p class="text-gray-500 text-sm">Belum ada data rekening yang terdaftar.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ================= SECTION BUDGET ================= --}}
    <div>
        <div class="flex items-center justify-between mb-5">
        <h3 class="text-xl font-bold text-gray-800">Status Anggaran <span class="text-gray-400 text-sm font-medium ml-2">Bulan Ini</span></h3>
        <a href="{{ route('budgets.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition">Kelola Anggaran &rarr;</a>
    </div>
        
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            @forelse($budgets as $budget)
                @php
                    $terpakai = $budget->terpakai_bulan_ini ?? 0;
                    $batas = $budget->limit_amount;
                    $persen = $batas > 0 ? ($terpakai / $batas) * 100 : 0;
                    $isOver = $terpakai > $batas;
                    $persenBar = $persen > 100 ? 100 : $persen;
                    
                    // Menentukan warna progress bar berdasarkan persentase
                    $barColor = '#10b981'; // Default Hijau
                    if ($isOver) {
                        $barColor = '#ef4444'; // Merah (Overbudget)
                    } elseif ($persen >= 80) {
                        $barColor = '#f59e0b'; // Kuning/Warning (Sudah mepet)
                    } elseif ($persen >= 50) {
                        $barColor = '#3b82f6'; // Biru (Pertengahan)
                    }
                @endphp

                <div class="p-6 bg-white rounded-2xl shadow-sm border {{ $isOver ? 'border-red-200 bg-red-50/10' : 'border-gray-100' }} hover:shadow-md transition-shadow">
                    
                    {{-- Header Kategori & Badge --}}
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center {{ $isOver ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                            </div>
                            <h4 class="text-base font-bold text-gray-800">{{ $budget->category->name }}</h4>
                        </div>
                        
                        @if($isOver)
                            <span class="px-2.5 py-1 bg-red-100 text-red-700 text-[10px] font-extrabold tracking-wider rounded-md animate-pulse">OVERBUDGET</span>
                        @else
                            <span class="text-xs font-semibold text-gray-400">{{ number_format($persen, 1) }}% Terpakai</span>
                        @endif
                    </div>
                    
                    {{-- Detail Angka --}}
                    <div class="flex justify-between items-end mb-2">
                        <div>
                            <p class="text-xs font-medium text-gray-500 mb-0.5">Telah Terpakai</p>
                            <p class="text-sm font-bold {{ $isOver ? 'text-red-600' : 'text-gray-800' }}">Rp {{ number_format($terpakai, 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-medium text-gray-500 mb-0.5">Batas Anggaran</p>
                            <p class="text-sm font-bold text-gray-800">Rp {{ number_format($batas, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    
                    {{-- Progress Bar Dinamis --}}
                    <div class="w-full bg-gray-100 rounded-full h-2.5 mt-1 overflow-hidden">
                        <div class="h-2.5 rounded-full transition-all duration-500"
                            style="width: {{ $persenBar }}%; background-color: {{ $barColor }};">
                        </div>
                    </div>
                    
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 text-center py-10 bg-white rounded-2xl border border-dashed border-gray-300">
                    <p class="text-gray-500 text-sm">Belum ada data anggaran yang di-set bulan ini.</p>
                </div>
            @endforelse
        </div>
    </div>
    
</div>


</div> <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Pastikan variabel chart dikirim dari controller
    const chartIncomeKeys = @json($chartIncome->keys() ?? []);
    const chartIncomeValues = @json($chartIncome->values() ?? []);
    const chartExpenseKeys = @json($chartExpense->keys() ?? []);
    const chartExpenseValues = @json($chartExpense->values() ?? []);

    const ctxIncome = document.getElementById('incomeChart').getContext('2d');
    const gradient = ctxIncome.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, '#3B82F6');
    gradient.addColorStop(1, '#DBEAFE');

    new Chart(ctxIncome, {
        type: 'bar',
        data: {
            labels: chartIncomeKeys,
            datasets: [{
                label: 'Income',
                data: chartIncomeValues,
                backgroundColor: gradient,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false }, border: { display: false } },
                x: { grid: { display: false }, border: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('expenseChart'), {
        type: 'doughnut',
        data: {
            labels: chartExpenseKeys,
            datasets: [{
                data: chartExpenseValues,
                backgroundColor: ['#6366f1', '#f43f5e', '#f59e0b', '#10b981', '#8b5cf6', '#ec4899'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } }
            }
        }
    });
});
</script>
@endsection
