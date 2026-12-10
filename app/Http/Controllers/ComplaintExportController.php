<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Barryvdh\DomPDF\Facade\Pdf;

class ComplaintExportController extends Controller
{
    private const WITH = ['user', 'location', 'category', 'unit', 'latestResponse'];

    // PDF of the complaint list (uses the same filters as the screen)
    public function list()
    {
        $complaints = Complaint::with(self::WITH)
            ->visibleTo(auth()->user())
            ->search(request('q'))
            ->inScope(request('scope'))
            ->withStatus(request('status'))
            ->withPriority(request('priority'))
            ->latest()
            ->get();

        return Pdf::loadView('pdf.complaints', [
            'complaints'  => $complaints,
            'generatedBy' => auth()->user()->name,
        ])->setPaper('a4', 'landscape')
          ->download('laporan-aduan-' . now()->format('Ymd-His') . '.pdf');
    }

    // PDF of one complaint with its action history
    public function single(Complaint $complaint)
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $complaint->user_id === $user->id, 403);

        $complaint->load([...self::WITH, 'responses.admin']);

        return Pdf::loadView('pdf.complaint', [
            'complaint'   => $complaint,
            'generatedBy' => $user->name,
        ])->setPaper('a4')->download($complaint->reference_no . '.pdf');
    }
}
