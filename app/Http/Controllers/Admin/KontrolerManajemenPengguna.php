<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Kontroler;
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

class KontrolerManajemenPengguna extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        $query = User::with('biodata:id,user_id,rt_rw,address');

        // Filter by role
        if ($request->has('role') && $request->role !== '') {
            $query->where('role', $request->role);
        }

        // Search by name, email, or NIK
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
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
        
        return view('admin.users.create', compact('rtUsers', 'rwUsers'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'size:16', 'unique:users,nik'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'rt', 'rw', 'kades', 'user'])],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'birth_date' => ['required', 'date'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:15'],
            'kk_number' => ['nullable', 'string', 'size:16'],
            'rt' => ['nullable', 'integer', 'min:1'],
            'rw' => ['nullable', 'integer', 'min:1'],
            'ktp_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'kk_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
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

            // Create user
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'rt' => $request->filled('rt') ? (int) $request->rt : null,
                'rw' => $request->filled('rw') ? (int) $request->rw : null,
                'email_verified_at' => now(), // Auto-verified by admin
                'is_approved' => true, // Auto-approved by admin
                'email_verified_at' => now(),
            ]);

            // Handle file uploads
            $ktpPath = null;
            $kkPath = null;

            if ($request->hasFile('ktp_photo')) {
                $ktpPath = $request->file('ktp_photo')->store('documents', 'public');
            }

            if ($request->hasFile('kk_photo')) {
                $kkPath = $request->file('kk_photo')->store('documents', 'public');
            }

            // Format RT/RW for display
            $rtRwDisplay = null;
            $rtUserId = null;
            $rwUserId = null;
            
            if ($request->rt) {
                // Find RT user by number
                $rtUser = User::where('role', 'rt')
                    ->where('email', 'rt' . str_pad($request->rt, 2, '0', STR_PAD_LEFT) . '@ciasmara.desa.id')
                    ->first();
                $rtUserId = $rtUser ? $rtUser->id : null;
            }
            
            if ($request->rw) {
                // Find RW user by number
                $rwUser = User::where('role', 'rw')
                    ->where('email', 'rw' . str_pad($request->rw, 1, '0', STR_PAD_LEFT) . '@ciasmara.desa.id')
                    ->first();
                $rwUserId = $rwUser ? $rwUser->id : null;
            }
            
            if ($request->rt && $request->rw) {
                $rtRwDisplay = sprintf('%03d/%03d', $request->rt, $request->rw);
            } elseif ($request->rt) {
                $rtRwDisplay = 'RT ' . sprintf('%03d', $request->rt);
            } elseif ($request->rw) {
                $rtRwDisplay = 'RW ' . sprintf('%03d', $request->rw);
            }

            // Create biodata
            $user->biodata()->create([
                'nik' => $request->nik,
                'gender' => $request->gender,
                'birth_date' => $request->birth_date,
                'address' => $request->address,
                'phone' => $request->phone,
                'kk_number' => $request->kk_number,
                'rt_rw' => $rtRwDisplay,
                'rt_id' => $rtUserId,
                'rw_id' => $rwUserId,
                'ktp_photo' => $ktpPath,
                'kk_photo' => $kkPath,
            ]);

            DB::commit();

            return redirect()->route('admin.users.index')
                ->with('success', 'User berhasil ditambahkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Delete uploaded files if exists
            if (isset($ktpPath)) Storage::disk('public')->delete($ktpPath);
            if (isset($kkPath)) Storage::disk('public')->delete($kkPath);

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
        
        return view('admin.users.edit', compact('user', 'rtUsers', 'rwUsers'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'size:16', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'rt', 'rw', 'kades', 'user'])],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'birth_date' => ['required', 'date'],
            'address' => ['required', 'string'],
            'phone' => ['required', 'string', 'max:15'],
            'kk_number' => ['nullable', 'string', 'size:16'],
            'rt' => ['nullable', 'integer', 'min:1'],
            'rw' => ['nullable', 'integer', 'min:1'],
            'email_verified' => ['boolean'],
            'is_approved' => ['boolean'],
            'ktp_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
            'kk_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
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

            // Handle file uploads
            $ktpPath = $user->biodata->ktp_photo ?? null;
            $kkPath = $user->biodata->kk_photo ?? null;

            if ($request->hasFile('ktp_photo')) {
                // Delete old file
                if ($ktpPath) Storage::disk('public')->delete($ktpPath);
                $ktpPath = $request->file('ktp_photo')->store('documents', 'public');
            }

            if ($request->hasFile('kk_photo')) {
                // Delete old file
                if ($kkPath) Storage::disk('public')->delete($kkPath);
                $kkPath = $request->file('kk_photo')->store('documents', 'public');
            }

            // Format RT/RW for display
            $rtRwDisplay = null;
            $rtUserId = null;
            $rwUserId = null;
            
            if ($request->rt) {
                // Find RT user by number
                $rtUser = User::where('role', 'rt')
                    ->where('email', 'rt' . str_pad($request->rt, 2, '0', STR_PAD_LEFT) . '@ciasmara.desa.id')
                    ->first();
                $rtUserId = $rtUser ? $rtUser->id : null;
            }
            
            if ($request->rw) {
                // Find RW user by number
                $rwUser = User::where('role', 'rw')
                    ->where('email', 'rw' . str_pad($request->rw, 1, '0', STR_PAD_LEFT) . '@ciasmara.desa.id')
                    ->first();
                $rwUserId = $rwUser ? $rwUser->id : null;
            }
            
            if ($request->rt && $request->rw) {
                $rtRwDisplay = sprintf('%03d/%03d', $request->rt, $request->rw);
            } elseif ($request->rt) {
                $rtRwDisplay = 'RT ' . sprintf('%03d', $request->rt);
            } elseif ($request->rw) {
                $rtRwDisplay = 'RW ' . sprintf('%03d', $request->rw);
            }

            // Update or create biodata
            $user->biodata()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nik' => $request->nik,
                    'name' => $request->name,
                    'gender' => $request->gender,
                    'birth_date' => $request->birth_date,
                    'address' => $request->address,
                    'phone' => $request->phone,
                    'kk_number' => $request->kk_number,
                    'rt_rw' => $rtRwDisplay,
                    'rt_id' => $rtUserId,
                    'rw_id' => $rwUserId,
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
        if ($user->id === auth()->id()) {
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
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }

        $status = $user->is_approved ? 'disetujui' : 'dibatalkan persetujuannya';
        return back()->with('success', "User berhasil {$status}!");
    }
}
