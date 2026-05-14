<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_id',
        'jenis',
        'amount',
        'alasan',
        'tanggal_dibutuhkan',
        'lampiran',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'tanggal_dibutuhkan' => 'date',
        'approved_at' => 'datetime',
    ];

    // ── Relationships ──
    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // ── Scopes ──
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
