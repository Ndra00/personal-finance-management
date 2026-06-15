<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\Budget;
use Carbon\Carbon;

class IndraSeeder extends Seeder
{
    public function run()
    {
        // 1. BUAT / AMBIL AKUN INDRA
        $user = User::firstOrCreate(
            ['email' => 'indraindra@stikom.com'],
            [
                'name' => 'Indra',
                'password' => bcrypt('12345678910'),
                'email_verified_at' => now(),
            ]
        );

        $userId = $user->id;

        // BERSENJATA ANTI-DOBEL: Hapus transaksi lama biar datanya rapi saat di-seed ulang
        Transaction::where('user_id', $userId)->delete();

        // 2. BUAT DOMPET
        $accBca = Account::firstOrCreate(['user_id' => $userId, 'name' => 'BCA'], ['balance' => 0]);
        $accKoperasi = Account::firstOrCreate(['user_id' => $userId, 'name' => 'Koperas/Dana Darurat'], ['balance' => 0]);
        $accDompet = Account::firstOrCreate(['user_id' => $userId, 'name' => 'Dompet/Cash'], ['balance' => 500000]);

        // 3. BUAT KATEGORI
        // Kategori Pemasukan Baru!
        $catGaji = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Gaji', 'type' => 'income']);
        $catTips = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Bonus/Tips', 'type' => 'income']);
        $catBapak = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Uang Jajan Bapak', 'type' => 'income']);
        $catDanaMasuk = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Dana Darurat (Masuk)', 'type' => 'income']);
        
        // Kategori Pengeluaran
        $catSkincare = Category::firstOrCreate(['user_id' => $userId, 'name' => 'beli skincare', 'type' => 'expense']);
        $catBensin = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Bensin', 'type' => 'expense']);
        $catJalan = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Jalan-jalan', 'type' => 'expense']);
        $catDanaKeluar = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Dana Darurat', 'type' => 'expense']);
        $catRumah = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Kebutuhan Rumah', 'type' => 'expense']);
        $catMakan = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Beli makan', 'type' => 'expense']);
        $catPulsa = Category::firstOrCreate(['user_id' => $userId, 'name' => 'pulsa dan paket', 'type' => 'expense']);
        $catHiburan = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Hiburan/Netflix', 'type' => 'expense']);
        $catBaju = Category::firstOrCreate(['user_id' => $userId, 'name' => 'Beli Baju', 'type' => 'expense']);

        // 4. SET ANGGARAN
        Budget::updateOrCreate(['user_id' => $userId, 'category_id' => $catJalan->id], ['limit_amount' => 400000]); 
        Budget::updateOrCreate(['user_id' => $userId, 'category_id' => $catMakan->id], ['limit_amount' => 600000]);

        // 5. TRANSAKSI (Desember 25 s/d Februari 26)
        $transactions = [
            // ==================== DESEMBER 2025 ====================
            // Pemasukan dipecah agar totalnya tetap Rp 4.000.000 seperti di PDF (biar hitungan PDF-mu gak rusak)
            ['date' => '2025-12-01', 'cat' => $catGaji->id, 'acc' => $accBca->id, 'amount' => 2500000, 'desc' => 'Gaji UMR'],
            ['date' => '2025-12-03', 'cat' => $catBapak->id, 'acc' => $accBca->id, 'amount' => 1000000, 'desc' => 'Suntikan dana dari Bapak'],
            ['date' => '2025-12-05', 'cat' => $catTips->id, 'acc' => $accDompet->id, 'amount' => 500000, 'desc' => 'Tips benerin laptop temen'],
            
            // Pengeluaran (Tetap sesuai PDF)
            ['date' => '2025-12-02', 'cat' => $catSkincare->id, 'acc' => $accBca->id, 'amount' => 200000, 'desc' => 'beli skincare'],
            ['date' => '2025-12-02', 'cat' => $catBensin->id, 'acc' => $accDompet->id, 'amount' => 30000, 'desc' => 'Bensin'],
            ['date' => '2025-12-06', 'cat' => $catJalan->id, 'acc' => $accBca->id, 'amount' => 200000, 'desc' => 'Jalan-jalan'],
            ['date' => '2025-12-07', 'cat' => $catDanaKeluar->id, 'acc' => $accBca->id, 'amount' => 2500000, 'desc' => 'Dana Darurat'],
            ['date' => '2025-12-07', 'cat' => $catDanaMasuk->id, 'acc' => $accKoperasi->id, 'amount' => 2500000, 'desc' => 'Dana Darurat'],
            ['date' => '2025-12-08', 'cat' => $catRumah->id, 'acc' => $accBca->id, 'amount' => 50000, 'desc' => 'Kebutuhan Rumah'],
            ['date' => '2025-12-08', 'cat' => $catMakan->id, 'acc' => $accBca->id, 'amount' => 15000, 'desc' => 'Beli makan'],
            ['date' => '2025-12-10', 'cat' => $catPulsa->id, 'acc' => $accBca->id, 'amount' => 30000, 'desc' => 'pulsa dan paket'],
            ['date' => '2025-12-14', 'cat' => $catHiburan->id, 'acc' => $accBca->id, 'amount' => 120000, 'desc' => 'Hiburan/Netflix'],
            ['date' => '2025-12-17', 'cat' => $catMakan->id, 'acc' => $accBca->id, 'amount' => 30000, 'desc' => 'Beli makan'],
            ['date' => '2025-12-20', 'cat' => $catBaju->id, 'acc' => $accBca->id, 'amount' => 200000, 'desc' => 'Beli Baju'],
            ['date' => '2025-12-20', 'cat' => $catBensin->id, 'acc' => $accBca->id, 'amount' => 30000, 'desc' => 'Bensin'],
            ['date' => '2025-12-25', 'cat' => $catRumah->id, 'acc' => $accBca->id, 'amount' => 200000, 'desc' => 'Kebutuhan Rumah'],
            ['date' => '2025-12-27', 'cat' => $catJalan->id, 'acc' => $accBca->id, 'amount' => 200000, 'desc' => 'Jalan-jalan'],

            // ==================== JANUARI 2026 ====================
            // Pemasukan Baru
            ['date' => '2026-01-01', 'cat' => $catGaji->id, 'acc' => $accBca->id, 'amount' => 2500000, 'desc' => 'Gaji UMR'],
            ['date' => '2026-01-06', 'cat' => $catBapak->id, 'acc' => $accBca->id, 'amount' => 1500000, 'desc' => 'Uang jajan dari Bapak'],
            ['date' => '2026-01-18', 'cat' => $catTips->id, 'acc' => $accDompet->id, 'amount' => 800000, 'desc' => 'Bonus project desain'],
            
            // Pengeluaran
            ['date' => '2026-01-02', 'cat' => $catRumah->id, 'acc' => $accBca->id, 'amount' => 350000, 'desc' => 'Belanja sembako bulanan'],
            ['date' => '2026-01-03', 'cat' => $catMakan->id, 'acc' => $accDompet->id, 'amount' => 25000, 'desc' => 'Sarapan bubur ayam'],
            ['date' => '2026-01-05', 'cat' => $catBensin->id, 'acc' => $accDompet->id, 'amount' => 35000, 'desc' => 'Isi Pertalite full tank'],
            ['date' => '2026-01-08', 'cat' => $catMakan->id, 'acc' => $accBca->id, 'amount' => 45000, 'desc' => 'GoFood makan malam'],
            ['date' => '2026-01-10', 'cat' => $catPulsa->id, 'acc' => $accBca->id, 'amount' => 75000, 'desc' => 'Beli paket internet Telkomsel'],
            ['date' => '2026-01-12', 'cat' => $catMakan->id, 'acc' => $accDompet->id, 'amount' => 20000, 'desc' => 'Jajan es kopi'],
            ['date' => '2026-01-14', 'cat' => $catHiburan->id, 'acc' => $accBca->id, 'amount' => 120000, 'desc' => 'Perpanjang Netflix'],
            ['date' => '2026-01-15', 'cat' => $catJalan->id, 'acc' => $accBca->id, 'amount' => 150000, 'desc' => 'Nonton bioskop & popcorn'],
            ['date' => '2026-01-18', 'cat' => $catMakan->id, 'acc' => $accBca->id, 'amount' => 50000, 'desc' => 'Makan bareng temen kantor'],
            ['date' => '2026-01-20', 'cat' => $catBensin->id, 'acc' => $accDompet->id, 'amount' => 35000, 'desc' => 'Isi bensin motor'],
            ['date' => '2026-01-22', 'cat' => $catBaju->id, 'acc' => $accBca->id, 'amount' => 150000, 'desc' => 'Beli kaos di Shopee'],
            ['date' => '2026-01-25', 'cat' => $catSkincare->id, 'acc' => $accBca->id, 'amount' => 180000, 'desc' => 'Restock sabun cuci muka & serum'],
            ['date' => '2026-01-27', 'cat' => $catJalan->id, 'acc' => $accBca->id, 'amount' => 85000, 'desc' => 'Nongkrong di coffee shop'],
            ['date' => '2026-01-29', 'cat' => $catMakan->id, 'acc' => $accDompet->id, 'amount' => 30000, 'desc' => 'Beli nasi padang'],

            // ==================== FEBRUARI 2026 ====================
            // Pemasukan Baru
            ['date' => '2026-02-01', 'cat' => $catGaji->id, 'acc' => $accBca->id, 'amount' => 2500000, 'desc' => 'Gaji UMR'],
            ['date' => '2026-02-05', 'cat' => $catBapak->id, 'acc' => $accBca->id, 'amount' => 1500000, 'desc' => 'Uang jajan dari Bapak'],
            ['date' => '2026-02-12', 'cat' => $catTips->id, 'acc' => $accDompet->id, 'amount' => 600000, 'desc' => 'Tips dari klien'],

            // Pengeluaran
            ['date' => '2026-02-02', 'cat' => $catRumah->id, 'acc' => $accBca->id, 'amount' => 400000, 'desc' => 'Belanja kebutuhan mandi & dapur'],
            ['date' => '2026-02-04', 'cat' => $catMakan->id, 'acc' => $accDompet->id, 'amount' => 20000, 'desc' => 'Beli siomay'],
            ['date' => '2026-02-06', 'cat' => $catBensin->id, 'acc' => $accDompet->id, 'amount' => 35000, 'desc' => 'Isi bensin'],
            ['date' => '2026-02-09', 'cat' => $catMakan->id, 'acc' => $accBca->id, 'amount' => 60000, 'desc' => 'Pesan GrabFood hujan-hujan'],
            ['date' => '2026-02-10', 'cat' => $catPulsa->id, 'acc' => $accBca->id, 'amount' => 75000, 'desc' => 'Paket data bulanan'],
            ['date' => '2026-02-13', 'cat' => $catMakan->id, 'acc' => $accDompet->id, 'amount' => 35000, 'desc' => 'Makan siang di warteg'],
            ['date' => '2026-02-14', 'cat' => $catJalan->id, 'acc' => $accBca->id, 'amount' => 250000, 'desc' => 'Dinner bareng doi (Valentine)'],
            ['date' => '2026-02-14', 'cat' => $catHiburan->id, 'acc' => $accBca->id, 'amount' => 120000, 'desc' => 'Perpanjang Netflix'],
            ['date' => '2026-02-17', 'cat' => $catMakan->id, 'acc' => $accBca->id, 'amount' => 45000, 'desc' => 'Beli seblak & minuman kekinian'],
            ['date' => '2026-02-20', 'cat' => $catBensin->id, 'acc' => $accDompet->id, 'amount' => 35000, 'desc' => 'Isi bensin mingguan'],
            ['date' => '2026-02-22', 'cat' => $catRumah->id, 'acc' => $accBca->id, 'amount' => 80000, 'desc' => 'Beli token listrik'],
            ['date' => '2026-02-25', 'cat' => $catMakan->id, 'acc' => $accDompet->id, 'amount' => 25000, 'desc' => 'Jajan gorengan & kopi'],
            ['date' => '2026-02-27', 'cat' => $catJalan->id, 'acc' => $accBca->id, 'amount' => 120000, 'desc' => 'Main billiard sama temen'],
            ['date' => '2026-02-28', 'cat' => $catSkincare->id, 'acc' => $accBca->id, 'amount' => 110000, 'desc' => 'Beli sunscreen'],
        ];

        foreach ($transactions as $t) {
            Transaction::create([
                'user_id' => $userId,
                'category_id' => $t['cat'],
                'account_id' => $t['acc'],
                'amount' => $t['amount'],
                'date' => Carbon::parse($t['date']),
                'description' => $t['desc'],
            ]);
        }
    }
}