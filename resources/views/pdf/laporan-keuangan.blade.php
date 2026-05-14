<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; }
        .container { padding: 20px; }
        .header { text-align: center; border-bottom: 3px solid #1a56db; padding-bottom: 10px; margin-bottom: 15px; }
        .header h1 { font-size: 18px; color: #1a56db; }
        .header p { font-size: 10px; color: #666; }
        .period { text-align: center; margin-bottom: 15px; font-size: 12px; }
        .summary { display: table; width: 100%; margin-bottom: 15px; }
        .summary-item { display: table-cell; width: 33.33%; text-align: center; padding: 10px; }
        .summary-item .label { font-size: 10px; color: #666; }
        .summary-item .value { font-size: 16px; font-weight: bold; color: #1a56db; }
        .summary-item .value.green { color: #059669; }
        .summary-item .value.red { color: #dc2626; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 5px 8px; text-align: left; font-size: 9px; }
        th { background-color: #1a56db; color: white; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .text-right { text-align: right; }
        .pemasukan { color: #059669; }
        .pengeluaran { color: #dc2626; }
        .footer { text-align: center; font-size: 9px; color: #999; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $company['name'] }}</h1>
            <p>{{ $company['subtitle'] }}</p>
        </div>

        <div class="period">
            <strong>LAPORAN KEUANGAN</strong><br>
            Periode: {{ \Carbon\Carbon::parse($start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($end_date)->format('d/m/Y') }}
        </div>

        <div class="summary">
            <div class="summary-item">
                <div class="label">Total Pemasukan</div>
                <div class="value green">Rp {{ number_format($pemasukan, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Total Pengeluaran</div>
                <div class="value red">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</div>
            </div>
            <div class="summary-item">
                <div class="label">Saldo</div>
                <div class="value">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Tipe</th>
                    <th>Deskripsi</th>
                    <th>Dibuat Oleh</th>
                    <th class="text-right">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $i => $trx)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $trx->transaction_date->format('d/m/Y') }}</td>
                    <td>{{ $trx->category->name ?? '-' }}</td>
                    <td class="{{ $trx->type }}">{{ ucfirst($trx->type) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($trx->description, 40) }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td class="text-right {{ $trx->type }}">{{ number_format($trx->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            Dicetak pada: {{ now()->format('d/m/Y H:i') }} | {{ $company['name'] }}
        </div>
    </div>
</body>
</html>
