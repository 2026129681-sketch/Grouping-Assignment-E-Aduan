@extends('layouts.portal')
@section('title', 'Pengguna & Juruteknik')
@section('content')
<div class="flex-grow">
<main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- PAGE E: USERS & TECHNICIANS -->
            <section class="space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold">Direktori Pengguna &amp; Unit Teknikal UiTM</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-7 bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 overflow-x-auto">
                        <table class="w-full text-left text-xs min-w-[480px]">
                            <thead class="border-b border-slate-200 dark:border-slate-800 text-[10px] uppercase text-slate-400">
                                <tr>
                                    <th class="py-3 px-4">No. Matrik / Staf</th>
                                    <th class="py-3 px-4">Nama Penuh</th>
                                    <th class="py-3 px-4">Peranan</th>
                                    <th class="py-3 px-4">No. Telefon</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                                @foreach ($users as $u)
                                    <tr>
                                        <td class="py-3 px-4 font-mono font-bold text-purple-700">{{ $u->matric_no }}</td>
                                        <td class="py-3 px-4 font-bold">{{ $u->name }}</td>
                                        <td class="py-3 px-4 uppercase text-[10px] font-extrabold">{{ $u->role }}</td>
                                        <td class="py-3 px-4 text-slate-500">{{ $u->phone }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="lg:col-span-5 bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-2.5 text-xs">
                        <h3 class="font-extrabold text-xs uppercase text-slate-400">Unit Juruteknik Fasiliti UiTM</h3>
                        @foreach ($units as $t)
                            <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                                <div>
                                    <p class="font-extrabold">{{ $t->technician_name }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $t->name }} &bull; {{ $t->technician_phone }}</p>
                                </div>
                                <span class="text-[10px] font-extrabold px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600">{{ $t->duty_status }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
</main>
</div>
@include('partials.modals')
@endsection
