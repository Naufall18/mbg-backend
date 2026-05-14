<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji - {{ $user->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #333; }
        .container { padding: 30px; }
        .header { text-align: center; border-bottom: 3px solid #1a56db; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { font-size: 20px; color: #1a56db; margin-bottom: 3px; }
        .header p { font-size: 11px; color: #666; }
        .title { text-align: center; font-size: 16px; font-weight: bold; margin-bottom: 20px; color: #1a56db; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 3px 10px; vertical-align: top; }
        .info-label { font-weight: bold; width: 150px; color: #555; }
        .salary-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .salary-table th, .salary-table td { border: 1px solid #ddd; padding: 8px 12px; text-align: left; }
        .salary-table th { background-color: #1a56db; color: white; font-size: 11px; }
        .salary-table .section-header { background-color: #eef2ff; font-weight: bold; color: #1a56db; }
        .salary-table .total-row { background-color: #f8fafc; font-weight: bold; }
        .salary-table .grand-total { background-color: #1a56db; color: white; font-weight: bold; font-size: 14px; }
        .text-right { text-align: right; }
        .footer { margin-top: 40px; }
        .signature { float: right; text-align: center; width: 200px; }
        .signature .line { border-top: 1px solid #333; margin-top: 60px; padding-top: 5px; }
        .notes { margin-top: 20px; padding: 10px; background-color: #f8fafc; border-left: 3px solid #1a56db; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $company['name'] }}</h1>
            <p>{{ $company['subtitle'] }}</p>
        </div>

        <div class="title">SLIP GAJI</div>

        <table class="info-table">
            <tr>
                <td class="info-label">Nama Karyawan</td>
                <td>: {{ $user->name }}</td>
                <td class="info-label">Periode</td>
                <td>: {{ $payroll->periode }}</td>
            </tr>
            <tr>
                <td class="info-label">Jabatan</td>
                <td>: {{ $user->jabatan ?? '-' }}</td>
                <td class="info-label">Status</td>
                <td>: {{ ucfirst($payroll->status) }}</td>
            </tr>
            <tr>
                <td class="info-label">No. Rekening</td>
                <td>: {{ $user->no_rekening ?? '-' }} ({{ $user->bank_name ?? '-' }})</td>
                <td class="info-label">Tanggal Cetak</td>
                <td>: {{ now()->format('d/m/Y') }}</td>
            </tr>
        </table>

        <table class="salary-table">
            <thead>
                <tr>
                    <th>Komponen</th>
                    <th class="text-right">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr class="section-header">
                    <td colspan="2">PENDAPATAN</td>
                </tr>
                <tr>
                    <td>Gaji Pokok</td>
                    <td class="text-right">{{ number_format($payroll->gaji_pokok, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunjangan Makan</td>
                    <td class="text-right">{{ number_format($payroll->tunjangan_makan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunjangan Transport</td>
                    <td class="text-right">{{ number_format($payroll->tunjangan_transport, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunjangan Kesehatan</td>
                    <td class="text-right">{{ number_format($payroll->tunjangan_kesehatan, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Lembur ({{ $payroll->lembur_jam }} jam)</td>
                    <td class="text-right">{{ number_format($payroll->lembur, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Bonus</td>
                    <td class="text-right">{{ number_format($payroll->bonus, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td>Total Pendapatan</td>
                    <td class="text-right">{{ number_format($payroll->total_pendapatan, 0, ',', '.') }}</td>
                </tr>

                <tr class="section-header">
                    <td colspan="2">POTONGAN</td>
                </tr>
                <tr>
                    <td>BPJS</td>
                    <td class="text-right">{{ number_format($payroll->potongan_bpjs, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>PPh 21</td>
                    <td class="text-right">{{ number_format($payroll->potongan_pph, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Potongan Lain</td>
                    <td class="text-right">{{ number_format($payroll->potongan_lain, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td>Total Potongan</td>
                    <td class="text-right">{{ number_format($payroll->total_potongan, 0, ',', '.') }}</td>
                </tr>

                <tr class="grand-total">
                    <td>GAJI BERSIH (Take Home Pay)</td>
                    <td class="text-right">Rp {{ number_format($payroll->gaji_bersih, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        @if($payroll->notes)
        <div class="notes">
            <strong>Catatan:</strong> {{ $payroll->notes }}
        </div>
        @endif

        <div class="footer">
            <div class="signature">
                <p>Disetujui oleh,</p>
                <div class="line">
                    {{ $payroll->generator->name ?? 'Admin' }}
                </div>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>
</body>
</html>
