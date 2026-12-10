@extends('layouts.portal')
@section('title', 'Dashboard')
@section('content')
<div class="flex-grow">
<main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- PAGE A: USER DASHBOARD -->
            <section class="space-y-6">
                <div class="bg-white dark:bg-[#161229] rounded-3xl border border-slate-200 dark:border-slate-800 p-6">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b border-slate-100 dark:border-slate-800">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full bg-purple-500/10 text-purple-700 dark:text-amber-300">
                                {!! auth()->user()->role === 'staff' ? 'Staf UiTM' : 'Pelajar UiTM' !!} ({{ auth()->user()->matric_no }})
                            </span>
                            <h2 class="text-xl sm:text-2xl font-extrabold mt-1.5">Selamat Datang, <span class="text-purple-700 dark:text-amber-400">{{ auth()->user()->name }}</span></h2>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            <a href="{{ route('complaints.create', ['scope' => 'Fakulti']) }}" class="px-4 py-2.5 rounded-xl bg-purple-800 hover:bg-purple-700 text-white text-xs font-extrabold flex items-center gap-2">
                                <i class="fa-solid fa-building-columns text-amber-300"></i><span>+ Aduan Fakulti</span>
                            </a>
                            <a href="{{ route('complaints.create', ['scope' => 'Kolej Kediaman']) }}" class="px-4 py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-purple-950 text-xs font-extrabold flex items-center gap-2">
                                <i class="fa-solid fa-bed"></i><span>+ Aduan Kolej</span>
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 pt-5">
                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200/70 dark:border-slate-800">
                            <span class="text-[10px] font-extrabold uppercase text-slate-400">Jumlah Aduan Saya</span>
                            <p class="text-2xl font-extrabold mt-1">{!! $cntTotal !!}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200/70 dark:border-slate-800">
                            <span class="text-[10px] font-extrabold uppercase text-amber-500">Menunggu Semakan</span>
                            <p class="text-2xl font-extrabold text-amber-500 mt-1">{!! $cntPending !!}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200/70 dark:border-slate-800">
                            <span class="text-[10px] font-extrabold uppercase text-sky-500">Sedang Dibaiki</span>
                            <p class="text-2xl font-extrabold text-sky-500 mt-1">{!! $cntProgress !!}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-950/70 border border-slate-200/70 dark:border-slate-800">
                            <span class="text-[10px] font-extrabold uppercase text-emerald-500">Selesai Baiki</span>
                            <p class="text-2xl font-extrabold text-emerald-500 mt-1">{!! $cntResolved !!}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-[#161229] rounded-3xl border border-slate-200 dark:border-slate-800 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                        <h3 class="font-extrabold text-sm">Rekod Aduan Terkini Saya</h3>
                        <a href="{{ route('complaints.index') }}" class="text-xs font-extrabold text-purple-700 dark:text-amber-400 hover:underline">Lihat Semua &rarr;</a>
                    </div>
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
@if ($recent->isEmpty())
                            <div class="p-8 text-center text-xs text-slate-400">Tiada rekod aduan lagi.</div>
@else
@foreach ($recent as $c)
                            <div class="p-4 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-extrabold text-purple-700 dark:text-amber-400">{{ $c->reference_no }}</span>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800">{{ $c->scope }}</span>
                                        <span class="text-[11px] text-slate-400">{{ $c->submitted_at_label }}</span>
                                    </div>
                                    <p class="font-bold text-xs sm:text-sm">{{ $c->title }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $c->location_name }} &bull; {{ $c->room }}</p>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <x-status-badge :status="$c->status" />
                                    <a href="{{ route('complaints.index', ['detail' => $c->reference_no]) }}" class="px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-purple-800 hover:text-white text-xs font-bold">Semak</a>
                                </div>
                            </div>
@endforeach
@endif
                    </div>
                </div>
            </section>

</main>
</div>
@include('partials.modals')
@endsection
