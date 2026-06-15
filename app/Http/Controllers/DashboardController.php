<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Transaction;
use App\Models\Account;
use App\Models\Budget;
use Carbon\Carbon;

class DashboardController extends Controller
{
public function index(Request $request)
{
    $user = auth()->user();
    
    // 1. Ambil filter bulan/tahun dari URL. Kalau tidak ada, pakai bulan/tahun ini
    $currentMonth = (int) $request->input('month', now()->month);
    $currentYear  = (int) $request->input('year', now()->year);

    // 2. Query SEMUA transaksi khusus periode yang difilter (untuk ringkasan & chart)
    $monthlyTransactions = Transaction::with('category')
        ->where('user_id', $user->id)
        ->whereMonth('date', $currentMonth)
        ->whereYear('date', $currentYear)
        ->get();

    // 3. List 5 Transaksi Terakhir (Hanya dari bulan yang dipilih)
    $transactions = Transaction::with(['category', 'account'])
        ->where('user_id', $user->id)
        ->whereMonth('date', $currentMonth)
        ->whereYear('date', $currentYear)
        ->latest('date')
        ->take(5)
        ->get();

    // 4. Hitungan Ringkasan
    $totalIncome = $monthlyTransactions->where('category.type', 'income')->sum('amount');
    $totalExpense = $monthlyTransactions->where('category.type', 'expense')->sum('amount');
    $totalBalance = $totalIncome - $totalExpense;

    // --- MENGHITUNG PERSENTASE NAIK/TURUN DARI BULAN LALU ---
    $prevDate = Carbon::create($currentYear, $currentMonth, 1)->subMonth();
    
    $prevTransactions = Transaction::where('user_id', $user->id)
        ->whereHas('category')
        ->whereMonth('date', $prevDate->month)
        ->whereYear('date', $prevDate->year)
        ->get();

    $prevIncome = $prevTransactions->where('category.type', 'income')->sum('amount');
    $prevExpense = $prevTransactions->where('category.type', 'expense')->sum('amount');

    // Rumus: ((Bulan Ini - Bulan Lalu) / Bulan Lalu) * 100
    $incomePercentage = $prevIncome > 0 ? (($totalIncome - $prevIncome) / $prevIncome) * 100 : ($totalIncome > 0 ? 100 : 0);
    $expensePercentage = $prevExpense > 0 ? (($totalExpense - $prevExpense) / $prevExpense) * 100 : ($totalExpense > 0 ? 100 : 0);
  

    // 5. DEFINISIKAN DATA CHART 
    $chartExpense = $monthlyTransactions
        ->where('category.type', 'expense')
        ->groupBy('category.name')
        ->map(fn ($items) => $items->sum('amount'));

    $chartIncome = $monthlyTransactions
        ->where('category.type', 'income')
        ->groupBy('category.name')
        ->map(fn ($items) => $items->sum('amount'));

    // 6. Hitung Saldo Tiap Rekening
    $accounts = Account::where('user_id', $user->id)
        ->withSum(['transactions as total_pemasukan' => function($q) {
            $q->whereHas('category', function($cat) { $cat->where('type', 'income'); });
        }], 'amount')
        ->withSum(['transactions as total_pengeluaran' => function($q) {
            $q->whereHas('category', function($cat) { $cat->where('type', 'expense'); });
        }], 'amount')
        ->get();

    foreach($accounts as $account) {
        $account->calculated_balance = ($account->balance ?? 0) + ($account->total_pemasukan ?? 0) - ($account->total_pengeluaran ?? 0);
    }

    // 7. Ambil Data Budget & Hitung Pemakaiannya
    $budgets = Budget::with('category')->where('user_id', $user->id)->get();
    foreach ($budgets as $budget) {
        $budget->terpakai_bulan_ini = $monthlyTransactions
            ->where('category_id', $budget->category_id)
            ->sum('amount');
    }

    // 8. Kirim SEMUA variabel ke View (Pastikan chartExpense & chartIncome ada di sini)
    return view('dashboard', compact(
        'transactions',
        'totalIncome',
        'totalExpense',
        'totalBalance',
        'chartExpense',
        'chartIncome',
        'accounts', 
        'budgets',
        'currentMonth',
        'currentYear',
        'incomePercentage',  
        'expensePercentage'
    ));
}
   public function cetakPDF(Request $request)
{
    $currentMonth = (int) $request->input('month', now()->month);
    $currentYear  = (int) $request->input('year', now()->year);

    $transactions = Transaction::with(['category', 'account'])
        ->where('user_id', auth()->id())
        ->whereMonth('date', $currentMonth)
        ->whereYear('date', $currentYear)
        ->orderBy('date', 'desc')
        ->get();
    
    $pdf = Pdf::loadView('reports.pdf_view', compact('transactions', 'currentMonth', 'currentYear'));
    return $pdf->download("Laporan-Keuangan-".now()->format('M-Y').".pdf");
}
}