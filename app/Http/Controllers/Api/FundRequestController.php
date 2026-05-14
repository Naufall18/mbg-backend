<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FundRequest\StoreFundRequestRequest;
use App\Http\Requests\FundRequest\UpdateFundRequestRequest;
use App\Models\FundRequest;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FundRequestController extends Controller
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * GET /api/fund-requests
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $query = FundRequest::with(['requester:id,name,email', 'approver:id,name']);

        if ($request->user()->isAnggota()) {
            $query->where('requester_id', $request->user()->id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $fundRequests = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Data pengajuan dana berhasil diambil.',
            'data' => $fundRequests->items(),
            'meta' => [
                'current_page' => $fundRequests->currentPage(),
                'per_page' => $fundRequests->perPage(),
                'total' => $fundRequests->total(),
                'last_page' => $fundRequests->lastPage(),
            ],
        ]);
    }

    /**
     * GET /api/fund-requests/{id}
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $fundRequest = FundRequest::with(['requester:id,name,email', 'approver:id,name'])->find($id);

        if (!$fundRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan dana tidak ditemukan.',
            ], 404);
        }

        if ($request->user()->isAnggota() && $fundRequest->requester_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke pengajuan ini.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail pengajuan dana berhasil diambil.',
            'data' => $fundRequest,
        ]);
    }

    /**
     * POST /api/fund-requests
     */
    public function store(StoreFundRequestRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['requester_id'] = $request->user()->id;
        $data['status'] = 'pending';

        if (isset($data['lampiran']) && $request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('lampiran', 'public');
        }

        $fundRequest = FundRequest::create($data);

        // Notify admins
        $this->notificationService->notifyAdmins(
            'Pengajuan Dana Baru',
            "{$request->user()->name} mengajukan dana {$data['jenis']} sebesar Rp " . number_format($data['amount'], 0, ',', '.'),
            'fund_request',
            ['fund_request_id' => $fundRequest->id]
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan dana berhasil dibuat.',
            'data' => $fundRequest->load('requester:id,name,email'),
        ], 201);
    }

    /**
     * PUT /api/fund-requests/{id}
     */
    public function update(UpdateFundRequestRequest $request, int $id): JsonResponse
    {
        $fundRequest = FundRequest::find($id);

        if (!$fundRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan dana tidak ditemukan.',
            ], 404);
        }

        if ($fundRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan berstatus pending yang bisa diedit.',
            ], 422);
        }

        if ($fundRequest->requester_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya bisa mengedit pengajuan milik sendiri.',
            ], 403);
        }

        $data = $request->validated();

        if (isset($data['lampiran']) && $request->hasFile('lampiran')) {
            if ($fundRequest->lampiran) {
                Storage::disk('public')->delete($fundRequest->lampiran);
            }
            $data['lampiran'] = $request->file('lampiran')->store('lampiran', 'public');
        }

        $fundRequest->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan dana berhasil diperbarui.',
            'data' => $fundRequest->fresh(['requester:id,name,email', 'approver:id,name']),
        ]);
    }

    /**
     * DELETE /api/fund-requests/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $fundRequest = FundRequest::find($id);

        if (!$fundRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan dana tidak ditemukan.',
            ], 404);
        }

        if ($fundRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan berstatus pending yang bisa dibatalkan.',
            ], 422);
        }

        if ($fundRequest->requester_id !== $request->user()->id && !$request->user()->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda hanya bisa membatalkan pengajuan milik sendiri.',
            ], 403);
        }

        if ($fundRequest->lampiran) {
            Storage::disk('public')->delete($fundRequest->lampiran);
        }

        $fundRequest->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan dana berhasil dibatalkan.',
        ]);
    }

    /**
     * PUT /api/fund-requests/{id}/approve
     */
    public function approve(Request $request, int $id): JsonResponse
    {
        $fundRequest = FundRequest::find($id);

        if (!$fundRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan dana tidak ditemukan.',
            ], 404);
        }

        if ($fundRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan berstatus pending yang bisa disetujui.',
            ], 422);
        }

        $fundRequest->update([
            'status' => 'approved',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        $fundRequest->load('requester');

        // Notify
        $this->notificationService->notifyWithWA(
            $fundRequest->requester,
            'Pengajuan Dana Disetujui',
            "Pengajuan dana {$fundRequest->jenis} sebesar Rp " . number_format($fundRequest->amount, 0, ',', '.') . " telah disetujui.",
            'fund_request',
            ['fund_request_id' => $fundRequest->id]
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan dana berhasil disetujui.',
            'data' => $fundRequest->load(['requester:id,name,email', 'approver:id,name']),
        ]);
    }

    /**
     * PUT /api/fund-requests/{id}/reject
     */
    public function reject(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $fundRequest = FundRequest::find($id);

        if (!$fundRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan dana tidak ditemukan.',
            ], 404);
        }

        if ($fundRequest->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pengajuan berstatus pending yang bisa ditolak.',
            ], 422);
        }

        $fundRequest->update([
            'status' => 'rejected',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        $fundRequest->load('requester');

        // Notify
        $this->notificationService->notifyWithWA(
            $fundRequest->requester,
            'Pengajuan Dana Ditolak',
            "Pengajuan dana {$fundRequest->jenis} ditolak. Alasan: {$request->rejection_reason}",
            'fund_request',
            ['fund_request_id' => $fundRequest->id]
        );

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan dana berhasil ditolak.',
            'data' => $fundRequest->load(['requester:id,name,email', 'approver:id,name']),
        ]);
    }
}
