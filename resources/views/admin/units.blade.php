@extends('layouts.portal')
@section('title', 'Aduan Mengikut Unit')
@section('content')
<div class="flex-grow">
<main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- PAGE E2: UNIT WORKSPACE -->
            <section class="space-y-5">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-0.5 rounded-md bg-purple-500/15 text-purple-700">Meja Kerja Unit Penyelenggaraan</span>
                    <h2 class="text-xl sm:text-2xl font-extrabold mt-1">Portal Aduan Mengikut Unit Teknikal</h2>
                </div>

                @if (!auth()->user()->isUnitWorker())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
@foreach ($units as $dept)
@php $isSel = $dept->slug === $selectedUnitKey; @endphp
                        <a href="{{ route('admin.units', ['unit' => $dept->slug]) }}" class="p-4 rounded-2xl border-2 text-left flex flex-col justify-between gap-2 {!! $isSel ? 'border-purple-700 bg-purple-900/10' : 'border-slate-200 dark:border-slate-800 bg-white dark:bg-[#161229]' !!}">
                            <div class="flex items-center justify-between">
                                <span class="w-8 h-8 rounded-xl {!! $dept->badge_class !!} flex items-center justify-center text-sm"><i class="fa-solid {{ $dept->icon }}"></i></span>
                                <span class="text-[10px] font-extrabold px-2.5 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800">{!! $dept->active_cases !!} Aktif / {!! $dept->total_cases !!} Jumlah</span>
                            </div>
                            <div>
                                <p class="font-extrabold text-xs">{{ $dept->name }}</p>
                                <p class="text-[11px] text-slate-500">{{ $dept->technician_name }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
                @endif

                <div class="bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-12 h-12 rounded-2xl {!! $activeDept->badge_class !!} flex items-center justify-center text-lg shrink-0">
                            <i class="fa-solid {{ $activeDept->icon }}"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-purple-700">Meja Kerja Pekerja Unit</span>
                            <h3 class="text-base sm:text-lg font-extrabold">{{ $activeDept->name }}</h3>
                            <p class="text-xs text-slate-500">Ketua Unit: <strong>{{ $activeDept->technician_name }}</strong> ({{ $activeDept->technician_phone }})</p>
                        </div>
                    </div>
                    <span class="px-3.5 py-2 rounded-xl bg-slate-100 dark:bg-slate-900 text-xs font-extrabold">
                        Jumlah Aduan Masuk: <span class="text-purple-700">{!! $unitComplaints->count() !!}</span>
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
@if ($unitComplaints->isEmpty())
                        <div class="col-span-full bg-white dark:bg-[#161229] p-8 rounded-2xl border border-slate-200 dark:border-slate-800 text-center text-xs text-slate-400">Tiada aduan masuk bagi unit ini buat masa ini.</div>
@else
@foreach ($unitComplaints as $c)
                        <div class="bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-extrabold text-purple-700">{{ $c->reference_no }}</span>
                                        <span class="text-[10px] font-extrabold px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-600">{{ $c->priority }}</span>
                                    </div>
                                    <x-status-badge :status="$c->status" />
                                </div>
                                <h4 class="font-extrabold text-sm">{{ $c->title }}</h4>
                                <p class="text-[11px] text-slate-500"><strong>{{ $c->scope }}:</strong> {{ $c->location_name }} ({{ $c->room }})</p>
                                <p class="text-xs text-slate-600 dark:text-slate-300">{{ $c->description }}</p>
                                <div class="p-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 text-[11px]">
                                    <p>Pengadu: <strong>{{ $c->reporter_name }}</strong> ({{ $c->phone }})</p>
                                    <p>Status Tugasan: <strong class="text-emerald-600">{{ $c->technician_label }}</strong></p>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-2">
                                <span class="text-[10px] text-slate-400">{{ $c->submitted_at_label }}</span>
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.units', ['unit' => $activeDept->slug, 'detail' => $c->reference_no]) }}" class="px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold">Butiran</a>
                                    @if ($c->status !== 'Resolved')
                                        <form method="POST" action="{{ route('admin.units.action', $c) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="unit_action_type" value="accept">
                                            <input type="hidden" name="unit_key" value="{{ $activeDept->slug }}">
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-extrabold">Terima &amp; Baiki</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.units.action', $c) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="unit_action_type" value="resolve">
                                            <input type="hidden" name="unit_key" value="{{ $activeDept->slug }}">
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold">Selesai</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
@endforeach
@endif
                </div>
            </section>
</main>
</div>
@include('partials.modals')
@endsection
