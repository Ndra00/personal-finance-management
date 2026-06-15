<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Budget;
use Carbon\Carbon;

class UmkmSeeder extends Seeder
{
    public function run()
    {
        // 1. BIKIN AKUN USER DULU BIAR BISA LOGIN!
        $user = User::firstOrCreate(
            ['email' => 'admin@kedaikopi.com'], // Email buat login nanti
            [
                'name' => 'Juragan Kopi',
                'password' => bcrypt('password123'), // Password buat login
                'email_verified_at' => now(), // Langsung terverifikasi
            ]
        );

        $userId = $user->id;

        // 2. BUAT AKUN / DOMPET UMKM
        $accKasir = Account::create(['user_id' => $userId, 'name' => 'Laci Kasir', 'balance' => 500000]);
        $accBca = Account::create(['user_id' => $userId, 'name' => 'BCA Bisnis', 'balance' => 2500000]);
        $accQris = Account::create(['user_id' => $userId, 'name' => 'QRIS GoPay', 'balance' => 0]);

        // 3. BUAT KATEGORI
        // Pemasukan
        $catPenjualan = Category::create(['user_id' => $userId, 'name' => 'Penjualan Kopi & Roti', 'type' => 'income']);
        $catGrosir = Category::create(['user_id' => $userId, 'name' => 'Pesanan Katering', 'type' => 'income']);
        
        // Pengeluaran
        $catBahanBaku = Category::create(['user_id' => $userId, 'name' => 'Belanja Bahan Baku', 'type' => 'expense']);
        $catOperasional = Category::create(['user_id' => $userId, 'name' => 'Operasional (Listrik/Air)', 'type' => 'expense']);
        $catGaji = Category::create(['user_id' => $userId, 'name' => 'Gaji Karyawan', 'type' => 'expense']);

        // 4. BUAT ANGGARAN BULAN INI
        Budget::create(['user_id' => $userId, 'category_id' => $catBahanBaku->id, 'limit_amount' => 4000000]);
        Budget::create(['user_id' => $userId, 'category_id' => $catOperasional->id, 'limit_amount' => 1000000]);

        // 5. BUAT TRANSAKSI DUMMY
        $transactions = [
            // Data Bulan Februari 2026
            ['date' => '2026-02-15', 'category_id' => $catPenjualan->id, 'account_id' => $accQris->id, 'amount' => 1500000, 'desc' => 'Rekap penjualan pertengahan bulan'],
            ['date' => '2026-02-16', 'category_id' => $catBahanBaku->id, 'account_id' => $accBca->id, 'amount' => 850000, 'desc' => 'Beli biji kopi arabica 5kg'],
            ['date' => '2026-02-28', 'category_id' => $catGaji->id, 'account_id' => $accBca->id, 'amount' => 3000000, 'desc' => 'Gaji barista Februari'],
            
            // Data Bulan Maret 2026
            ['date' => '2026-03-01', 'category_id' => $catOperasional->id, 'account_id' => $accBca->id, 'amount' => 450000, 'desc' => 'Bayar token listrik kedai'],
            ['date' => '2026-03-02', 'category_id' => $catPenjualan->id, 'account_id' => $accKasir->id, 'amount' => 350000, 'desc' => 'Penjualan tunai shift pagi'],
            ['date' => '2026-03-02', 'category_id' => $catPenjualan->id, 'account_id' => $accQris->id, 'amount' => 820000, 'desc' => 'Penjualan QRIS shift malam'],
            ['date' => '2026-03-05', 'category_id' => $catBahanBaku->id, 'account_id' => $accKasir->id, 'amount' => 120000, 'desc' => 'Beli es batu & susu UHT dadakan'],
            ['date' => '2026-03-08', 'category_id' => $catGrosir->id, 'account_id' => $accBca->id, 'amount' => 2000000, 'desc' => 'DP pesanan katering 50 box kedinasan'],
            ['date' => '2026-03-10', 'category_id' => $catBahanBaku->id, 'account_id' => $accBca->id, 'amount' => 1500000, 'desc' => 'Restock sirup, cup plastik, dan roti'],
            ['date' => '2026-03-12', 'category_id' => $catPenjualan->id, 'account_id' => $accQris->id, 'amount' => 1100000, 'desc' => 'Omzet weekend QRIS'],
        ];

        foreach ($transactions as $t) {
            Transaction::create([
                'user_id' => $userId,
                'category_id' => $t['category_id'],
                'account_id' => $t['account_id'],
                'amount' => $t['amount'],
                'date' => Carbon::parse($t['date']),
                'description' => $t['desc'],
            ]);
        }
    }
}