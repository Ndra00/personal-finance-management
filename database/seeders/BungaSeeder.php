<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Budget;
use Carbon\Carbon;

class BungaSeeder extends Seeder
{
    public function run()
    {
        // 1. BIKIN AKUN SI BUNGA
        $user = User::firstOrCreate(
            ['email' => 'bunga@kelolabidjak.com'],
            [
                'name' => 'Bunga',
                'password' => bcrypt('password123'), // Password untuk login
                'email_verified_at' => now(),
            ]
        );

        $userId = $user->id;

        // 2. DOMPET BUNGA
        // Saldo awal diset agak lumayan biar gak langsung minus pas bayar kos 😂
        $accBca = Account::create(['user_id' => $userId, 'name' => 'Rekening BCA', 'balance' => 1500000]);
        $accGopay = Account::create(['user_id' => $userId, 'name' => 'GoPay', 'balance' => 200000]);
        $accTunai = Account::create(['user_id' => $userId, 'name' => 'Dompet Tunai', 'balance' => 300000]);

        // 3. KATEGORI TRANSAKSI
        // Pemasukan
        $catGaji = Category::create(['user_id' => $userId, 'name' => 'Gaji Bulanan', 'type' => 'income']);
        $catBonus = Category::create(['user_id' => $userId, 'name' => 'Bonus Kantor', 'type' => 'income']);
        
        // Pengeluaran
        $catKos = Category::create(['user_id' => $userId, 'name' => 'Bayar Kosan', 'type' => 'expense']);
        $catMakan = Category::create(['user_id' => $userId, 'name' => 'Makan & Minum', 'type' => 'expense']);
        $catTransport = Category::create(['user_id' => $userId, 'name' => 'Transportasi (Ojol/KRL)', 'type' => 'expense']);
        $catHiburan = Category::create(['user_id' => $userId, 'name' => 'Nongkrong/Hiburan', 'type' => 'expense']);

        // 4. BIKIN ANGGARAN (BUDGET)
        Budget::create(['user_id' => $userId, 'category_id' => $catKos->id, 'limit_amount' => 1200000]);
        Budget::create(['user_id' => $userId, 'category_id' => $catMakan->id, 'limit_amount' => 1500000]);
        Budget::create(['user_id' => $userId, 'category_id' => $catTransport->id, 'limit_amount' => 500000]);
        Budget::create(['user_id' => $userId, 'category_id' => $catHiburan->id, 'limit_amount' => 600000]);

        // 5. REKAP TRANSAKSI JANUARI - FEBRUARI 2026
        $transactions = [
            // ================== JANUARI 2026 ==================
            ['date' => '2026-01-01', 'category_id' => $catGaji->id, 'account_id' => $accBca->id, 'amount' => 4000000, 'desc' => 'Gaji bulan Januari'],
            ['date' => '2026-01-02', 'category_id' => $catKos->id, 'account_id' => $accBca->id, 'amount' => 1200000, 'desc' => 'Bayar kosan bulanan'],
            ['date' => '2026-01-05', 'category_id' => $catMakan->id, 'account_id' => $accGopay->id, 'amount' => 350000, 'desc' => 'Belanja mie & stok makanan'],
            ['date' => '2026-01-10', 'category_id' => $catTransport->id, 'account_id' => $accGopay->id, 'amount' => 150000, 'desc' => 'Ojol PP kantor seminggu'],
            
            // Tanggal 15 = Bonus!
            ['date' => '2026-01-15', 'category_id' => $catBonus->id, 'account_id' => $accBca->id, 'amount' => 500000, 'desc' => 'Bonus kedisiplinan'],
            
            ['date' => '2026-01-18', 'category_id' => $catHiburan->id, 'account_id' => $accBca->id, 'amount' => 200000, 'desc' => 'Nonton bioskop bareng temen'],
            ['date' => '2026-01-22', 'category_id' => $catMakan->id, 'account_id' => $accTunai->id, 'amount' => 180000, 'desc' => 'Jajan bakso & seblak'],
            ['date' => '2026-01-28', 'category_id' => $catTransport->id, 'account_id' => $accGopay->id, 'amount' => 120000, 'desc' => 'Isi saldo KRL & ojol'],

            // ================== FEBRUARI 2026 ==================
            ['date' => '2026-02-01', 'category_id' => $catGaji->id, 'account_id' => $accBca->id, 'amount' => 4000000, 'desc' => 'Gaji bulan Februari'],
            ['date' => '2026-02-02', 'category_id' => $catKos->id, 'account_id' => $accBca->id, 'amount' => 1200000, 'desc' => 'Bayar kosan bulanan'],
            ['date' => '2026-02-06', 'category_id' => $catMakan->id, 'account_id' => $accGopay->id, 'amount' => 450000, 'desc' => 'Belanja stok makanan & sabun'],
            ['date' => '2026-02-12', 'category_id' => $catTransport->id, 'account_id' => $accGopay->id, 'amount' => 200000, 'desc' => 'Transport minggu ini'],
            
            // Tanggal 15 = Bonus!
            ['date' => '2026-02-15', 'category_id' => $catBonus->id, 'account_id' => $accBca->id, 'amount' => 500000, 'desc' => 'Bonus target tercapai'],
            
            ['date' => '2026-02-16', 'category_id' => $catHiburan->id, 'account_id' => $accBca->id, 'amount' => 350000, 'desc' => 'Nongkrong di cafe *aesthetic*'],
            ['date' => '2026-02-21', 'category_id' => $catMakan->id, 'account_id' => $accTunai->id, 'amount' => 250000, 'desc' => 'Makan all you can eat hemat'],
            ['date' => '2026-02-26', 'category_id' => $catTransport->id, 'account_id' => $accGopay->id, 'amount' => 100000, 'desc' => 'Ojol pas ujan gede'],
        ];

        // Masukkan semua data transaksi ke database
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