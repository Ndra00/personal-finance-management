<!DOCTYPE html>
<html>
<head>
    <title>Laporan Bulanan</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #444; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f8f9fa; border: 1px solid #dee2e6; padding: 10px; text-align: left; }
        td { border: 1px solid #dee2e6; padding: 8px; }
        .text-right { text-align: right; }
        .income { color: #28a745; font-weight: bold; }
        .expense { color: #dc3545; font-weight: bold; }
        .summary-box { background: #f1f1f1; padding: 15px; border-radius: 5px; width: 250px; margin-left: auto; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0;">LAPORAN MANAJEMEN KEUANGAN</h1>
        <p style="margin:5px 0;">Periode: {{ now()->format('F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Akun/Metode</th>
                <th>Jenis</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ \Carbon\Carbon::parse($t->date)->format('d/m/Y') }}</td>
                <td>{{ $t->category->name }}</td>
                <td>{{ $t->account->name }}</td>
                <td>{{ ucfirst($t->category->type) }}</td>
                <td class="text-right {{ $t->category->type == 'income' ? 'income' : 'expense' }}">
                    {{ $t->category->type == 'income' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-box">
        <table style="margin:0; border:none;">
            <tr>
                <td style="border:none;">Total Pemasukan</td>
                <td style="border:none;" class="text-right income">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border:none;">Total Pengeluaran</td>
                <td style="border:none;" class="text-right expense">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
            </tr>
            <tr style="border-top: 1px solid #333;">
                <td style="border:none;"><strong>Saldo Akhir</strong></td>
                <td style="border:none;" class="text-right"><strong>Rp {{ number_format($totalIncome - $totalExpense, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>
</body>
</html>