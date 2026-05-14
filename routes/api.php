<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\FundRequestController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes — MBG Finance
|--------------------------------------------------------------------------
*/

// ── Auth (public) ──
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// ── Protected routes ──
Route::middleware('auth:sanctum')->group(function () {

    // ── Auth ──
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::put('/profile', [AuthController::class, 'updateProfile']);
        Route::put('/change-password', [AuthController::class, 'changePassword']);
    });

    // ── Dashboard ──
    Route::prefix('dashboard')->group(function () {
        Route::get('/summary', [DashboardController::class, 'summary']);
        Route::get('/cashflow', [DashboardController::class, 'cashflow']);
        Route::get('/categories', [DashboardController::class, 'categories']);
    });

    // ── Transactions ──
    Route::prefix('transactions')->group(function () {
        Route::get('/', [TransactionController::class, 'index']);
        Route::post('/', [TransactionController::class, 'store']);

        // Pending list — admin/kasir only (must be before {id} route)
        Route::get('/pending', [TransactionController::class, 'pending'])
            ->middleware('role:admin,kasir');

        Route::get('/{id}', [TransactionController::class, 'show']);
        Route::put('/{id}', [TransactionController::class, 'update']);

        // Admin only
        Route::delete('/{id}', [TransactionController::class, 'destroy'])
            ->middleware('role:admin');

        // Approve/Reject — admin/kasir only
        Route::put('/{id}/approve', [TransactionController::class, 'approve'])
            ->middleware('role:admin,kasir');
        Route::put('/{id}/reject', [TransactionController::class, 'reject'])
            ->middleware('role:admin,kasir');
    });

    // ── Categories ──
    Route::prefix('categories')->group(function () {
        Route::get('/', [CategoryController::class, 'index']);

        // Admin only
        Route::post('/', [CategoryController::class, 'store'])->middleware('role:admin');
        Route::put('/{id}', [CategoryController::class, 'update'])->middleware('role:admin');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])->middleware('role:admin');
    });

    // ── Members (admin only) ──
    Route::prefix('members')->middleware('role:admin')->group(function () {
        Route::get('/', [MemberController::class, 'index']);
        Route::get('/{id}', [MemberController::class, 'show']);
        Route::post('/', [MemberController::class, 'store']);
        Route::put('/{id}', [MemberController::class, 'update']);
        Route::delete('/{id}', [MemberController::class, 'destroy']);
        Route::get('/{id}/payrolls', [MemberController::class, 'payrolls']);
        Route::get('/{id}/transactions', [MemberController::class, 'transactions']);
    });

    // ── Payroll ──
    Route::prefix('payroll')->group(function () {
        Route::get('/', [PayrollController::class, 'index']);
        Route::get('/{id}', [PayrollController::class, 'show']);
        Route::get('/{id}/download', [PayrollController::class, 'download']);

        // Admin only
        Route::post('/', [PayrollController::class, 'store'])->middleware('role:admin');
        Route::post('/bulk', [PayrollController::class, 'bulk'])->middleware('role:admin');
        Route::put('/{id}', [PayrollController::class, 'update'])->middleware('role:admin');
        Route::put('/{id}/publish', [PayrollController::class, 'publish'])->middleware('role:admin');
        Route::put('/{id}/mark-paid', [PayrollController::class, 'markPaid'])->middleware('role:admin');
        Route::delete('/{id}', [PayrollController::class, 'destroy'])->middleware('role:admin');
    });

    // ── Fund Requests ──
    Route::prefix('fund-requests')->group(function () {
        Route::get('/', [FundRequestController::class, 'index']);
        Route::get('/{id}', [FundRequestController::class, 'show']);
        Route::post('/', [FundRequestController::class, 'store']);
        Route::put('/{id}', [FundRequestController::class, 'update']);
        Route::delete('/{id}', [FundRequestController::class, 'destroy']);

        // Admin only
        Route::put('/{id}/approve', [FundRequestController::class, 'approve'])
            ->middleware('role:admin');
        Route::put('/{id}/reject', [FundRequestController::class, 'reject'])
            ->middleware('role:admin');
    });

    // ── Reports (admin, kasir) ──
    Route::prefix('reports')->middleware('role:admin,kasir')->group(function () {
        Route::get('/summary', [ReportController::class, 'summary']);
        Route::get('/transactions', [ReportController::class, 'transactions']);
        Route::get('/payroll', [ReportController::class, 'payroll']);
        Route::get('/export/pdf', [ReportController::class, 'exportPdf']);
        Route::get('/export/excel', [ReportController::class, 'exportExcel']);
    });

    // ── Notifications ──
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::put('/read-all', [NotificationController::class, 'readAll']);
        Route::put('/{id}/read', [NotificationController::class, 'read']);
        Route::delete('/{id}', [NotificationController::class, 'destroy']);
    });
});
