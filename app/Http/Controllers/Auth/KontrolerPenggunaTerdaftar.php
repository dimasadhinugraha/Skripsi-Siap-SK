<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Kontroler;
use App\Models\User;
use App\Models\Biodata;
use App\Models\FamilyMember;
use App\Models\RtRwOfficial;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class KontrolerPenggunaTerdaftar extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Generate unique submission token for this form
        session(['register_submission_token' => \Illuminate\Support\Str::random(40)]);
        
        // RT/RW options must come from rt_rw_officials table
        $rtUsers = RtRwOfficial::where('type', 'rt')
            ->orderBy('number')
            ->get()
            ->map(fn ($official) => [
                'number' => $official->number,
                'name' => $official->name
            ]);

        $rwUsers = RtRwOfficial::where('type', 'rw')
            ->orderBy('number')
            ->get()
            ->map(fn ($official) => [
                'number' => $official->number,
                'name' => $official->name
            ]);
        
        return view('auth.register', compact('rtUsers', 'rwUsers'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Prevent double submission using session token
        $submissionToken = $request->input('submission_token');
        $sessionToken = session('register_submission_token');
        
        if ($submissionToken && $sessionToken && $submissionToken === $sessionToken) {
            // Check if the same token was used recently (within last 10 seconds)
            $lastSubmissionTime = session('last_register_submission_time');
            if ($lastSubmissionTime && (time() - $lastSubmissionTime) < 10) {
                return back()
                    ->withInput($request->except(['password', 'password_confirmation', 'ktp_photo', 'kk_photo']))
                    ->with('error', 'Permintaan pendaftaran sedang diproses. Mohon tunggu beberapa saat.');
            }
            
            // Mark this token as used
            session(['last_register_submission_time' => time()]);
        }
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'size:16', 'unique:users,nik', 'regex:/^[0-9]{16}$/'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'gender' => ['required', 'in:L,P'],
            'agama' => ['required', 'string', 'in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu'],
            'birth_date' => ['required', 'date', 'before:today'],
            'address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:15'],
            'kk_number' => ['required', 'string', 'size:16'],
            'rt' => ['required', 'integer', 'min:1'],
            'rw' => ['required', 'integer', 'min:1'],
            'ktp_photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
            'kk_photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
        ]);

        // Handle file uploads - convert to WebP and store in private storage for security
        $ktpPath = null;
        $kkPath = null;

        if ($request->hasFile('ktp_photo')) {
            $ktpPath = convert_to_webp(
                $request->file('ktp_photo'),
                'documents/ktp',
                'local',
                90
            );
        }

        if ($request->hasFile('kk_photo')) {
            $kkPath = convert_to_webp(
                $request->file('kk_photo'),
                'documents/kk',
                'local',
                90
            );
        }

        // Optional: Check if NIK exists in family members (commented out to allow direct registration)
        // $existsInKK = FamilyMember::where('nik', $request->nik)
        //     ->whereHas('user', function ($q) use ($request) {
        //         $q->where('kk_number', $request->kk_number);
        //     })->exists();

        // if (! $existsInKK) {
        //     return back()->withInput($request->except(['password', 'password_confirmation']))
        //         ->withErrors(['kk_number' => 'NIK tidak ditemukan dalam Kartu Keluarga yang Anda masukkan. Pastikan NIK dan No. KK benar atau tambahkan anggota keluarga terlebih dahulu.']);
        // }

        // Cari RT dan RW dari tabel rt_rw_officials berdasarkan nomor
        $rtOfficial = \App\Models\RtRwOfficial::where('type', 'rt')
            ->where('number', (int) $request->rt)
            ->first();
            
        $rwOfficial = \App\Models\RtRwOfficial::where('type', 'rw')
            ->where('number', (int) $request->rw)
            ->first();

        if (!$rtOfficial) {
            return back()->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['rt' => 'RT yang Anda pilih tidak tersedia.']);
        }

        if (!$rwOfficial) {
            return back()->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors(['rw' => 'RW yang Anda pilih tidak tersedia.']);
        }

        // Bentuk string rt_rw seperti "001/001"
        $rtRwString = sprintf('%03d/%03d', $request->rt, $request->rw);

        // Create user
        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'rt' => (int) $request->rt,
            'rw' => (int) $request->rw,
            'role' => 'user',
            'email_verified_at' => null,
            'is_approved' => false,
        ]);

        // Create biodata with rt_id and rw_id
        $user->biodata()->create([
            'nik' => $request->nik,
            'name' => $request->name,
            'gender' => $request->gender,
            'agama' => $request->agama,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'phone' => $request->phone,
            'kk_number' => $request->kk_number,
            'rt_rw' => $rtRwString,
            'rt_id' => $rtOfficial->id,
            'rw_id' => $rwOfficial->id,
            'ktp_photo' => $ktpPath,
            'kk_photo' => $kkPath,
        ]);

        // Log the user in so they can see the verification notice page
        try {
            Auth::login($user);
        } catch (\Throwable $e) {
            Log::warning('Failed to auto-login new user after registration', ['error' => $e->getMessage()]);
        }

        event(new Registered($user));

        // Generate new token for next registration (though unlikely to be used)
        session(['register_submission_token' => \Illuminate\Support\Str::random(40)]);

        // Redirect to verification notice (user is logged in so notice can be shown)
        return redirect()->route('verification.notice');
    }
}
