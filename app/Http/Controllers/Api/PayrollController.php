<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payroll\StorePayrollRequest;
use App\Http\Requests\Payroll\UpdatePayrollRequest;
use App\Http\Requests\Payroll\BulkPayrollRequest;
use App\Models\Payroll;
use App\Services\PayrollService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    protected PayrollService $payrollService;
    protected NotificationService $notificationService;

    public function __construct(PayrollService $payrollService, NotificationService $notificationService)
    {
        $this->payrollService = $payrollService;
        $this->notificationService = $notificationService;
    }

    /**
     * GET /api/payroll
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $filters = $request->only(['periode', 'status', 'user_id']);

        $payrolls = $this->payrollService->getList($request->user(), $filters, $perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data slip gaji berhasil diambil.',
            'data' => $payrolls->items(),
            'meta' => [
                'current_page' => $payrolls->currentPage(),
                'per_page' => $payrolls->perPage(),
                'total' => $payrolls->total(),
                'last_page' => $payrolls->lastPage(),
            ],
        ]);
    }

    /**
     * GET /api/payroll/{id}
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $payroll = Payroll::with(['user:id,name,email,jabatan,no_rekening,bank_name', 'generator:id,name'])->find($id);

        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Slip gaji tidak ditemukan.',
            ], 404);
        }

        // Anggota can only see their own published/paid payrolls
        if ($request->user()->isAnggota()) {
            if ($payroll->user_id !== $request->user()->id || $payroll->status === 'draft') {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses ke slip gaji ini.',
                ], 403);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail slip gaji berhasil diambil.',
            'data' => $payroll,
        ]);
    }

    /**
     * POST /api/payroll
     */
    public function store(StorePayrollRequest $request): JsonResponse
    {
        $payroll = $this->payrollService->generate($request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Slip gaji berhasil dibuat.',
            'data' => $payroll,
        ], 201);
    }

    /**
     * POST /api/payroll/bulk
     */
    public function bulk(BulkPayrollRequest $request): JsonResponse
    {
        $payrolls = $this->payrollService->bulkGenerate($request->validated(), $request->user());

        return response()->json([
            'success' => true,
            'message' => 'Slip gaji untuk ' . count($payrolls) . ' anggota berhasil dibuat.',
            'data' => [
                'count' => count($payrolls),
                'periode' => $request->periode,
            ],
        ], 201);
    }

    /**
     * PUT /api/payroll/{id}
     */
    public function update(UpdatePayrollRequest $request, int $id): JsonResponse
    {
        $payroll = Payroll::find($id);

        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Slip gaji tidak ditemukan.',
            ], 404);
        }

        if ($payroll->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya slip gaji berstatus draft yang bisa diedit.',
            ], 422);
        }

        $payroll = $this->payrollService->update($payroll, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Slip gaji berhasil diperbarui.',
            'data' => $payroll,
        ]);
    }

    /**
     * PUT /api/payroll/{id}/publish
     */
    public function publish(Request $request, int $id): JsonResponse
    {
        $payroll = Payroll::find($id);

        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Slip gaji tidak ditemukan.',
            ], 404);
        }

        if ($payroll->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya slip gaji berstatus draft yang bisa dipublish.',
            ], 422);
        }

        $payroll = $this->payrollService->publish($payroll);

        // Notify the member
        $this->notificationService->notifyWithWA(
            $payroll->user,
            'Slip Gaji Tersedia',
            "Slip gaji periode {$payroll->periode} sudah tersedia. Gaji bersih: Rp " . number_format($payroll->gaji_bersih, 0, ',', '.'),
            'payroll',
            ['payroll_id' => $payroll->id]
        );

        return response()->json([
            'success' => true,
            'message' => 'Slip gaji berhasil dipublish.',
            'data' => $payroll,
        ]);
    }

    /**
     * PUT /api/payroll/{id}/mark-paid
     */
    public function markPaid(int $id): JsonResponse
    {
        $payroll = Payroll::find($id);

        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Slip gaji tidak ditemukan.',
            ], 404);
        }

        if ($payroll->status === 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Slip gaji draft tidak bisa ditandai sudah dibayar. Publish terlebih dahulu.',
            ], 422);
        }

        $payroll = $this->payrollService->markPaid($payroll);

        return response()->json([
            'success' => true,
            'message' => 'Slip gaji berhasil ditandai sudah dibayar.',
            'data' => $payroll,
        ]);
    }

    /**
     * DELETE /api/payroll/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        $payroll = Payroll::find($id);

        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Slip gaji tidak ditemukan.',
            ], 404);
        }

        if ($payroll->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya slip gaji berstatus draft yang bisa dihapus.',
            ], 422);
        }

        $payroll->delete();

        return response()->json([
            'success' => true,
            'message' => 'Slip gaji berhasil dihapus.',
        ]);
    }

    /**
     * GET /api/payroll/{id}/download
     */
    public function download(Request $request, int $id)
    {
        $payroll = Payroll::with(['user', 'generator'])->find($id);

        if (!$payroll) {
            return response()->json([
                'success' => false,
                'message' => 'Slip gaji tidak ditemukan.',
            ], 404);
        }

        // Anggota can only download their own
        if ($request->user()->isAnggota() && $payroll->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke slip gaji ini.',
            ], 403);
        }

        $pdf = $this->payrollService->generatePdf($payroll);
        $filename = "slip-gaji-{$payroll->user->name}-{$payroll->periode}.pdf";

        return $pdf->download($filename);
    }
}
