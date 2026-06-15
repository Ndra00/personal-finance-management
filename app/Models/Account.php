<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

    class Account extends Model
    {
        protected $fillable = ['user_id', 'name', 'balance'];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function transactions()
        {
            return $this->hasMany(Transaction::class);
        }

       public function getBalanceAttribute()
    {
        // Hitung total pemasukan
        $pemasukan = \App\Models\Transaction::where('account_id', $this->id)
            ->whereHas('category', function($q) { $q->where('type', 'income'); })
            ->sum('amount');

        // Hitung total pengeluaran
        $pengeluaran = \App\Models\Transaction::where('account_id', $this->id)
            ->whereHas('category', function($q) { $q->where('type', 'expense'); })
            ->sum('amount');

        // AMBIL SALDO AWAL DARI DATABASE (modal pertama kali bikin akun)
        // Kita pakai $this->attributes['balance'] biar nggak nabrak sama nama fungsi ini
        $saldoAwal = array_key_exists('balance', $this->attributes) ? (int)$this->attributes['balance'] : 0;

        // Saldo Akhir = Saldo Awal + Pemasukan - Pengeluaran
        return $saldoAwal + $pemasukan - $pengeluaran;
    }
        
    }

    

