<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LetterRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LetterRequestManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = LetterRequest::with(['user.biodata', 'letterType', 'approvals.approver', 'subject']);

        // Prepare a separate query for chart data (counts by letter type)
        $chartQuery = LetterRequest::query();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
            $chartQuery->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
            $chartQuery->whereDate('letter_requests.created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
            $chartQuery->whereDate('letter_requests.created_at', '<=', $request->date_to);
        }

        // Default chart range to last 7 days when no date filter is specified
        if (!$request->filled('date_from') && !$request->filled('date_to')) {
            $chartQuery->whereDate('letter_requests.created_at', '>=', Carbon::today()->subDays(6)->toDateString());
        }

        // Search by request number or user name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%");
                    });
            });

            // Apply same search constraints to chart so it matches the current view
            $chartQuery->where(function ($q) use ($search) {
                $q->where('request_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%");
                    });
            });
        }

        $requests = $query->orderBy('created_at', 'desc')->paginate(15);

        $chartRows = $chartQuery
            ->join('letter_types', 'letter_requests.letter_type_name', '=', 'letter_types.name')
            ->selectRaw('letter_types.name as name, COUNT(*) as total')
            ->groupBy('letter_types.name')
            ->orderByDesc('total')
            ->get();

        $chartLabels = $chartRows->pluck('name')->all();
        $chartData = $chartRows->pluck('total')->map(fn($n) => (int) $n)->all();

        // Get statistics
        $stats = [
            'total' => LetterRequest::count(),
            'pending_rt' => LetterRequest::where('status', 'pending_rt')->count(),
            'pending_rw' => LetterRequest::where('status', 'pending_rw')->count(),
            'approved' => LetterRequest::where('status', 'approved_final')->count(),
            'rejected' => LetterRequest::whereIn('status', ['rejected_rt', 'rejected_rw'])->count(),
        ];

        return view('admin.letter-requests.index', compact('requests', 'stats', 'chartLabels', 'chartData'));
    }

    public function show(LetterRequest $letterRequest)
    {
        $letterRequest->load(['user.biodata', 'letterType', 'approvals.approver', 'subject']);

        return view('admin.letter-requests.show', compact('letterRequest'));
    }
}
