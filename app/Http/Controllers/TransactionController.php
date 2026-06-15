<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Account; 
use App\Models\Budget;
use App\Notifications\BudgetNotification;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
  public function index(Request $request) 
    {
        $user = Auth::user();

        // 1. Ambil input filter, default ke bulan/tahun sekarang
        $currentMonth = (int) $request->input('month', now()->month);
        $currentYear  = (int) $request->input('year', now()->year);
        $typeFilter   = $request->input('type'); 
        $accountFilter = $request->input('account_id');

        // 2. Query Transaksi dengan Filter Periode
        $query = Transaction::with(['category', 'account'])
            ->where('user_id', $user->id)
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear);

        // Tambahan filter Jenis (Pemasukan/Pengeluaran)
        if ($typeFilter) {
            $query->whereHas('category', function($q) use ($typeFilter) {
                $q->where('type', $typeFilter);
            });
        }

        // Tambahan filter Dompet/Akun
        if ($accountFilter) {
            $query->where('account_id', $accountFilter);
        }

        $transactions = $query->latest('date')->get();
        
        // 3. AMBIL DATA UNTUK DROPDOWN (Ini yang tadi hilang!)
        $incomeCategories = Category::where('user_id', $user->id)
            ->where('type', 'income')
            ->get();

        $expenseCategories = Category::where('user_id', $user->id)
            ->where('type', 'expense')
            ->get();

        $accounts = $user->accounts;

        // 4. Kirim semua variabel ke View
        return view('transactions.index', compact(
            'transactions', 
            'incomeCategories', 
            'expenseCategories', 
            'accounts',
            'currentMonth', 
            'currentYear', 
            'typeFilter', 
            'accountFilter'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Input Dasar
        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'category_id' => 'required',
            'account_id' => 'required|exists:accounts,id',
            'date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        $categoryId = $request->category_id;

        // 2. LOGIKA: Kalau User Buat Kategori Baru
        if ($categoryId === 'new') {
            $request->validate([
                'new_category_name' => [
                    'required', 'string', 'max:255',
                    Rule::unique('categories', 'name')->where('user_id', $user->id)
                ]
            ]);
            
            $newCategory = Category::create([
                'name' => $request->new_category_name,
                'type' => $request->type, 
                'user_id' => $user->id, 
            ]);
            
            $categoryId = $newCategory->id; 
        }

        // ====================================================================
        // FITUR BARU: SATPAM PENJAGA SALDO (ANTI-MINUS)
        // ====================================================================
        if ($request->type === 'expense') {
            $account = Account::findOrFail($request->account_id);
            
            // Cukup panggil balance, karena Model Account sudah otomatis menghitungnya!
            $saldoSaatIni = $account->balance;

            // TOLAK JIKA UANGNYA KURANG!
            if ($request->amount > $saldoSaatIni) {
                return back()->with('error', 'Gagal: Saldo dompet "' . $account->name . '" tidak mencukupi! (Sisa saldo: Rp ' . number_format($saldoSaatIni, 0, ',', '.') . ')');
            }
        }
        // ====================================================================

        // 3. Simpan Transaksi ke Database
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'category_id' => $categoryId,
            'account_id' => $request->account_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
        ]);

        // 4. CEK BUDGET (Tetap dipertahankan)
        if ($request->type === 'expense') {
            $budget = Budget::where('user_id', $user->id)
                            ->where('category_id', $categoryId)
                            ->first();

            if ($budget) {
                $inputDate = Carbon::parse($request->date);
                
                $totalSpentThisMonth = Transaction::where('user_id', $user->id)
                                        ->where('category_id', $categoryId)
                                        ->whereMonth('date', $inputDate->month)
                                        ->whereYear('date', $inputDate->year)
                                        ->sum('amount');

                if ($totalSpentThisMonth > $budget->limit_amount) {
                    $pesanNotif = 'Pengeluaran di kategori "' . $budget->category->name . '" telah melebihi batas anggaran!';
                    $user->notify(new BudgetNotification($pesanNotif, 'danger'));
                    
                     if ($request->amount > $saldoSaatIni) {
                     return back()->with('error', 'Gagal: Saldo dompet ' . $account->name . ' tidak mencukupi! (Sisa saldo saat ini: Rp ' . number_format($saldoSaatIni, 0, ',', '.') . ')');
                    }
                }
            }
        }

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat!');
    }

    public function exportPdf(Request $request)
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);
        $type = $request->input('type'); // <-- Tambahan
        $accountId = $request->input('account_id'); // <-- Tambahan

        // Query transaksi dasar
        $query = Transaction::with(['category', 'account'])
            ->where('user_id', auth()->id())
            ->whereMonth('date', $month)
            ->whereYear('date', $year);

        // Filter Jenis (kalau dipilih)
        if ($type) {
            $query->whereHas('category', function($q) use ($type) {
                $q->where('type', $type);
            });
        }

        // Filter Dompet (kalau dipilih)
        if ($accountId) {
            $query->where('account_id', $accountId);
        }

        $transactions = $query->orderBy('date', 'desc')->get();

        $totalIncome = $transactions->where('category.type', 'income')->sum('amount');
        $totalExpense = $transactions->where('category.type', 'expense')->sum('amount');

        $pdf = Pdf::loadView('reports.monthly', compact('transactions', 'totalIncome', 'totalExpense'));
        
        $namaBulan = \Carbon\Carbon::create()->month($month)->translatedFormat('F');
        return $pdf->download("Laporan-$namaBulan-$year.pdf");
    }

    // FUNGSI UNTUK SIMPAN KATEGORI VIA AJAX (POP-UP)
    public function storeAjax(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense'
        ]);

        $category = Category::create([
            'name' => $request->name,
            'type' => $request->type,
            'user_id' => auth()->id(),
        ]);

        return response()->json($category);
    }

    /**
     * Menghapus transaksi.
     */
    public function destroy($id)
    {
        // 1. Cari transaksi berdasarkan ID dan pastikan itu milik user yang sedang login (Keamanan)
        $transaction = Transaction::where('id', $id)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();

        // 2. Hapus transaksinya dari database
        $transaction->delete();

        // 3. Kembalikan ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Transaksi berhasil dihapus!');
    }

    // Nampilin form Edit
    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);

        // Pastikan ini data milik user yang login
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $accounts = Account::where('user_id', Auth::id())->get();
        $categories = Category::where('user_id', Auth::id())->get();

        return view('transactions.edit', compact('transaction', 'accounts', 'categories'));
    }

    // Menyimpan hasil Edit
    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:1',
            'category_id' => 'required',
            'account_id' => 'required|exists:accounts,id',
            'date' => 'required|date',
            'description' => 'nullable|string'
        ]);

        // SATPAM ANTI-MINUS (Versi Update)
        if ($request->type === 'expense') {
            $account = Account::findOrFail($request->account_id);
            
            // Hitung saldo virtual (seandainya transaksi yang lama ini dicabut dulu)
            $saldoVirtual = $account->balance;
            if ($transaction->account_id == $account->id && $transaction->category->type === 'expense') {
                $saldoVirtual += $transaction->amount;
            }

            if ($request->amount > $saldoVirtual) {
                return back()->with('error', 'Gagal: Saldo dompet tidak mencukupi untuk update! (Maks: Rp ' . number_format($saldoVirtual, 0, ',', '.') . ')');
            }
        }

        // Update datanya
        $transaction->update([
            'category_id' => $request->category_id,
            'account_id' => $request->account_id,
            'amount' => $request->amount,
            'description' => $request->description,
            'date' => $request->date,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Data transaksi berhasil diperbarui!');
    }
}