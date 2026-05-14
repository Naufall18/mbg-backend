<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'periode',
        'gaji_pokok',
        'tunjangan_makan',
        'tunjangan_transport',
        'tunjangan_kesehatan',
        'lembur',
        'lembur_jam',
        'bonus',
        'potongan_bpjs',
        'potongan_pph',
        'potongan_lain',
        'total_pendapatan',
        'total_potongan',
        'gaji_bersih',
        'status',
        'paid_at',
        'notes',
        'generated_by',
    ];

    protected $casts = [
        'gaji_pokok' => 'decimal:2',
        'tunjangan_makan' => 'decimal:2',
        'tunjangan_transport' => 'decimal:2',
        'tunjangan_kesehatan' => 'decimal:2',
        'lembur' => 'decimal:2',
        'bonus' => 'decimal:2',
        'potongan_bpjs' => 'decimal:2',
        'potongan_pph' => 'decimal:2',
        'potongan_lain' => 'decimal:2',
        'total_pendapatan' => 'decimal:2',
        'total_potongan' => 'decimal:2',
        'gaji_bersih' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    /**
     * Aliases appended to every JSON response for Flutter mobile compatibility.
     * Maps Indonesian DB column names → English field names used in Flutter's PayrollModel.
     */
    protected $appends = [
        'period',       // alias of 'periode'
        'gaji_net',     // alias of 'gaji_bersih'
        'tunj_makan',   // alias of 'tunjangan_makan'
        'tunj_transport',  // alias of 'tunjangan_transport'
        'tunj_kesehatan',  // alias of 'tunjangan_kesehatan'
        'bpjs',         // alias of 'potongan_bpjs'
        'pph21',        // alias of 'potongan_pph'
    ];

    // ── Alias Accessors for Flutter ──
    public function getPeriodAttribute(): ?string      { return $this->periode; }
    public function getGajiNetAttribute(): mixed       { return $this->gaji_bersih; }
    public function getTunjMakanAttribute(): mixed     { return $this->tunjangan_makan; }
    public function getTunjTransportAttribute(): mixed { return $this->tunjangan_transport; }
    public function getTunjKesehatanAttribute(): mixed { return $this->tunjangan_kesehatan; }
    public function getBpjsAttribute(): mixed          { return $this->potongan_bpjs; }
    public function getPph21Attribute(): mixed         { return $this->potongan_pph; }

    // ── Auto-compute totals ──
    public function calculateTotals(): void
    {
        $this->total_pendapatan = $this->gaji_pokok
            + $this->tunjangan_makan
            + $this->tunjangan_transport
            + $this->tunjangan_kesehatan
            + $this->lembur
            + $this->bonus;

        $this->total_potongan = $this->potongan_bpjs
            + $this->potongan_pph
            + $this->potongan_lain;

        $this->gaji_bersih = $this->total_pendapatan - $this->total_potongan;
    }

    // ── Relationships ──
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    // ── Scopes ──
    public function scopePeriode($query, $periode)
    {
        return $query->where('periode', $periode);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
