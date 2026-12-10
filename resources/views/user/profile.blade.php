@extends('layouts.portal')
@section('title', 'Profil')
@section('content')
<div class="flex-grow">
<main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- PAGE F: USER PROFILE -->
            <section class="max-w-2xl space-y-4">
                <h2 class="text-xl font-extrabold">Profil Pengguna UiTM</h2>
                <div class="bg-white dark:bg-[#161229] p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-purple-800 text-amber-300 font-extrabold text-2xl flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-extrabold text-lg">{{ auth()->user()->name }}</h3>
                            <p class="text-xs text-purple-600 dark:text-amber-400 font-bold">
                                {!! auth()->user()->role === 'staff' ? 'Staf Akademik / Pentadbiran (Staff)' : 'Pelajar UiTM (Student)' !!}
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs">
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                            <span class="text-[10px] font-extrabold uppercase text-slate-400">No. Matrik / No. Staf</span>
                            <p class="font-mono font-extrabold text-sm mt-0.5">{{ auth()->user()->matric_no }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                            <span class="text-[10px] font-extrabold uppercase text-slate-400">Fakulti / Jabatan</span>
                            <p class="font-bold mt-0.5">{{ auth()->user()->faculty }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                            <span class="text-[10px] font-extrabold uppercase text-slate-400">E-mel Rasmi UiTM</span>
                            <p class="font-bold mt-0.5">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                            <span class="text-[10px] font-extrabold uppercase text-slate-400">No. Telefon</span>
                            <p class="font-bold mt-0.5">{{ auth()->user()->phone }}</p>
                        </div>
                    </div>
                </div>
            </section>

</main>
</div>
@include('partials.modals')
@endsection
