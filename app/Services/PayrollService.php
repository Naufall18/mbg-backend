<?php

namespace App\Services;

use App\Models\Payroll;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class PayrollService
{
    /**
     * Generate payroll for a single user
     */
    public function generate(array $data, User $generator): Payroll
    {
        $payroll = new Payroll($data);
        $payroll->generated_by = $generator->id;
        $payroll->calculateTotals();
        $payroll->save();

        return $payroll->load('user', 'generator');
    }

    /**
     * Bulk generate payroll for all active anggota
     */
    public function bulkGenerate(array $baseData, User $generator): array
    {
        $anggota = User::where('role', 'anggota')
                       ->where('status', 'aktif')
                       ->get();

        $payrolls = [];

        foreach ($anggota as $member) {
            $data = array_merge($baseData, ['user_id' => $member->id]);
            $payroll = new Payroll($data);
            $payroll->generated_by = $generator->id;
            $payroll->calculateTotals();
            $payroll->save();
            $payrolls[] = $payroll;
        }

        return $payrolls;
    }

    /**
     * Update payroll (only if draft)
     */
    public function update(Payroll $payroll, array $data): Payroll
    {
        $payroll->fill($data);
        $payroll->calculateTotals();
        $payroll->save();

        return $payroll->fresh(['user', 'generator']);
    }

    /**
     * Publish payroll (make visible to anggota)
     */
    public function publish(Payroll $payroll): Payroll
    {
        $payroll->update(['status' => 'published']);

        return $payroll->fresh(['user', 'generator']);
    }

    /**
     * Mark payroll as paid
     */
    public function markPaid(Payroll $payroll): Payroll
    {
        $payroll->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return $payroll->fresh(['user', 'generator']);
    }

    /**
     * Generate PDF slip gaji
     */
    public function generatePdf(Payroll $payroll)
    {
        $payroll->load('user', 'generator');

        $data = [
            'payroll' => $payroll,
            'user' => $payroll->user,
            'company' => [
                'name' => 'MBG Finance',
                'subtitle' => 'Program Makan Bergizi Gratis',
                'address' => 'Indonesia',
            ],
        ];

        $pdf = Pdf::loadView('pdf.slip-gaji', $data);
        $pdf->setPaper('A4', 'portrait');

        return $pdf;
    }

    /**
     * Get payroll list with filters
     */
    public function getList(User $user, array $filters = [], int $perPage = 15)
    {
        $query = Payroll::with(['user:id,name,email,jabatan,no_rekening,bank_name', 'generator:id,name']);

        // Role-based filtering
        if ($user->isAnggota()) {
            $query->where('user_id', $user->id)
                  ->where('status', '!=', 'draft'); // anggota can't see drafts
        }

        if (!empty($filters['periode'])) {
            $query->periode($filters['periode']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        return $query->orderBy('periode', 'desc')
                      ->orderBy('created_at', 'desc')
                      ->paginate($perPage);
    }
}
