<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RtRwOfficial;
use App\Models\User;
use Illuminate\Http\Request;

class RtRwManagementController extends Controller
{
    public function index()
    {
        // Get all RT and RW from rt_rw_officials table
        $rtList = RtRwOfficial::where('type', 'rt')
            ->with('user')
            ->orderBy('number')
            ->get();

        $rwList = RtRwOfficial::where('type', 'rw')
            ->with('user')
            ->orderBy('number')
            ->get();

        $stats = [
            'total_rt' => $rtList->count(),
            'total_rw' => $rwList->count(),
            'total' => $rtList->count() + $rwList->count(),
        ];

        return view('admin.rt-rw.index', compact('rtList', 'rwList', 'stats'));
    }

    public function create()
    {
        // Find existing RT and RW numbers
        $existingRtNumbers = RtRwOfficial::where('type', 'rt')
            ->orderBy('number')
            ->pluck('number');

        $existingRwNumbers = RtRwOfficial::where('type', 'rw')
            ->orderBy('number')
            ->pluck('number');

        return view('admin.rt-rw.create', compact('existingRtNumbers', 'existingRwNumbers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required|in:rt,rw',
            'number' => 'required|integer|min:1|max:999',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => ['nullable', 'string', 'regex:/^(08|62)[0-9]{8,13}$/'],
            'password' => 'required|string|min:8',
        ]);

        $type = $request->role;
        $number = $request->number;

        // Check if RT/RW number already exists
        if (RtRwOfficial::where('type', $type)->where('number', $number)->exists()) {
            return back()->withErrors(['number' => strtoupper($type) . " {$number} sudah terdaftar."])->withInput();
        }

        // Create user account
        $paddedNumber = str_pad($number, 3, '0', STR_PAD_LEFT);
        // $email = "{$type}{$paddedNumber}@siappsk.local"; // Removed auto-generated email
        $nik = '32' . str_pad($type === 'rt' ? '02' : '01', 2, '0') . str_pad($number, 12, '0', STR_PAD_LEFT);

        $user = User::create([
            'email' => $request->email,
            'password' => \Hash::make($request->password),
            'role' => $type,
            'email_verified_at' => now(),
            'is_approved' => true,
        ]);

        // Create biodata with name and nik
        $user->biodata()->create([
            'nik' => $nik,
            'name' => $request->name,
        ]);

        // Create RT/RW official entry
        RtRwOfficial::create([
            'code' => strtoupper($type) . '-' . str_pad($number, 2, '0', STR_PAD_LEFT),
            'type' => $type,
            'number' => $number,
            'name' => $request->name,
            'phone' => $request->phone,
            'user_email' => $user->email,
        ]);

        return redirect()->route('admin.rt-rw.index')
            ->with('success', strtoupper($type) . " {$number} berhasil ditambahkan.");
    }

    public function edit($id)
    {
        $rtRw = RtRwOfficial::with('user')->findOrFail($id);

        return view('admin.rt-rw.edit', compact('rtRw'));
    }

    public function update(Request $request, $id)
    {
        $rtRw = RtRwOfficial::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('users', 'email')->ignore($rtRw->user_email, 'email'),
            ],
            'phone' => ['nullable', 'string', 'regex:/^(08|62)[0-9]{8,13}$/'],
            'password' => 'nullable|string|min:8',
        ]);

        // Update RT/RW official record
        $rtRw->name = $request->name;
        $rtRw->phone = $request->phone;
        $rtRw->save();

        // Update user account if exists
        if ($rtRw->user) {
            // Update email
            $rtRw->user->email = $request->email;

            // Update biodata name
            if ($rtRw->user->biodata) {
                $rtRw->user->biodata->name = $request->name;
                $rtRw->user->biodata->save();
            } else {
                $rtRw->user->biodata()->create([
                    'name' => $request->name,
                ]);
            }

            if ($request->filled('password')) {
                $rtRw->user->password = \Hash::make($request->password);
            }

            $rtRw->user->save();
        }

        return redirect()->route('admin.rt-rw.index')
            ->with('success', 'Data ' . strtoupper($rtRw->type) . ' ' . $rtRw->number . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $rtRw = RtRwOfficial::findOrFail($id);

        // Check if any residents are using this RT/RW
        $column = $rtRw->type . '_code';
        $residentCount = \App\Models\Biodata::where($column, $rtRw->code)->count();

        if ($residentCount > 0) {
            return back()->with('error', "Tidak dapat menghapus " . strtoupper($rtRw->type) . " {$rtRw->number} karena masih digunakan oleh {$residentCount} warga.");
        }

        // Delete user account if exists
        if ($rtRw->user) {
            $rtRw->user->delete();
        }

        // Delete RT/RW official record
        $rtRw->delete();

        return redirect()->route('admin.rt-rw.index')
            ->with('success', strtoupper($rtRw->type) . ' ' . $rtRw->number . ' berhasil dihapus.');
    }
}
