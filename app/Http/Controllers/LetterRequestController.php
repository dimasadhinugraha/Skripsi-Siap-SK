<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use App\Models\LetterType;
use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Notifications\NewLetterRequestNotification;
use App\Services\PdfService;

class LetterRequestController extends Controller
{
    /**
     * Konstanta untuk double submission prevention
     */
    private const SUBMISSION_DELAY_SECONDS = 5;
    private const ITEMS_PER_PAGE = 10;

    /**
     * Tampilkan daftar pengajuan surat milik user yang sedang login
     */
    public function index()
    {
        $requests = auth()->user()
            ->letterRequests()
            ->with(['letterType', 'subject'])
            ->latest()
            ->paginate(self::ITEMS_PER_PAGE);

        $isMobile = preg_match('/(android|iphone|ipad|mobile)/i', request()->header('User-Agent'));

        return view('letter-requests.index', compact('requests', 'isMobile'));
    }

    /**
     * Tampilkan form untuk membuat pengajuan surat baru
     */
    public function create()
    {
        // Generate token unik untuk mencegah double submission
        session(['letter_submission_token' => Str::random(40)]);

        $letterTypes = LetterType::active()->get();
        $familyMembers = auth()->user()->approvedFamilyMembers()->get();

        return view('letter-requests.create', compact('letterTypes', 'familyMembers'));
    }

    /**
     * Simpan pengajuan surat baru ke database
     */
    public function store(Request $request)
    {
        // Cegah double submission
        if ($this->isDoubleSubmission($request)) {
            return back()->with('error', 'Permintaan sudah diproses. Mohon tunggu beberapa saat sebelum mengajukan surat baru.');
        }

        // Validasi input dasar
        $validated = $request->validate([
            'letter_type_name' => 'required|exists:letter_types,name',
            'subject_type' => 'required|in:self,family_member',
            'subject_id' => 'nullable|integer',
            'form_data' => 'required|array',
        ]);

        // Validasi subject untuk family member
        if (!$this->validateFamilyMemberSubject($request)) {
            return back()->withErrors(['subject_id' => 'Anggota keluarga tidak valid atau belum disetujui.']);
        }

        // Validasi field wajib sesuai jenis surat
        $letterType = LetterType::where('name', $request->letter_type_name)->firstOrFail();
        $this->validateRequiredFields($request, $letterType);

        // Buat pengajuan surat
        $letterRequest = $this->createLetterRequest($request, $letterType);

        // Kirim notifikasi ke RT/RW
        $this->sendNotificationsToOfficials($letterRequest);

        // Clear submission tracking
        session()->forget(['letter_submission_token', 'last_letter_submission_time']);

        return redirect()
            ->route('letter-requests.show', $letterRequest)
            ->with('success', 'Pengajuan surat berhasil dibuat dan menunggu persetujuan RT.');
    }

    /**
     * Cek apakah ini double submission
     */
    private function isDoubleSubmission(Request $request): bool
    {
        $submissionToken = $request->input('submission_token');
        $sessionToken = session('letter_submission_token');

        if (!$submissionToken || !$sessionToken || $submissionToken !== $sessionToken) {
            return false;
        }

        $lastSubmissionTime = session('last_letter_submission_time');

        if ($lastSubmissionTime && (time() - $lastSubmissionTime) < self::SUBMISSION_DELAY_SECONDS) {
            return true;
        }

        // Tandai token sudah digunakan
        session(['last_letter_submission_time' => time()]);
        return false;
    }

    /**
     * Validasi subject family member
     */
    private function validateFamilyMemberSubject(Request $request): bool
    {
        if ($request->subject_type !== 'family_member') {
            return true;
        }

        if (!$request->subject_id) {
            return false;
        }

        $familyMember = auth()->user()
            ->approvedFamilyMembers()
            ->find($request->subject_id);

        return $familyMember !== null;
    }

    /**
     * Validasi field yang wajib diisi sesuai jenis surat
     */
    private function validateRequiredFields(Request $request, LetterType $letterType): void
    {
        if (!$letterType->required_fields) {
            return;
        }

        foreach ($letterType->required_fields as $field => $type) {
            $request->validate([
                "form_data.{$field}" => 'required'
            ]);
        }
    }

    /**
     * Buat pengajuan surat baru
     */
    private function createLetterRequest(Request $request, LetterType $letterType): LetterRequest
    {
        $requestNumber = $this->generateRequestNumber();
        $subjectNik = null;

        if ($request->subject_type === 'family_member') {
            $member = FamilyMember::find($request->subject_id);
            $subjectNik = $member ? $member->nik : null;
        }

        // Get RT and RW codes from user's biodata
        $user = auth()->user();
        $rtCode = $user->biodata?->rt_code ?? null;
        $rwCode = $user->biodata?->rw_code ?? null;

        return LetterRequest::create([
            'request_number' => $requestNumber,
            'user_email' => $user->email,
            'rt_code' => $rtCode,
            'rw_code' => $rwCode,
            'subject_type' => $request->subject_type,
            'subject_nik' => $subjectNik,
            'letter_type_name' => $letterType->name,
            'form_data' => $request->form_data,
            'status' => 'pending_rt',
        ]);
    }

    /**
     * Generate nomor pengajuan unik
     */
    private function generateRequestNumber(): string
    {
        $todayCount = LetterRequest::whereDate('created_at', today())->count() + 1;
        $paddedNumber = str_pad($todayCount, 4, '0', STR_PAD_LEFT);

        return 'REQ-' . date('Ymd') . '-' . $paddedNumber;
    }

