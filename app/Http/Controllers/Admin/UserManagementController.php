<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Biodata;
use App\Models\RtRwOfficial;
use App\Notifications\AccountActivated;
use App\Notifications\AccountRejected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::with('biodata:nik,user_email,rt_code,rw_code,address');
        
        // Only show users with role 'user' (Warga)
        $query->where('role', 'user');

        /* 
        // Filter by role - DISABLED: Only showing 'user' role as per requirement
        if ($request->has('role') && $request->role !== '') {
            $query->where('role', $request->role);
        }
        */

        // Search by name, email, or NIK
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            if ($request->status === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->status === 'not_verified') {
                $query->whereNull('email_verified_at');
            } elseif ($request->status === 'approved') {
                $query->where('is_approved', true);
            } elseif ($request->status === 'not_approved') {
                $query->where('is_approved', false);
            }
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistics
        $statistics = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'rt' => User::where('role', 'rt')->count(),
            'rw' => User::where('role', 'rw')->count(),
            'kades' => User::where('role', 'kades')->count(),
            'user' => User::where('role', 'user')->count(),
            'verified' => User::whereNotNull('email_verified_at')->count(),
        ];

        return view('admin.users.index', compact('users', 'statistics'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        // RT/RW options must come from rt_rw_officials table
        $rtUsers = RtRwOfficial::where('type', 'rt')
            ->orderBy('number')
            ->get()
            ->map(fn($official) => [
                'number' => $official->number,
                'name' => $official->name
            ]);

        $rwUsers = RtRwOfficial::where('type', 'rw')
            ->orderBy('number')
            ->get()
            ->map(fn($official) => [
                'number' => $official->number,
                'name' => $official->name
            ]);

        return view('admin.users.create', compact('rtUsers', 'rwUsers'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['nullable', 'string', 'max:255', 'unique:users,username'],
            'nik' => ['required', 'string', 'size:16', 'unique:biodatas,nik'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'rt', 'rw', 'kades', 'user'])],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'agama' => ['required', 'string', Rule::in(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'])],
            'birth_date' => ['required', 'date'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:15'],
            'kk_number' => ['nullable', 'string', 'size:16'],
            'rt' => ['nullable', 'integer', 'min:1'],
            'rw' => ['nullable', 'integer', 'min:1'],
            'ktp_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'kk_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->filled('rt') && $request->filled('rw')) {
            $rtExists = RtRwOfficial::where('type', 'rt')->where('number', (int) $request->rt)->exists();
            $rwExists = RtRwOfficial::where('type', 'rw')->where('number', (int) $request->rw)->exists();

            if (!$rtExists || !$rwExists) {
                return back()->withInput()->withErrors([
                    'rt' => !$rtExists ? 'RT yang dipilih tidak tersedia di master rt_rw_officials.' : null,
                    'rw' => !$rwExists ? 'RW yang dipilih tidak tersedia di master rt_rw_officials.' : null,
                ]);
            }
        }

        try {
            DB::beginTransaction();

            // Handle username: Use provided or generate from email
            $username = $request->username ?: strtolower(explode('@', $request->email)[0]);
            $baseUsername = $username;
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }

            // Create user
            $user = User::create([
                'username' => $username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'rt' => $request->filled('rt') ? (int) $request->rt : null,
                'rw' => $request->filled('rw') ? (int) $request->rw : null,
                'email_verified_at' => now(), // Auto-verified by admin
                'is_approved' => true, // Auto-approved by admin
                'has_onboarded' => true,
            ]);

            // Handle file uploads and convert to WebP
            $ktpPath = null;
            $kkPath = null;

            if ($request->hasFile('ktp_photo')) {
                $ktpPath = convert_to_webp(
                    $request->file('ktp_photo'),
                    'documents',
                    'local',
                    90
                );
            }

            if ($request->hasFile('kk_photo')) {
                $kkPath = convert_to_webp(
                    $request->file('kk_photo'),
                    'documents',
                    'local',
                    90
                );
            }

            // Create biodata
            $user->biodata()->create([
                'nik' => $request->nik,
                'name' => $request->name,
                'gender' => $request->gender,
                'agama' => $request->agama,
                'birth_date' => $request->birth_date,
                'address' => $request->address,
                'phone' => $request->phone,
                'kk_number' => $request->kk_number,
                'rt_code' => $request->rt ? 'RT-' . str_pad($request->rt, 2, '0', STR_PAD_LEFT) : null,
                'rw_code' => $request->rw ? 'RW-' . str_pad($request->rw, 2, '0', STR_PAD_LEFT) : null,
                'ktp_photo' => $ktpPath,
                'kk_photo' => $kkPath,
            ]);

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();

            // Delete uploaded files if exists
            if (isset($ktpPath))
                Storage::disk('public')->delete($ktpPath);
            if (isset($kkPath))
                Storage::disk('public')->delete($kkPath);

            return back()->withInput()->withErrors(['error' => 'Gagal menambahkan user: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->load('biodata', 'letterRequests');
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $user->load('biodata');

        // RT/RW options must come from rt_rw_officials table
        $rtUsers = RtRwOfficial::where('type', 'rt')
            ->orderBy('number')
            ->get();

        $rwUsers = RtRwOfficial::where('type', 'rw')
            ->orderBy('number')
            ->get();

        return view('admin.users.edit', compact('user', 'rtUsers', 'rwUsers'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->username, 'username')],
            'nik' => ['required', 'string', 'size:16', Rule::unique('biodatas')->ignore($user->biodata?->nik, 'nik')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->email, 'email')],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'rt', 'rw', 'kades', 'user'])],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'agama' => ['required', 'string', Rule::in(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'])],
            'birth_place' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['required', 'date'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:15'],
            'kk_number' => ['nullable', 'string', 'size:16'],
            'rt' => ['nullable', 'integer', 'min:1'],
            'rw' => ['nullable', 'integer', 'min:1'],
            'email_verified' => ['nullable'],
            'is_approved' => ['nullable'],
            'ktp_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'kk_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->filled('rt') && $request->filled('rw')) {
            $rtExists = RtRwOfficial::where('type', 'rt')->where('number', (int) $request->rt)->exists();
            $rwExists = RtRwOfficial::where('type', 'rw')->where('number', (int) $request->rw)->exists();

            if (!$rtExists || !$rwExists) {
                return back()->withInput()->withErrors([
                    'rt' => !$rtExists ? 'RT yang dipilih tidak tersedia di master rt_rw_officials.' : null,
                    'rw' => !$rwExists ? 'RW yang dipilih tidak tersedia di master rt_rw_officials.' : null,
                ]);
            }
        }

        try {
            DB::beginTransaction();

            // Update user
            $userData = [
                'username' => $request->username,
                'email' => $request->email,
                'role' => $request->role,
                'rt' => $request->filled('rt') ? (int) $request->rt : null,
                'rw' => $request->filled('rw') ? (int) $request->rw : null,
                'email_verified_at' => $request->boolean('email_verified') ? now() : null,
                'is_approved' => $request->boolean('is_approved'),
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // Handle file uploads & Biodata
            $rtCode = $request->filled('rt') ? 'RT-' . str_pad($request->rt, 2, '0', STR_PAD_LEFT) : null;
            $rwCode = $request->filled('rw') ? 'RW-' . str_pad($request->rw, 2, '0', STR_PAD_LEFT) : null;

            $ktpPath = $user->biodata?->ktp_photo ?? null;
            $kkPath = $user->biodata?->kk_photo ?? null;

            if ($request->hasFile('ktp_photo')) {
                if ($ktpPath)
                    Storage::disk('local')->delete($ktpPath);
                $ktpPath = convert_to_webp(
                    $request->file('ktp_photo'),
                    'documents',
                    'local',
                    90
                );
            }

            if ($request->hasFile('kk_photo')) {
                if ($kkPath)
                    Storage::disk('local')->delete($kkPath);
                $kkPath = convert_to_webp(
                    $request->file('kk_photo'),
                    'documents',
                    'local',
                    90
                );
            }

            // Update or create biodata
            $user->biodata()->updateOrCreate(
                ['user_email' => $user->email],
                [
                    'nik' => $request->nik,
                    'kk_number' => $request->kk_number,
                    'name' => $request->name,
                    'gender' => $request->gender,
                    'agama' => $request->agama,
                    'birth_place' => $request->birth_place,
                    'birth_date' => $request->birth_date,
                    'address' => $request->address,
                    'phone' => $request->phone,
                    'rt_code' => $rtCode,
                    'rw_code' => $rwCode,
                    'ktp_photo' => $ktpPath,
                    'kk_photo' => $kkPath,
                ]
            );

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal mengupdate user: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Prevent deleting own account
        if ($user->email === auth()->user()->email) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri!']);
        }

        try {
            DB::beginTransaction();

            // Delete associated files
            if ($user->biodata) {
                if ($user->biodata->ktp_photo) {
                    Storage::disk('public')->delete($user->biodata->ktp_photo);
                }
                if ($user->biodata->kk_photo) {
                    Storage::disk('public')->delete($user->biodata->kk_photo);
                }
                $user->biodata->delete();
            }

            $user->delete();

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menghapus user: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle user verification status
     */
    public function toggleVerification(User $user)
    {
        $newVerificationStatus = $user->hasVerifiedEmail() ? null : now();

        $user->update([
            'email_verified_at' => $newVerificationStatus,
        ]);

        $status = $user->hasVerifiedEmail() ? 'diverifikasi' : 'dibatalkan verifikasinya';
        return back()->with('success', "User berhasil {$status}!");
    }

    /**
     * Toggle user approval status
     */
    public function toggleApproval(User $user)
    {
        $wasApproved = $user->is_approved;

        $user->update([
            'is_approved' => !$user->is_approved,
        ]);

        // Send notification email
        try {
            if ($user->is_approved) {
                // User just got approved
                $user->notify(new AccountActivated());
            } else {
                // User just got rejected/disapproved
                $user->notify(new AccountRejected());
            }
        } catch (\Throwable $e) {
            \Log::warning('Failed to send approval notification email', [
                'user_email' => $user->email,
                'error' => $e->getMessage()
            ]);
        }

        $status = $user->is_approved ? 'disetujui' : 'dibatalkan persetujuannya';
        return back()->with('success', "User berhasil {$status}!");
    }
}
