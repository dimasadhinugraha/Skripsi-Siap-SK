<?php

/**
 * ============================================================================
 * WEB ROUTES - SIAP SK Desa Ciasmara
 * ============================================================================
 * 
 * Struktur routing:
 * 1. Public Routes (Guest)
 * 2. Authentication Required Routes
 * 3. Verified User Routes (Letter Requests, Family Members, Chat)
 * 4. RT/RW/Kades Routes (Approvals)
 * 5. Admin Routes (Management)
 */

use App\Http\Controllers\{
    ProfileController,
    VerificationController,
    LetterRequestController,
    ApprovalController,
    NewsController,
    DashboardController,
    QrVerificationController,
    WelcomeController,
    FamilyMemberController,
    ChatController,
    FileController,
    NotificationController
};

use App\Http\Controllers\Admin\{
    UserVerificationController,
    UserManagementController,
    NewsManagementController,
    FamilyMemberApprovalController,
    RtRwManagementController,
    LetterRequestManagementController,
    TransferManagementController
};

use App\Http\Controllers\{FaqController, TransferRequestController};
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Guest dapat akses)
|--------------------------------------------------------------------------
*/

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Berita (Public)
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show');

// Email Verification Helper Pages
Route::prefix('verify-email')->name('verify.email')->group(function () {
    Route::get('/', [VerificationController::class, 'showVerifyEmailForm']);
    Route::post('/send', [VerificationController::class, 'sendVerificationEmail'])->name('.send');
});

Route::get('/verification-notice', [VerificationController::class, 'notice'])->name('verification.notice');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES (Harus login)
|--------------------------------------------------------------------------
*/

// Signed Routes for Mobile App Downloads (Bypass Authentication with Signature)
Route::get('/public-download/letters/{letterRequest}', [LetterRequestController::class, 'downloadSigned'])
    ->name('letter-requests.download-signed')
    ->middleware('signed');

Route::middleware('auth')->group(function () {

    // Profile Management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
        Route::post('/upload-photo', [ProfileController::class, 'uploadPhoto'])->name('upload-photo');
        Route::delete('/delete-photo', [ProfileController::class, 'deletePhoto'])->name('delete-photo');
    });

    // Protected File Access (dengan authorization check)
    Route::prefix('files')->name('files.')->group(function () {
        Route::get('/ktp', [FileController::class, 'serveKtp'])->name('ktp');
        Route::get('/kk', [FileController::class, 'serveKk'])->name('kk');
        Route::get('/family-document', [FileController::class, 'serveFamilyDocument'])->name('family-document');
        Route::get('/transfer-document', [FileController::class, 'serveTransferDocument'])->name('transfer-document');
        Route::get('/profile-photo', [FileController::class, 'serveProfilePhoto'])->name('profile-photo');
    });

    // Notifications Management
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');

        // Single Read from AJAX
        Route::post('/{id}/read', function ($id) {
            $notification = auth()->user()->notifications()->find($id);
            if ($notification) {
                $notification->markAsRead();
            }
            return response()->json(['success' => true]);
        })->name('read');
    });
});

