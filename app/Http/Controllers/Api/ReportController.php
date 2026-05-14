<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Payroll;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionsExport;

class ReportController extends Controller
{
    /**
     * GET /api/reports/summary
     */
    public function summary(Request $request): JsonResponse
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        $pemasukan = Transaction::approved()
            ->pemasukan()
            ->dateRange($startDate, $endDate)
            ->sum('amount');

        $pengeluaran = Transaction::approved()
            ->pengeluaran()
            ->dateRange($startDate, $endDate)
            ->sum('amount');

        $totalTransaksi = Transaction::approved()
            ->dateRange($startDate, $endDate)
            ->count();

        $pendingTransaksi = Transaction::pending()
            ->dateRange($startDate, $endDate)
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Laporan summary berhasil diambil.',
            'data' => [
                'periode' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'saldo' => $pemasukan - $pengeluaran,
                'total_transaksi' => $totalTransaksi,
                'pending_transaksi' => $pendingTransaksi,
            ],
        ]);
    }

    /**
     * GET /api/reports/transactions
     */
    public function transactions(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);

        $query = Transaction::with(['user:id,name,email', 'category:id,name,type', 'approver:id,name']);

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        }
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Laporan transaksi berhasil diambil.',
            'data' => $transactions->items(),
            'meta' => [
                'current_page' => $transactions->currentPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
                'last_page' => $transactions->lastPage(),
            ],
        ]);
    }

    /**
     * GET /api/reports/payroll
     */
    public function payroll(Request $request): JsonResponse
    {
        $periode = $request->get('periode');

        $query = Payroll::with(['user:id,name,email,jabatan']);

        if ($periode) {
            $query->where('periode', $periode);
        }

        $payrolls = $query->orderBy('periode', 'desc')->get();

        $summary = [
            'total_gaji_bersih' => $payrolls->sum('gaji_bersih'),
            'total_pendapatan' => $payrolls->sum('total_pendapatan'),
            'total_potongan' => $payrolls->sum('total_potongan'),
            'jumlah_slip' => $payrolls->count(),
        ];

        return response()->json([
            'success' => true,
            'message' => 'Laporan penggajian berhasil diambil.',
            'data' => [
                'summary' => $summary,
                'payrolls' => $payrolls,
            ],
        ]);
    }

    /**
     * GET /api/reports/export/pdf
     */
    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        $transactions = Transaction::with(['user:id,name', 'category:id,name,type'])
            ->approved()
            ->dateRange($startDate, $endDate)
            ->orderBy('transaction_date', 'desc')
            ->get();

        $pemasukan = $transactions->where('type', 'pemasukan')->sum('amount');
        $pengeluaran = $transactions->where('type', 'pengeluaran')->sum('amount');

        $data = [
            'transactions' => $transactions,
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $pemasukan - $pengeluaran,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'company' => [
                'name' => 'MBG Finance',
                'subtitle' => 'Program Makan Bergizi Gratis',
            ],
        ];

        $pdf = Pdf::loadView('pdf.laporan-keuangan', $data);
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download("laporan-keuangan-{$startDate}-{$endDate}.pdf");
    }

    /**
     * GET /api/reports/export/excel
     */
    public function exportExcel(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());

        return Excel::download(
            new TransactionsExport($startDate, $endDate),
            "laporan-keuangan-{$startDate}-{$endDate}.xlsx"
        );
    }
}
