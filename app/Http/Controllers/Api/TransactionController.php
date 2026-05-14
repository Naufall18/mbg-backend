<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\StoreTransactionRequest;
use App\Http\Requests\Transaction\UpdateTransactionRequest;
use App\Models\Transaction;
use App\Services\TransactionService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected TransactionService $transactionService;
    protected NotificationService $notificationService;

    public function __construct(TransactionService $transactionService, NotificationService $notificationService)
    {
        $this->transactionService = $transactionService;
        $this->notificationService = $notificationService;
    }

    /**
     * GET /api/transactions
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $filters = $request->only(['type', 'status', 'category_id', 'start_date', 'end_date', 'user_id']);

        $transactions = $this->transactionService->getList($request->user(), $filters, $perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data transaksi berhasil diambil.',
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
     * GET /api/transactions/pending
     */
    public function pending(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $transactions = $this->transactionService->getPending($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data transaksi pending berhasil diambil.',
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
     * GET /api/transactions/{id}
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $transaction = Transaction::with(['user:id,name,email', 'category', 'approver:id,name'])->find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        // Anggota can only view their own
        if ($request->user()->isAnggota() && $transaction->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke transaksi ini.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail transaksi berhasil diambil.',
            'data' => $transaction,
        ]);
    }

    /**
     * POST /api/transactions
     */
    public function store(StoreTransactionRequest $request): JsonResponse
    {
        $transaction = $this->transactionService->create($request->user(), $request->validated());

        // Notify admins about new transaction
        $this->notificationService->notifyAdmins(
            'Transaksi Baru',
            "Transaksi baru sebesar Rp " . number_format($transaction->amount, 0, ',', '.') . " oleh {$request->user()->name}.",
            'transaction',
            ['transaction_id' => $transaction->id]
        );

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil ditambahkan.',
            'data' => $transaction->load(['user:id,name,email', 'category']),
        ], 201);
    }

    /**
     * PUT /api/transactions/{id}
     */
    public function update(UpdateTransactionRequest $request, int $id): JsonResponse
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        // Only pending & own transaction
        if ($transaction->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya transaksi berstatus pending yang bisa diedit.',
            ], 422);
        }

        if ($transaction->user_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya bisa mengedit transaksi milik sendiri.',
            ], 403);
        }

        $transaction = $this->transactionService->update($transaction, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil diperbarui.',
            'data' => $transaction,
        ]);
    }

    /**
     * DELETE /api/transactions/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        $this->transactionService->delete($transaction);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil dihapus.',
        ]);
    }

    /**
     * PUT /api/transactions/{id}/approve
     */
    public function approve(Request $request, int $id): JsonResponse
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        if ($transaction->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya transaksi berstatus pending yang bisa disetujui.',
            ], 422);
        }

        $transaction = $this->transactionService->approve($transaction, $request->user());

        // Notify the transaction owner
        $this->notificationService->notifyWithWA(
            $transaction->user,
            'Transaksi Disetujui',
            "Transaksi Rp " . number_format($transaction->amount, 0, ',', '.') . " telah disetujui oleh {$request->user()->name}.",
            'transaction',
            ['transaction_id' => $transaction->id]
        );

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil disetujui.',
            'data' => $transaction,
        ]);
    }

    /**
     * PUT /api/transactions/{id}/reject
     */
    public function reject(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        if ($transaction->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya transaksi berstatus pending yang bisa ditolak.',
            ], 422);
        }

        $transaction = $this->transactionService->reject($transaction, $request->user(), $request->rejection_reason);

        // Notify the transaction owner
        $this->notificationService->notifyWithWA(
            $transaction->user,
            'Transaksi Ditolak',
            "Transaksi Rp " . number_format($transaction->amount, 0, ',', '.') . " ditolak. Alasan: {$request->rejection_reason}",
            'transaction',
            ['transaction_id' => $transaction->id]
        );

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil ditolak.',
            'data' => $transaction,
        ]);
    }
}
