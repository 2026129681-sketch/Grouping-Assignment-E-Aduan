<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesComplaintModals;
use App\Models\Complaint;

class DashboardController extends Controller
{
    use HandlesComplaintModals;

    // Students/staff see their summary. Admins are sent to their own pages.
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route($user->isUnitWorker() ? 'admin.units' : 'admin.dashboard');
        }

        $counts = Complaint::where('user_id', $user->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recent = Complaint::with(['user', 'location', 'category', 'unit', 'latestResponse'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('user.dashboard', [
            'cntTotal'    => $counts->sum(),
            'cntPending'  => $counts['Pending'] ?? 0,
            'cntProgress' => $counts['In Progress'] ?? 0,
            'cntResolved' => $counts['Resolved'] ?? 0,
            'recent'      => $recent,
            ...$this->modalItems(),
        ]);
    }

    public function profile()
    {
        return view('user.profile');
    }
}
