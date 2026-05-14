<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class TransactionService
{
    /**
     * Get transactions list with filters
     */
    public function getList(User $user, array $filters = [], int $perPage = 15)
    {
        $query = Transaction::with(['user:id,name,email', 'category:id,name,type,icon,color', 'approver:id,name']);

        // Role-based filtering
        if ($user->isAnggota()) {
            $query->where('user_id', $user->id);
        }

        // Apply filters
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->dateRange($filters['start_date'], $filters['end_date']);
        }
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->orderBy('transaction_date', 'desc')
                      ->orderBy('created_at', 'desc')
                      ->paginate($perPage);
    }

    /**
     * Get pending transactions (admin/kasir)
     */
    public function getPending(int $perPage = 15)
    {
        return Transaction::with(['user:id,name,email', 'category:id,name,type,icon,color'])
            ->pending()
            ->orderBy('created_at', 'asc')
            ->paginate($perPage);
    }

    /**
     * Create new transaction
     */
    public function create(User $user, array $data): Transaction
    {
        if (isset($data['foto_nota']) && $data['foto_nota'] instanceof UploadedFile) {
            $data['foto_nota'] = $data['foto_nota']->store('nota', 'public');
        }

        $data['user_id'] = $user->id;
        $data['status'] = 'pending';

        return Transaction::create($data);
    }

    /**
     * Update existing transaction
     */
    public function update(Transaction $transaction, array $data): Transaction
    {
        if (isset($data['foto_nota']) && $data['foto_nota'] instanceof UploadedFile) {
            // Delete old photo
            if ($transaction->foto_nota) {
                Storage::disk('public')->delete($transaction->foto_nota);
            }
            $data['foto_nota'] = $data['foto_nota']->store('nota', 'public');
        }

        $transaction->update($data);

        return $transaction->fresh(['user', 'category', 'approver']);
    }

    /**
     * Approve transaction
     */
    public function approve(Transaction $transaction, User $approver): Transaction
    {
        $transaction->update([
            'status' => 'approved',
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);

        return $transaction->fresh(['user', 'category', 'approver']);
    }

    /**
     * Reject transaction
     */
    public function reject(Transaction $transaction, User $approver, string $reason): Transaction
    {
        $transaction->update([
            'status' => 'rejected',
            'approved_by' => $approver->id,
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);

        return $transaction->fresh(['user', 'category', 'approver']);
    }

    /**
     * Delete transaction
     */
    public function delete(Transaction $transaction): void
    {
        if ($transaction->foto_nota) {
            Storage::disk('public')->delete($transaction->foto_nota);
        }

        $transaction->delete();
    }
}
