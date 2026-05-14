<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'type',
        'amount',
        'description',
        'foto_nota',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'transaction_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'approved_at' => 'datetime',
        'transaction_date' => 'date',
    ];

    // ── Relationships ──
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ── Scopes ──
    public function scopePending($query)
    {
        return $query->where('transactions.status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('transactions.status', 'approved');
    }

    public function scopePemasukan($query)
    {
        return $query->where('transactions.type', 'pemasukan');
    }

    public function scopePengeluaran($query)
    {
        return $query->where('transactions.type', 'pengeluaran');
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }
}
