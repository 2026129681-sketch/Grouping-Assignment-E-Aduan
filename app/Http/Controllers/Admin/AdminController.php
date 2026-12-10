<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesComplaintModals;
use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    use HandlesComplaintModals;

    private const WITH = ['user', 'location', 'category', 'unit', 'latestResponse'];

    // Head admin dashboard: statistics, chart, filters and complaint table
    public function dashboard()
    {
        $period = in_array(request('period'), ['monthly', 'quarter', 'yearly']) ? request('period') : 'monthly';
        $admScope = request('scope', 'All');
        $admStatus = request('status', 'All');
        $admPriority = request('priority', 'All');

        $filteredAdmin = Complaint::with(self::WITH)
            ->search(request('q'))
            ->inScope($admScope)
            ->withStatus($admStatus)
            ->withPriority($admPriority)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $levels = collect([
            ['key' => 'Kritikal', 'sla' => '≤ 4 Jam', 'color' => 'rose'],
            ['key' => 'Segera', 'sla' => '≤ 24 Jam', 'color' => 'amber'],
            ['key' => 'Biasa', 'sla' => '1–3 Hari', 'color' => 'purple'],
        ])->map(fn ($lv) => $lv + [
            'count' => Complaint::where('priority', $lv['key'])->where('status', '!=', 'Resolved')->count(),
        ]);

        return view('admin.dashboard', [
            'totAll'        => Complaint::count(),
            'totFak'        => Complaint::inScope('Fakulti')->count(),
            'totKol'        => Complaint::inScope('Kolej Kediaman')->count(),
            'totProg'       => Complaint::where('status', 'In Progress')->count(),
            'totRes'        => Complaint::where('status', 'Resolved')->count(),
            'admScope'      => $admScope,
            'admStatus'     => $admStatus,
            'admPriority'   => $admPriority,
            'chartPeriod'   => $period,
            'chart'         => $this->chartData($period),
            'levels'        => $levels,
            'filteredAdmin' => $filteredAdmin,
            ...$this->modalItems(),
            'units'         => $this->unitsWithCounts(),
        ]);
    }

    // Complaints per technical unit. Unit workers only see their own unit.
    public function units()
    {
        $user = auth()->user();
        $units = $this->unitsWithCounts();

        $selectedUnitKey = $user->isUnitWorker() ? $user->unit->slug : request('unit', 'elektrik');
        $activeDept = $units->firstWhere('slug', $selectedUnitKey) ?? $units->first();

        return view('admin.units', [
            'units'           => $units,
            'selectedUnitKey' => $activeDept->slug,
            'activeDept'      => $activeDept,
            'unitComplaints'  => Complaint::with(self::WITH)->forUnit($activeDept)->latest()->get(),
            ...$this->modalItems(),
        ]);
    }

    public function users()
    {
        return view('admin.users', [
            'users' => User::orderBy('role')->orderBy('matric_no')->get(),
            'units' => Unit::orderBy('id')->get(),
        ]);
    }

    // Manage form: change status, assign technician unit, write an official note
    public function update(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'status'  => ['required', Rule::in(Complaint::STATUSES)],
            'unit_id' => ['nullable', 'exists:units,id'],
            'remarks' => ['required', 'string', 'max:2000'],
        ]);

        $complaint->update(['status' => $data['status'], 'unit_id' => $data['unit_id'] ?: null]);

        $this->addNote($complaint, $data['remarks']);

        return redirect()->route('admin.dashboard')
            ->with('toast', "Aduan {$complaint->reference_no} dikemas kini ({$complaint->status})!");
    }

    // One-click "Selesai Pantas"
    public function complete(Complaint $complaint)
    {
        $complaint->update(['status' => 'Resolved']);

        $this->addNote($complaint, 'Kerja pembaikan telah selesai dilaksanakan dan disahkan oleh Unit Fasiliti UiTM.');

        return redirect()->route('admin.dashboard')
            ->with('toast', "Aduan {$complaint->reference_no} ditandakan sebagai SELESAI (Resolved)!");
    }

    // Technician accepts or resolves a complaint from the unit page
    public function unitAction(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'unit_action_type' => ['required', Rule::in(['accept', 'resolve'])],
            'unit_key'         => ['required', 'exists:units,slug'],
        ]);

        $unit = Unit::where('slug', $data['unit_key'])->firstOrFail();
        $user = auth()->user();

        // A unit worker may only act inside their own unit
        abort_if($user->isUnitWorker() && $user->unit_id !== $unit->id, 403);

        $complaint->unit_id = $unit->id;

        if ($data['unit_action_type'] === 'resolve') {
            $complaint->status = 'Resolved';
            $note = "Kerja pembaikan telah selesai dilaksanakan oleh {$unit->technician_label}.";
            $toast = "Aduan {$complaint->reference_no} ditandakan SELESAI oleh {$unit->technician_label}!";
        } else {
            $complaint->status = 'In Progress';
            $note = "Diterima oleh {$unit->technician_label}. Pemeriksaan dan kerja pembaikan sedang dijalankan di lokasi.";
            $toast = "Aduan {$complaint->reference_no} diterima oleh {$unit->technician_label} (In Progress)!";
        }

        $complaint->save();
        $this->addNote($complaint, $note);

        return redirect()->route('admin.units', ['unit' => $unit->slug])->with('toast', $toast);
    }

    private function addNote(Complaint $complaint, string $remarks): void
    {
        ComplaintResponse::create([
            'complaint_id' => $complaint->id,
            'admin_id'     => auth()->id(),
            'remarks'      => $remarks,
        ]);
    }

    // Units with the number of active and total complaints
    private function unitsWithCounts()
    {
        return Unit::orderBy('id')->get()->each(function (Unit $unit) {
            $unit->total_cases = Complaint::forUnit($unit)->count();
            $unit->active_cases = Complaint::forUnit($unit)->whereNotIn('status', ['Resolved', 'Rejected'])->count();
        });
    }

    // Real counts of Fakulti vs Kolej complaints for the bar chart
    private function chartData(string $period): array
    {
        $rows = Complaint::with('location:id,scope')->get(['id', 'location_id', 'created_at']);

        if ($period === 'yearly') {
            $years = range(now()->year - 4, now()->year);
            $labels = array_map(fn ($y) => $y === now()->year ? "$y (Semasa)" : (string) $y, $years);
            $keyOf = fn ($c) => $c->created_at->year;
            $keys = $years;
        } elseif ($period === 'quarter') {
            $labels = ['Suku 1 (Jan–Mac)', 'Suku 2 (Apr–Jun)', 'Suku 3 (Jul–Sep)', 'Suku 4 (Okt–Dis)'];
            $keyOf = fn ($c) => (int) ceil($c->created_at->month / 3);
            $keys = [1, 2, 3, 4];
            $rows = $rows->filter(fn ($c) => $c->created_at->year === now()->year);
        } else {
            $labels = ['Jan', 'Feb', 'Mac', 'Apr', 'Mei', 'Jun', 'Jul', 'Ogo', 'Sep', 'Okt', 'Nov', 'Dis'];
            $keyOf = fn ($c) => $c->created_at->month;
            $keys = range(1, 12);
            $rows = $rows->filter(fn ($c) => $c->created_at->year === now()->year);
        }

        $count = fn (string $scope, $key) => $rows
            ->filter(fn ($c) => $c->location->scope === $scope && $keyOf($c) === $key)
            ->count();

        return [
            'labels'  => $labels,
            'fakulti' => array_map(fn ($k) => $count('Fakulti', $k), $keys),
            'kolej'   => array_map(fn ($k) => $count('Kolej Kediaman', $k), $keys),
        ];
    }
}
