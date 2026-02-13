<?php

namespace App\Http\Controllers;

use App\Models\FamilyMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FamilyMemberController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $familyMembers = Auth::user()->activeFamilyMembers()
            ->with('pendingTransfer')
            ->orderBy('approval_status')
            ->orderBy('relationship')
            ->orderBy('date_of_birth')
            ->get();

        // Statistics
        $stats = [
            'total' => $familyMembers->count(),
            'pending' => $familyMembers->where('approval_status', 'pending')->count(),
            'approved' => $familyMembers->where('approval_status', 'approved')->count(),
            'rejected' => $familyMembers->where('approval_status', 'rejected')->count(),
        ];

        return view('family-members.index', compact('familyMembers', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('family-members.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        \Log::info('FamilyMemberController@store called', ['request' => $request->all()]);
        $user = Auth::user();

        try {
            $request->validate([
                'nik' => ['required', 'string', 'size:16', 'regex:/^[0-9]{16}$/'],
            ], [
                'nik.required' => 'NIK wajib diisi',
                'nik.size' => 'NIK harus 16 digit',
                'nik.regex' => 'NIK harus berupa angka 16 digit',
            ]);
            \Log::info('Initial NIK validation passed');

        // Find existing by NIK (NIK is encrypted in database, so we need special method)
        $existing = FamilyMember::findByNik($request->input('nik'));
        \Log::info('Checked for existing family member', ['exists' => $existing ? 'yes' : 'no']);
        
        if ($existing && $existing->user_email !== $user->email) {
            \Log::info('NIK already registered to another user');
            return back()
                ->withErrors(['nik' => 'NIK sudah terdaftar pada akun lain'])
                ->withInput();
        }

        if ($existing && in_array($existing->approval_status, ['pending', 'approved'], true)) {
            \Log::info('NIK already registered and cannot be resubmitted');
            return back()
                ->withErrors(['nik' => 'NIK sudah terdaftar dan tidak dapat diajukan ulang'])
                ->withInput();
        }

        \Log::info('Starting main validation');
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'size:16',
                'regex:/^[0-9]{16}$/',
                // We can't use Rule::unique because NIK is encrypted
                // We'll check uniqueness manually above
            ],
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'place_of_birth' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'relationship' => 'required|in:' . implode(',', array_keys(FamilyMember::getRelationshipOptions())),
            'religion' => 'required|in:' . implode(',', array_keys(FamilyMember::getReligionOptions())),
            'education' => 'nullable|in:' . implode(',', array_keys(FamilyMember::getEducationOptions())),
            'occupation' => 'nullable|string|max:255',
            'marital_status' => 'required|in:' . implode(',', array_keys(FamilyMember::getMaritalStatusOptions())),
            'nationality' => 'nullable|string|max:50',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'supporting_document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ], [
            'nik.required' => 'NIK wajib diisi',
            'nik.size' => 'NIK harus 16 digit',
            'nik.regex' => 'NIK harus berupa angka 16 digit',
            'nik.unique' => 'NIK sudah terdaftar',
            'name.required' => 'Nama wajib diisi',
            'gender.required' => 'Jenis kelamin wajib dipilih',
            'place_of_birth.required' => 'Tempat lahir wajib diisi',
            'date_of_birth.required' => 'Tanggal lahir wajib diisi',
            'date_of_birth.before' => 'Tanggal lahir harus sebelum hari ini',
            'relationship.required' => 'Hubungan keluarga wajib dipilih',
            'religion.required' => 'Agama wajib dipilih',
            'marital_status.required' => 'Status perkawinan wajib dipilih',
            'supporting_document.required' => 'Dokumen pendukung wajib diupload',
            'supporting_document.mimes' => 'Format dokumen harus JPG, PNG, atau PDF',
            'supporting_document.max' => 'Ukuran dokumen maksimal 2MB'
        ]);
        
        \Log::info('Main validation passed');

        $validated['user_email'] = $user->email;
        $validated['nationality'] = $validated['nationality'] ?? 'WNI';

        // Handle file upload - store in private storage for security
        \Log::info('Starting file upload');
        if ($request->hasFile('supporting_document')) {
            $file = $request->file('supporting_document');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('family-member-documents', $filename, 'local');
            $validated['supporting_document'] = $path;
            \Log::info('File uploaded', ['path' => $path]);
        }

        if ($existing) {
            \Log::info('Updating existing family member', ['nik' => $existing->nik]);
            if ($existing->supporting_document) {
                Storage::disk('local')->delete($existing->supporting_document);
            }

            $existing->update(array_merge($validated, [
                'is_active' => true,
                'approval_status' => 'pending',
                'approved_by_email' => null,
                'approved_at' => null,
                'rejection_reason' => null,
            ]));
            $familyMember = $existing;
            \Log::info('Existing FamilyMember updated', ['nik' => $existing->nik]);
        } else {
            $validated['is_active'] = true;
            $validated['approval_status'] = 'pending';
            $validated['approved_by_email'] = null;
            $validated['approved_at'] = null;
            $validated['rejection_reason'] = null;

            \Log::info('Creating new FamilyMember', ['data' => array_keys($validated)]);
            $familyMember = FamilyMember::create($validated);
            \Log::info('FamilyMember created', ['id' => $familyMember->id]);
        }

        // Notify Admins
        try {
            $admins = \App\Models\User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new \App\Notifications\NewFamilyMemberNotification($familyMember));
            }
            \Log::info('Admins notified about family member request');
        } catch (\Exception $e) {
            \Log::error('Failed to notify admins: ' . $e->getMessage());
        }

        // If the form requested to add another, redirect back to create form
        if ($request->has('add_another') && $request->input('add_another')) {
            return redirect()->route('family-members.create')
                ->with('success', 'Anggota keluarga berhasil ditambahkan! Anda dapat menambahkan anggota keluarga baru.');
        }

        return redirect()->route('family-members.index')
            ->with('success', $existing ? 'Pengajuan ulang anggota keluarga berhasil dikirim! Menunggu persetujuan admin.' : 'Anggota keluarga berhasil ditambahkan! Menunggu persetujuan admin.');
        } catch (\Exception $e) {
            \Log::error('Error in FamilyMemberController@store', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(FamilyMember $familyMember)
    {
        $this->authorize('view', $familyMember);

        $familyMember->load('pendingTransfer');

        return view('family-members.show', compact('familyMember'));
    }

    // Edit and Update methods removed - data cannot be edited after submission for data integrity

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FamilyMember $familyMember)
    {
        $this->authorize('delete', $familyMember);

        // Soft delete by setting is_active to false
        $familyMember->update(['is_active' => false]);

        return redirect()->route('family-members.index')
            ->with('success', 'Anggota keluarga berhasil dihapus!');
    }
}
