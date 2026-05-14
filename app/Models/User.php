<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'avatar',
        'no_rekening',
        'bank_name',
        'jabatan',
        'position',
        'department',
        'join_date',
        'rating',
        'status',
    ];

    /**
     * Appended virtual attributes included in every JSON response.
     * 'position' falls back to 'jabatan' if empty — keeps Flutter's UserModel happy.
     */
    protected $appends = ['position'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'join_date'         => 'date',
        'rating'            => 'float',
        'password'          => 'hashed',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ── Accessor: position (alias jabatan for Flutter compatibility) ──
    public function getPositionAttribute(): ?string
    {
        return $this->attributes['position'] ?? $this->attributes['jabatan'] ?? null;
    }

    // ── Helpers ──
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }

    public function isAnggota(): bool
    {
        return $this->role === 'anggota';
    }

    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    // ── Relationships ──
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function approvedTransactions()
    {
        return $this->hasMany(Transaction::class, 'approved_by');
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class);
    }

    public function generatedPayrolls()
    {
        return $this->hasMany(Payroll::class, 'generated_by');
    }

    public function fundRequests()
    {
        return $this->hasMany(FundRequest::class, 'requester_id');
    }

    public function approvedFundRequests()
    {
        return $this->hasMany(FundRequest::class, 'approved_by');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function budgetPlans()
    {
        return $this->hasMany(BudgetPlan::class, 'created_by');
    }
}
