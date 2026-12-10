@extends('layouts.portal')
@section('title', 'Senarai Aduan Saya')
@section('content')
<div class="flex-grow">
<main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- PAGE C: USER COMPLAINTS LIST -->
            <section class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-extrabold">Senarai Aduan Saya</h2>
                        <p class="text-xs text-slate-500">Semak status tindakan, kemas kini aduan Pending, atau cetak laporan.</p>
                    </div>
                    <div class="flex items-center gap-2 no-print">
                        <a href="{{ route('complaints.export', request()->query()) }}" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs font-extrabold flex items-center gap-1.5"><i class="fa-solid fa-file-pdf"></i> Eksport PDF</a>
                        <a href="{{ route('complaints.create') }}" class="px-4 py-2.5 rounded-xl bg-purple-800 hover:bg-purple-700 text-white text-xs font-extrabold">+ Aduan Baharu</a>
                    </div>
                </div>

                <form method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3 no-print">
                    <input name="q" type="text" value="{{ request('q') }}" placeholder="Cari No. Aduan, lokasi, atau tajuk..." class="sm:col-span-2 px-4 py-2.5 rounded-xl bg-white dark:bg-[#161229] border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                    <select name="status" onchange="this.form.submit()" class="px-4 py-2.5 rounded-xl bg-white dark:bg-[#161229] border border-slate-200 dark:border-slate-800 text-xs font-bold">
                        @foreach (['All' => 'Semua Status', 'Pending' => 'Pending', 'In Progress' => 'In Progress', 'Resolved' => 'Resolved', 'Rejected' => 'Rejected'] as $val => $lbl)
                            <option value="{!! $val !!}" {!! $statusFilter === $val ? 'selected' : '' !!}>{!! $lbl !!}</option>
                        @endforeach
                    </select>
                </form>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
@if ($complaints->isEmpty())
                        <div class="col-span-full bg-white dark:bg-[#161229] p-8 rounded-2xl border border-slate-200 dark:border-slate-800 text-center text-xs text-slate-400">Tiada aduan dijumpai.</div>
@else
@foreach ($complaints as $c)
                        <div class="bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-extrabold text-purple-700 dark:text-amber-400">{{ $c->reference_no }}</span>
                                    <x-status-badge :status="$c->status" />
                                </div>
                                <h3 class="font-extrabold text-sm">{{ $c->title }}</h3>
                                <p class="text-[11px] text-slate-500"><strong>{{ $c->scope }}:</strong> {{ $c->location_name }} ({{ $c->room }})</p>
                                <p class="text-xs text-slate-600 dark:text-slate-300">{{ $c->description }}</p>
                            </div>
                            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[10px] text-slate-400">{{ $c->submitted_at_label }}</span>
                                <div class="flex items-center gap-1.5 no-print">
                                    <a href="{{ route('complaints.index', ['detail' => $c->reference_no]) }}" class="px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold hover:bg-purple-800 hover:text-white">Butiran</a>
                                    @if ($c->status === 'Pending')
                                        <a href="{{ route('complaints.index', ['edit' => $c->reference_no]) }}" class="px-3 py-1.5 rounded-xl bg-amber-500/15 text-amber-600 text-xs font-bold">Edit</a>
                                        <form method="POST" action="{{ route('complaints.destroy', $c) }}" class="inline" onsubmit="return confirm('Padam aduan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500/15 text-rose-500 text-xs font-bold hover:bg-rose-600 hover:text-white">Padam</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
@endforeach
@endif
                </div>
                <div class="no-print">{{ $complaints->links() }}</div>
</section>

</main>
</div>
@include('partials.modals')
@endsection