    /**
     * Kirim notifikasi ke RT dan RW yang bersangkutan
     */
    private function sendNotificationsToOfficials(LetterRequest $letterRequest): void
    {
        try {
            $user = auth()->user();

            if (!$user->biodata) {
                \Log::warning('User tidak memiliki biodata', ['user_email' => $user->email]);
                return;
            }

            $officials = $this->getResponsibleOfficials($user);

            // Kirim notifikasi via Email & Database
            $this->sendEmailAndDatabaseNotifications($officials, $letterRequest);

            // Coba kirim WhatsApp (opsional)
            $this->sendWhatsAppNotifications($officials, $letterRequest);

        } catch (\Throwable $e) {
            \Log::warning('Gagal mengirim notifikasi pengajuan surat', [
                'error' => $e->getMessage(),
                'letter_request_number' => $letterRequest->request_number
            ]);
        }
    }

    /**
     * Dapatkan RT dan RW yang bertanggung jawab untuk user
     */
    private function getResponsibleOfficials(User $user): \Illuminate\Support\Collection
    {
        $officials = collect();
        $biodata = $user->biodata;

        // Cari RT
        if ($biodata->rt_code) {
            $rtOfficial = \App\Models\RtRwOfficial::find($biodata->rt_code);
            if ($rtOfficial?->user && $rtOfficial->user->role === 'rt') {
                $officials->push($rtOfficial->user);
                \Log::info('RT ditemukan', ['rt_name' => $rtOfficial->user->name]);
            }
        }

        // Cari RW
        if ($biodata->rw_code) {
            $rwOfficial = \App\Models\RtRwOfficial::find($biodata->rw_code);
            if ($rwOfficial?->user && $rwOfficial->user->role === 'rw' && !$officials->contains('email', $rwOfficial->user->email)) {
                $officials->push($rwOfficial->user);
                \Log::info('RW ditemukan', ['rw_name' => $rwOfficial->user->name]);
            }
        }

        return $officials;
    }

    /**
     * Kirim notifikasi Email dan Database
     */
    private function sendEmailAndDatabaseNotifications(\Illuminate\Support\Collection $officials, LetterRequest $letterRequest): void
    {
        foreach ($officials as $official) {
            try {
                $official->notify(new NewLetterRequestNotification($letterRequest));
                \Log::info('Notifikasi terkirim', ['to' => $official->name]);
            } catch (\Exception $e) {
                \Log::error('Gagal mengirim notifikasi', [
                    'to' => $official->name,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Kirim notifikasi WhatsApp (opsional)
     */
    private function sendWhatsAppNotifications(\Illuminate\Support\Collection $officials, LetterRequest $letterRequest): void
    {
        try {
            if (!class_exists(\App\Services\WhatsAppService::class)) {
                return;
            }

            $whatsapp = app(\App\Services\WhatsAppService::class);

            if (!$whatsapp->isConfigured()) {
                return;
            }

            foreach ($officials as $official) {
                if ($official->biodata?->phone) {
                    $whatsapp->sendNewLetterNotification($official, $letterRequest);
                }
            }
        } catch (\Exception $e) {
            \Log::warning('WhatsApp notification gagal', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Tampilkan detail pengajuan surat
     */
    public function show(LetterRequest $letterRequest)
    {
        $this->authorize('view', $letterRequest);

        $letterRequest->load(['letterType', 'approvals.approver', 'subject']);

        return view('letter-requests.show', compact('letterRequest'));
    }

    /**
     * Download PDF surat yang sudah disetujui
     */
    public function download(LetterRequest $letterRequest)
    {
        // Cek apakah user berhak download surat ini
        if (!$this->canDownloadLetter($letterRequest)) {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh surat ini.');
        }

        // Pastikan surat sudah disetujui
        if (!$letterRequest->isApproved()) {
            abort(403, 'Surat belum disetujui dan tidak dapat didownload. Status: ' . $letterRequest->status);
        }

        // Generate PDF on-demand
        $pdfService = new PdfService();
        $pdfBinary = $pdfService->generateLetterPdfBinary($letterRequest);

        $filename = 'Surat_' . $letterRequest->request_number . '.pdf';

        return response()->streamDownload(
            fn() => print ($pdfBinary),
            $filename,
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * Download PDF surat via Signed URL (untuk Mobile App)
     */
    public function downloadSigned(LetterRequest $letterRequest)
    {
        // Karena ini menggunakan signed route, kita asumsikan request valid dari app kita.
        // Namun tetap pastikan surat sudah disetujui.
        if (!$letterRequest->isApproved()) {
            abort(403, 'Surat belum disetujui.');
        }

        // Generate PDF on-demand
        $pdfService = new PdfService();
        $pdfBinary = $pdfService->generateLetterPdfBinary($letterRequest);

        $filename = 'Surat_' . $letterRequest->request_number . '.pdf';

        return response()->streamDownload(
            fn() => print ($pdfBinary),
            $filename,
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * Cek apakah user boleh download surat
     */
    private function canDownloadLetter(LetterRequest $letterRequest): bool
    {
        $currentUser = auth()->user();

        // Pemilik surat bisa download
        if ($letterRequest->user_email == $currentUser->email) {
            return true;
        }

        // Admin, RT, RW, Kades bisa download semua surat
        if (in_array($currentUser->role, ['admin', 'rt', 'rw', 'kades'])) {
            return true;
        }

        // Log unauthorized access attempt
        \Log::warning('Unauthorized letter download attempt', [
            'request_number' => $letterRequest->request_number,
            'letter_user_email' => $letterRequest->user_email,
            'current_user_email' => $currentUser->email,
        ]);

        return false;
    }
}
