<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Account;

class AccountController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Ambil data dompet sekaligus hitung total pemasukan & pengeluaran dari transaksi
        $accounts = \App\Models\Account::where('user_id', $user->id)
            ->withSum(['transactions as total_pemasukan' => function($q) {
                $q->whereHas('category', function($cat) { $cat->where('type', 'income'); });
            }], 'amount')
            ->withSum(['transactions as total_pengeluaran' => function($q) {
                $q->whereHas('category', function($cat) { $cat->where('type', 'expense'); });
            }], 'amount')
            ->get();

        // Hitung Saldo Real-Time untuk masing-masing dompet
        foreach($accounts as $account) {
            $saldoAwal = $account->balance ?? 0;
            $pemasukan = $account->total_pemasukan ?? 0;
            $pengeluaran = $account->total_pengeluaran ?? 0;
            
            // Simpan hasil hitungannya ke variabel calculated_balance
            $account->calculated_balance = $saldoAwal + $pemasukan - $pengeluaran;
        }

        return view('accounts.index', compact('accounts'));
    }

   public function store(Request $request)
    {
        // 1. Validasi Inputan
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                // Aturan Anti-Kembar: Cek di tabel accounts, kolom name, khusus untuk user_id ini
                Rule::unique('accounts', 'name')->where('user_id', auth()->id())
            ],
            // Hapus titik ribuan sebelum divalidasi sebagai angka
            'balance' => 'nullable|numeric' 
        ], [
            // Pesan error custom biar user nggak bingung pakai bahasa Inggris
            'name.unique' => 'Nama dompet ini sudah Anda gunakan! Silakan gunakan nama lain.'
        ]);

        // 2. Simpan ke Database
        Account::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'balance' => $request->balance ?? 0,
        ]);

        // 3. Kembalikan ke halaman dengan pesan sukses
        return back()->with('success', 'Dompet berhasil ditambahkan!');
    }

/**
     * Menghapus Dompet / Rekening (Hanya jika saldo Rp 0)
     */
    public function destroy($id)
    {
        $account = \App\Models\Account::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

        // VALIDASI KETAT: Tolak jika kolom balance masih ada uangnya!
        if ($account->balance > 0) {
            return back()->with('error', 'Gagal: Dompet masih memiliki saldo Rp ' . number_format($account->balance, 0, ',', '.') . '. Kosongkan saldo terlebih dahulu sebelum menghapus dompet!');
        }

        // Jika saldo 0, hapus history lalu hapus dompetnya
        \App\Models\Transaction::where('account_id', $account->id)->delete();
        $account->delete();

        return back()->with('success', 'Dompet berhasil dihapus permanen!');
    }
}