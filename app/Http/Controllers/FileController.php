<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\Biodata;
use App\Models\FamilyMember;
use App\Models\TransferRequest;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    /**
     * Serve dokumen KTP
     */
    public function serveKtp(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Unauthorized');
        }

        // Admin, RT, RW, Kades bisa akses semua KTP
        if (in_array($user->role, ['admin', 'rt', 'rw', 'kades'])) {
            $path = $request->query('path');
        } else {
            // User biasa hanya bisa akses KTP sendiri
            $path = $user->biodata?->ktp_photo;
        }

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File not found');
        }

        return $this->streamFile($path);
    }

    /**
     * Serve dokumen KK
     */
    public function serveKk(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Unauthorized');
        }

        // Admin, RT, RW, Kades bisa akses semua KK
        if (in_array($user->role, ['admin', 'rt', 'rw', 'kades'])) {
            $path = $request->query('path');
        } else {
            // User biasa hanya bisa akses KK sendiri
            $path = $user->biodata?->kk_photo;
        }

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File not found');
        }

        return $this->streamFile($path);
    }

    /**
     * Serve dokumen anggota keluarga
     */
    public function serveFamilyDocument(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Unauthorized');
        }

        $path = $request->query('path');

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File not found');
        }

        // Cek authorization - hanya pemilik atau admin/rt/rw/kades yang bisa akses
        if (!in_array($user->role, ['admin', 'rt', 'rw', 'kades'])) {
            // Cek apakah dokumen ini milik user
            $familyMember = FamilyMember::where('user_email', $user->email)
                ->where('supporting_document', $path)
                ->first();

            if (!$familyMember) {
                abort(403, 'Forbidden');
            }
        }

        return $this->streamFile($path);
    }

    /**
     * Serve dokumen transfer
     */
    public function serveTransferDocument(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Unauthorized');
        }

        $path = $request->query('path');

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File not found');
        }

        // Cek authorization
        if (!in_array($user->role, ['admin', 'rt', 'rw', 'kades'])) {
            // Cek apakah dokumen ini milik user
            $transferRequest = TransferRequest::where('requested_by_email', $user->email)
                ->where('supporting_document', $path)
                ->first();

            if (!$transferRequest) {
                abort(403, 'Forbidden');
            }
        }

        return $this->streamFile($path);
    }

    /**
     * Serve profile photo
     */
    public function serveProfilePhoto(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Unauthorized');
        }

        $path = $request->query('path');

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File not found');
        }

        // Profile photo bisa dilihat oleh semua user yang login
        return $this->streamFile($path);
    }

    /**
     * Stream file dari storage
     */
    private function streamFile(string $path): StreamedResponse
    {
        $mimeType = Storage::disk('local')->mimeType($path);
        $size = Storage::disk('local')->size($path);

        return response()->stream(
            function () use ($path) {
                $stream = Storage::disk('local')->readStream($path);
                if ($stream) {
                    fpassthru($stream);
                    fclose($stream);
                }
            },
            200,
            [
                'Content-Type' => $mimeType,
                'Content-Length' => $size,
                // Allow browser caching since files have unique hashed names
                'Cache-Control' => 'private, max-age=31536000, immutable',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
