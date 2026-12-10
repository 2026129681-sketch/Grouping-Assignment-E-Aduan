@extends('layouts.portal')
@section('title', 'Semakan Aduan')
@section('content')
<div class="flex-grow">
<main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- PAGE D: ADMIN DASHBOARD -->
            <section class="space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-amber-400/20 text-amber-600">Panel Pentadbir Fasiliti UiTM</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold mt-1">Pusat Semakan &amp; Pengurusan Aduan</h2>
                    </div>
                    <a href="{{ route('complaints.export', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-extrabold flex items-center gap-2 no-print"><i class="fa-solid fa-file-pdf"></i> Eksport Laporan (PDF)</a>
                </div>

                <!-- 5 KPI Cards -->
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
                    <div class="bg-white dark:bg-[#161229] p-4 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <span class="text-[10px] font-extrabold uppercase text-slate-400">Jumlah Semua Aduan</span>
                        <p class="text-2xl font-extrabold mt-1">{!! $totAll !!}</p>
                    </div>
                    <div class="bg-white dark:bg-[#161229] p-4 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <span class="text-[10px] font-extrabold uppercase text-purple-500">Aduan Fakulti</span>
                        <p class="text-2xl font-extrabold text-purple-600 mt-1">{!! $totFak !!}</p>
                    </div>
                    <div class="bg-white dark:bg-[#161229] p-4 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <span class="text-[10px] font-extrabold uppercase text-amber-500">Aduan Kolej</span>
                        <p class="text-2xl font-extrabold text-amber-500 mt-1">{!! $totKol !!}</p>
                    </div>
                    <div class="bg-white dark:bg-[#161229] p-4 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <span class="text-[10px] font-extrabold uppercase text-sky-500">Dalam Tindakan</span>
                        <p class="text-2xl font-extrabold text-sky-500 mt-1">{!! $totProg !!}</p>
                    </div>
                    <div class="col-span-2 lg:col-span-1 bg-white dark:bg-[#161229] p-4 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <span class="text-[10px] font-extrabold uppercase text-emerald-500">Selesai Baiki</span>
                        <p class="text-2xl font-extrabold text-emerald-500 mt-1">{!! $totRes !!}</p>
                    </div>
                </div>

                <!-- Analytics Graph with Monthly / Quarter / Yearly Links -->
                <div class="bg-white dark:bg-[#161229] p-5 sm:p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4 no-print">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-purple-700 dark:text-amber-400">
                                <i class="fa-solid fa-chart-column mr-1.5"></i>Statistik Aduan Fakulti vs Kolej Kediaman
                            </h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Paparan Trend: <strong>{!! strtoupper(e($chartPeriod)) !!}</strong></p>
                        </div>
                        <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 gap-1">
                            @foreach (['monthly' => 'Monthly', 'quarter' => 'Quarter', 'yearly' => 'Yearly'] as $pKey => $pLbl)
                                <a href="{{ route('admin.dashboard', ['period' => $pKey]) }}" class="px-3 py-1.5 rounded-lg text-xs {!! $chartPeriod === $pKey ? 'font-extrabold bg-purple-800 text-white' : 'font-bold text-slate-500' !!}">
                                    {!! $pLbl !!}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="relative w-full h-64 sm:h-72">
                        <canvas id="adminAnalyticsChart"></canvas>
                    </div>
                </div>

                <!-- Live Unit Workload & Priority Triage -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 no-print">
                    <div class="lg:col-span-7 bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-3">
                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-purple-700 dark:text-amber-400">
                            <i class="fa-solid fa-helmet-safety mr-1.5"></i>Status Beban Tugas Juruteknik (Klik Buka Unit)
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
@foreach ($units as $dept)
                                <a href="{{ route('admin.units', ['unit' => $dept->slug]) }}" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200/80 dark:border-slate-800 hover:border-purple-600 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="font-extrabold text-xs truncate">{{ $dept->technician_name }}</p>
                                        <p class="text-[10px] text-slate-400 truncate">{{ $dept->name }}</p>
                                    </div>
                                    <span class="shrink-0 text-[10px] font-extrabold px-2.5 py-1 rounded-full {!! $dept->active_cases > 0 ? 'bg-amber-500/15 text-amber-600' : 'bg-emerald-500/15 text-emerald-600' !!}">
                                        {!! $dept->active_cases !!} Kes Aktif
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="lg:col-span-5 bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-col justify-between gap-3">
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-rose-500">Saringan Pantas Keutamaan &amp; SLA</h3>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
@foreach ($levels as $lv)
                                <a href="{{ route('admin.dashboard', ['priority' => $lv['key']]) }}" class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 {!! $admPriority === $lv['key'] ? 'ring-2 ring-purple-600' : '' !!}">
                                    <span class="text-[10px] font-extrabold uppercase text-{!! $lv['color'] !!}-500">{!! $lv['key'] !!}</span>
                                    <p class="text-xl font-extrabold mt-0.5">{!! $lv['count'] !!}</p>
                                    <p class="text-[10px] text-slate-400">SLA {!! $lv['sla'] !!}</p>
                                </a>
                            @endforeach
                        </div>
                        <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">Penapis Aktif: <strong>{{ $admPriority }}</strong></span>
                            <a href="{{ route('admin.dashboard') }}" class="font-bold text-purple-600 hover:underline">Reset Tapisan</a>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <form method="GET" class="bg-white dark:bg-[#161229] p-4 rounded-2xl border border-slate-200 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-4 gap-3 no-print">
                    <input name="q" type="text" value="{{ request('q') }}" placeholder="Cari ID, No. Matrik, Nama, Juruteknik..." class="sm:col-span-2 px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                    <select name="scope" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-bold">
                        <option value="All" {!! $admScope === 'All' ? 'selected' : '' !!}>Semua Kawasan</option>
                        <option value="Fakulti" {!! $admScope === 'Fakulti' ? 'selected' : '' !!}>Fakulti Sahaja</option>
                        <option value="Kolej Kediaman" {!! $admScope === 'Kolej Kediaman' ? 'selected' : '' !!}>Kolej Kediaman Sahaja</option>
                    </select>
                    <select name="status" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-bold">
                        @foreach (['All' => 'Semua Status', 'Pending' => 'Pending', 'In Progress' => 'In Progress', 'Resolved' => 'Resolved', 'Rejected' => 'Rejected'] as $sVal => $sLbl)
                            <option value="{!! $sVal !!}" {!! $admStatus === $sVal ? 'selected' : '' !!}>{!! $sLbl !!}</option>
                        @endforeach
                    </select>
                </form>

                <!-- Admin Master Table -->
                <div class="bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 overflow-x-auto">
                    <table class="w-full text-left text-xs min-w-[860px]">
                        <thead class="border-b border-slate-200 dark:border-slate-800 text-[10px] uppercase text-slate-400 bg-slate-50/70 dark:bg-slate-950/60">
                            <tr>
                                <th class="py-3.5 px-4">No. Aduan</th>
                                <th class="py-3.5 px-4">Pengadu</th>
                                <th class="py-3.5 px-4">Kawasan &amp; Lokasi</th>
                                <th class="py-3.5 px-4">Masalah &amp; Keutamaan</th>
                                <th class="py-3.5 px-4">Juruteknik / Unit</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right no-print">Tindakan Admin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach ($filteredAdmin as $c)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                    <td class="py-3.5 px-4 align-top">
                                        <span class="font-mono font-extrabold text-purple-700 dark:text-amber-400">{{ $c->reference_no }}</span>
                                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $c->submitted_at_label }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <p class="font-bold">{{ $c->reporter_name }}</p>
                                        <p class="text-[11px] font-mono text-slate-500">{{ $c->reporter_matric }} &bull; <span class="font-bold text-purple-600">{{ $c->reporter_role }}</span></p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full {!! $c->scope === 'Fakulti' ? 'bg-purple-500/15 text-purple-700' : 'bg-amber-500/15 text-amber-700' !!}">{{ $c->scope }}</span>
                                        <p class="font-bold mt-1 max-w-[190px]">{{ $c->location_name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $c->room }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <p class="font-bold max-w-[200px]">{{ $c->title }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $c->category_name }} &bull; <span class="font-extrabold {!! $c->priority === 'Kritikal' ? 'text-rose-500' : 'text-amber-500' !!}">{{ $c->priority }}</span></p>
                                    </td>
                                    <td class="py-3.5 px-4 align-top">
                                        <span class="text-[11px] font-semibold text-emerald-600 dark:text-emerald-400">{{ $c->technician_label }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 align-top"><x-status-badge :status="$c->status" /></td>
                                    <td class="py-3.5 px-4 align-top text-right whitespace-nowrap space-x-1 no-print">
                                        <a href="{{ route('admin.dashboard', ['detail' => $c->reference_no]) }}" class="inline-block px-2.5 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold" title="Butiran"><i class="fa-solid fa-eye"></i></a>
                                        @if ($c->status !== 'Resolved')
                                            <form method="POST" action="{{ route('admin.complaints.complete', $c) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-sky-500/15 text-sky-600 hover:bg-sky-600 hover:text-white text-xs font-extrabold" title="Selesai Pantas"><i class="fa-solid fa-check"></i></button>
                                            </form>
                                        @endif
                                        <a href="{{ route('admin.dashboard', ['manage' => $c->reference_no]) }}" class="inline-block px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold">Urus</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="no-print">{{ $filteredAdmin->links() }}</div>
</section>
@push('scripts')
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('adminAnalyticsChart');
        if (!ctx || typeof Chart === 'undefined') return;
        const chart = @json($chart);
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chart.labels,
                datasets: [
                    { label: 'Aduan Fakulti & Akademik', data: chart.fakulti, backgroundColor: '#6d28d9', borderRadius: 6 },
                    { label: 'Aduan Kolej Kediaman', data: chart.kolej, backgroundColor: '#f59e0b', borderRadius: 6 }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });
    });
</script>
@endpush

</main>
</div>
@include('partials.modals')
@endsection
