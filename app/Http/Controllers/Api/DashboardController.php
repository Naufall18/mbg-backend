<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Category;
use App\Models\BudgetPlan;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    use ApiResponseTrait;

    /**
     * GET /api/dashboard/summary
     */
    public function summary(Request $request): JsonResponse
    {
        $totalPemasukan      = Transaction::approved()->pemasukan()->sum('amount');
        $totalPengeluaran    = Transaction::approved()->pengeluaran()->sum('amount');
        $saldo               = $totalPemasukan - $totalPengeluaran;
        $jumlahAnggota       = User::where('status', 'aktif')->count();
        $pendingTransactions = Transaction::pending()->count();

        return $this->success([
            'total_pemasukan'      => (float) $totalPemasukan,
            'total_pengeluaran'    => (float) $totalPengeluaran,
            'saldo'                => (float) $saldo,
            'jumlah_anggota'       => $jumlahAnggota,
            'pending_transactions' => $pendingTransactions,
        ], 'Data dashboard berhasil diambil.');
    }

    /**
     * GET /api/dashboard/cashflow
     */
    public function cashflow(Request $request): JsonResponse
    {
        $period = $request->get('period', 'monthly'); // weekly or monthly
        $year   = $request->get('year', Carbon::now()->year);

        $query = Transaction::approved()->whereYear('transaction_date', $year);

        if ($period === 'weekly') {
            $data = $query->select(
                DB::raw('WEEK(transaction_date) as period'),
                'type',
                DB::raw('SUM(amount) as total')
            )->groupBy('period', 'type')->orderBy('period')->get();
        } else {
            $data = $query->select(
                DB::raw('MONTH(transaction_date) as period'),
                'type',
                DB::raw('SUM(amount) as total')
            )->groupBy('period', 'type')->orderBy('period')->get();
        }

        // Transform for chart
        $cashflow = [];
        foreach ($data as $item) {
            $key = $item->period;
            if (!isset($cashflow[$key])) {
                $cashflow[$key] = ['period' => $key, 'pemasukan' => 0, 'pengeluaran' => 0];
            }
            $cashflow[$key][$item->type] = (float) $item->total;
        }

        return $this->success(array_values($cashflow), 'Data cashflow berhasil diambil.');
    }

    /**
     * GET /api/dashboard/categories
     *
     * Returns budget progress per category in Flutter-expected format:
     * [{ id, name, emoji, spent, budget, gradient }]
     */
    public function categories(Request $request): JsonResponse
    {
        $month   = $request->get('month', Carbon::now()->month);
        $year    = $request->get('year', Carbon::now()->year);
        $periode = Carbon::createFromDate($year, $month, 1)->format('Y-m');

        // Get spending per category this month
        $spending = Transaction::approved()
            ->pengeluaran()
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->join('categories', 'transactions.category_id', '=', 'categories.id')
            ->select(
                'categories.id',
                'categories.name',
                'categories.icon',
                'categories.emoji',
                'categories.color',
                'categories.gradient',
                DB::raw('SUM(transactions.amount) as spent')
            )
            ->groupBy(
                'categories.id',
                'categories.name',
                'categories.icon',
                'categories.emoji',
                'categories.color',
                'categories.gradient'
            )
            ->orderByDesc('spent')
            ->get();

        // Get budget plans for this period, keyed by category_id
        $budgets = BudgetPlan::where('periode', $periode)
            ->pluck('target_amount', 'category_id');

        // Map to Flutter-expected format: { name, emoji, spent, budget, gradient }
        $result = $spending->map(function ($cat) use ($budgets) {
            return [
                'id'       => $cat->id,
                'name'     => $cat->name,
                'emoji'    => $cat->emoji ?? $cat->icon ?? '💰',       // fallback chain
                'spent'    => (float) $cat->spent,
                'budget'   => (float) ($budgets[$cat->id] ?? 0),
                'gradient' => $cat->gradient ?? $cat->color ?? 'blue', // fallback chain
            ];
        });

        return $this->success($result, 'Data kategori pengeluaran berhasil diambil.');
    }
}