/*
|--------------------------------------------------------------------------
| VERIFIED USER ROUTES (Harus login + email terverifikasi)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard (accessible by all verified users, even not approved)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/finish-onboarding', [DashboardController::class, 'finishOnboarding'])->name('onboarding.finish');

    // FAQ (accessible without approval)
    Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
});

/*
|--------------------------------------------------------------------------
| APPROVED USER ROUTES (Harus login + verified + approved oleh admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'approved'])->group(function () {

    // Pengajuan Surat
    Route::resource('letter-requests', LetterRequestController::class)
        ->except(['edit', 'update', 'destroy']);
    Route::get('/letter-requests/{letterRequest}/download', [LetterRequestController::class, 'download'])
        ->name('letter-requests.download');

    // Manajemen Anggota Keluarga
    Route::resource('family-members', FamilyMemberController::class)
        ->except(['edit', 'update']);

    // Perpindahan Anggota Keluarga
    Route::prefix('family-members/{familyMember}/transfer-requests')->name('transfer-requests.')->group(function () {
        Route::get('/create', [TransferRequestController::class, 'create'])->name('create');
        Route::post('/', [TransferRequestController::class, 'store'])->name('store');
    });
    Route::resource('transfer-requests', TransferRequestController::class)
        ->only(['index', 'show']);

    // Chat/Obrolan
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::get('/unread-count', [ChatController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/create', [ChatController::class, 'create'])->name('create');
        Route::post('/', [ChatController::class, 'store'])->name('store');
        Route::get('/with/{user}', [ChatController::class, 'getChatWithUser'])->name('with');
        Route::get('/start-private/{user}', [ChatController::class, 'startPrivateChat'])->name('start-private');
        Route::post('/send', [ChatController::class, 'sendMessage'])->name('send');

        Route::prefix('{chat}')->group(function () {
            Route::get('/', [ChatController::class, 'show'])->name('show');
            Route::get('/messages', [ChatController::class, 'getMessages'])->name('get-messages');
            Route::get('/read-status', [ChatController::class, 'getReadStatus'])->name('read-status');
            Route::post('/message', [ChatController::class, 'sendMessage'])->name('send-message');
            Route::post('/add-participant', [ChatController::class, 'addParticipant'])->name('add-participant');
            Route::delete('/remove-participant', [ChatController::class, 'removeParticipant'])->name('remove-participant');
            Route::post('/leave', [ChatController::class, 'leaveChat'])->name('leave');
        });

        Route::get('/download/{message}', [ChatController::class, 'downloadFile'])->name('download-file');
    });
});

/*
|--------------------------------------------------------------------------
| RT/RW/KADES ROUTES (Approval & Persetujuan)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'role:rt,rw,kades'])
    ->prefix('approvals')
    ->name('approvals.')
    ->group(function () {
        Route::get('/', [ApprovalController::class, 'index'])->name('index');
        Route::get('/history', [ApprovalController::class, 'history'])->name('history');
        Route::get('/{letterRequest}', [ApprovalController::class, 'show'])->name('show');
        Route::patch('/{letterRequest}/approve', [ApprovalController::class, 'approve'])->name('approve');
        Route::patch('/{letterRequest}/reject', [ApprovalController::class, 'reject'])->name('reject');
    });

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Management & Administration)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // User Verification (Verifikasi akun user baru)
        Route::prefix('user-verification')->name('user-verification.')->group(function () {
            Route::get('/', [UserVerificationController::class, 'index'])->name('index');
            Route::get('/{user}', [UserVerificationController::class, 'show'])->name('show');
            Route::patch('/{user}/verify', [UserVerificationController::class, 'verify'])->name('verify');
            Route::delete('/{user}/reject', [UserVerificationController::class, 'reject'])->name('reject');
        });

        // User Management (CRUD users)
        Route::resource('users', UserManagementController::class);
        Route::post('users/{user}/toggle-verification', [UserManagementController::class, 'toggleVerification'])
            ->name('users.toggle-verification');
        Route::post('users/{user}/toggle-approval', [UserManagementController::class, 'toggleApproval'])
            ->name('users.toggle-approval');

        // News Management (CRUD berita)
        Route::resource('news', NewsManagementController::class);

        // RT/RW Management (CRUD pejabat RT/RW)
        Route::resource('rt-rw', RtRwManagementController::class)
            ->parameters(['rt-rw' => 'id']);

        // Letter Requests Management (Monitor semua pengajuan surat)
        Route::prefix('letter-requests')->name('letter-requests.')->group(function () {
            Route::get('/', [LetterRequestManagementController::class, 'index'])->name('index');
            Route::get('/{letterRequest}', [LetterRequestManagementController::class, 'show'])->name('show');
        });

        // Family Member Approvals (Persetujuan anggota keluarga)
        Route::prefix('family-member-approvals')->name('family-member-approvals.')->group(function () {
            Route::get('/', [FamilyMemberApprovalController::class, 'index'])->name('index');
            Route::get('/{familyMember}', [FamilyMemberApprovalController::class, 'show'])->name('show');
            Route::patch('/{familyMember}/approve', [FamilyMemberApprovalController::class, 'approve'])->name('approve');
            Route::patch('/{familyMember}/reject', [FamilyMemberApprovalController::class, 'reject'])->name('reject');
            Route::post('/bulk-approve', [FamilyMemberApprovalController::class, 'bulkApprove'])->name('bulk-approve');
            Route::get('/{familyMember}/download-document', [FamilyMemberApprovalController::class, 'downloadDocument'])
                ->name('download-document');
        });

        // Transfer Requests Management (Persetujuan perpindahan)
        Route::prefix('transfer-requests')->name('transfer-requests.')->group(function () {
            Route::get('/', [TransferManagementController::class, 'index'])->name('index');
            Route::get('/{transferRequest}', [TransferManagementController::class, 'show'])->name('show');
            Route::patch('/{transferRequest}/approve', [TransferManagementController::class, 'approve'])->name('approve');
            Route::patch('/{transferRequest}/reject', [TransferManagementController::class, 'reject'])->name('reject');
        });
    });

/*
|--------------------------------------------------------------------------
| DEVELOPMENT/TESTING ROUTES (Hanya untuk development)
|--------------------------------------------------------------------------
*/

// Test PDF Generation
Route::get('/test-pdf/{id}', function ($id) {
    $letterRequest = \App\Models\LetterRequest::findOrFail($id);

    if (!$letterRequest->isApproved()) {
        abort(404, 'PDF belum tersedia (surat belum disetujui)');
    }

    $pdfService = new \App\Services\PdfService();
    $pdfBinary = $pdfService->generateLetterPdfBinary($letterRequest);

    return response()->streamDownload(
        fn() => print ($pdfBinary),
        'Surat_' . $letterRequest->request_number . '.pdf',
        ['Content-Type' => 'application/pdf']
    );
})->name('test.pdf')->middleware('auth');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES (Login, Register, Password Reset, dll)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
