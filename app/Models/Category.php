<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'icon',
        'color',
        'emoji',    // Flutter: emoji icon shown in dashboard categories
        'gradient', // Flutter: gradient color name (e.g. "blue", "green")
    ];

    // ── Relationships ──
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgetPlans()
    {
        return $this->hasMany(BudgetPlan::class);
    }
}
