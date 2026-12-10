<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesComplaintModals;
use App\Http\Requests\StoreComplaintRequest;
use App\Http\Requests\UpdateComplaintRequest;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Location;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Student / staff side: Create, Read, Update, Delete their own complaints
class ComplaintController extends Controller
{
    use HandlesComplaintModals;

    // READ ALL (with search and status filter)
    public function index()
    {
        $statusFilter = request('status', 'All');

        $complaints = Complaint::with(['user', 'location', 'category', 'unit', 'latestResponse'])
            ->where('user_id', auth()->id())
            ->search(request('q'))
            ->withStatus($statusFilter)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('user.list', [
            'complaints'   => $complaints,
            'statusFilter' => $statusFilter,
            ...$this->modalItems(),
        ]);
    }

    // CREATE: form
    public function create()
    {
        $locations = Location::orderBy('name')->get()->groupBy('scope');
        $initialScope = in_array(request('scope'), Location::SCOPES) ? request('scope') : 'Fakulti';

        return view('user.create', [
            'initialScope' => $initialScope,
            'locations'    => $locations,
            'locationsJs'  => $locations->map(fn ($g) => $g->map(fn ($l) => ['id' => $l->id, 'name' => $l->name])->values()),
            'categories'   => Category::orderBy('name')->get(),
        ]);
    }

    // CREATE: save
    public function store(StoreComplaintRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = auth()->id();
        $data['status'] = 'Pending';
        $data['reference_no'] = 'ADU-' . now()->year . '-' . (100 + ((int) Complaint::max('id') + 1));

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $name = now()->timestamp . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->extension();
            $data['attachment'] = $file->storeAs('attachments', $name, 'public');
        }

        $complaint = Complaint::create($data);

        return redirect()->route('complaints.index')
            ->with('toast', "Aduan {$complaint->reference_no} berjaya dihantar!");
    }

    // UPDATE (owner only, while Pending)
    public function update(UpdateComplaintRequest $request, Complaint $complaint)
    {
        $this->ensureOwnerPending($complaint);

        $complaint->update($request->validated());

        return redirect()->route('complaints.index')
            ->with('toast', "Aduan {$complaint->reference_no} berjaya dikemas kini.");
    }

    // DELETE (owner only, while Pending)
    public function destroy(Complaint $complaint)
    {
        $this->ensureOwnerPending($complaint);

        if ($complaint->attachment) {
            Storage::disk('public')->delete($complaint->attachment);
        }

        $complaint->delete();

        return redirect()->route('complaints.index')
            ->with('toast', "Aduan {$complaint->reference_no} telah dipadamkan.");
    }

    private function ensureOwnerPending(Complaint $complaint): void
    {
        abort_unless($complaint->user_id === auth()->id(), 403);
        abort_unless($complaint->status === 'Pending', 403, 'Hanya aduan Pending boleh diubah atau dipadam.');
    }
}
