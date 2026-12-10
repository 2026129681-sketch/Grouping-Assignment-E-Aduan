@extends('layouts.portal')
@section('title', 'Portal Aduan')
@section('content')
    <div class="flex-grow flex flex-col">
        <section id="top" class="uitm-hero-pattern text-white py-12 sm:py-16 px-4 sm:px-6 relative overflow-hidden">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-bold text-amber-300">
                        <i class="fa-solid fa-building-columns"></i>
                        <span>Portal Rasmi Pengurusan Aduan Fasiliti &amp; Kolej UiTM</span>
                    </div>
                    <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold leading-tight tracking-tight">
                        Salurkan Aduan Kerosakan <span class="text-amber-300">Fakulti &amp; Kolej Kediaman</span> Secara Pantas &amp; Telus.
                    </h1>
                    <p class="text-xs sm:text-sm text-purple-100/90 max-w-2xl leading-relaxed">
                        Platform digital bersepadu untuk pelajar dan staf UiTM melaporkan kerosakan elektrik, penyaman udara, paip, rangkaian Wi-Fi, dan fasiliti kampus serta memantau status tindakan juruteknik secara masa nyata.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <button type="button" onclick="openLoginModal()" class="px-6 py-3.5 rounded-2xl bg-amber-400 hover:bg-amber-300 text-purple-950 font-extrabold text-xs sm:text-sm shadow-xl flex items-center gap-2.5 transition-all">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Log Masuk &amp; Buat Aduan</span>
                        </button>
                        <a href="#soalan-lazim-ai" class="px-5 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs sm:text-sm flex items-center gap-2 transition-all">
                            <i class="fa-solid fa-robot text-amber-300"></i>
                            <span>Tanya Pembantu AI</span>
                        </a>
                    </div>
                </div>

                <!-- Quick Public Reference Tracker -->
                <div id="semak-pantas" class="lg:col-span-5">
                    <div class="bg-white dark:bg-[#17132b] text-slate-900 dark:text-slate-100 rounded-3xl p-6 sm:p-7 shadow-2xl border border-white/20 space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full bg-purple-100 dark:bg-purple-900/50 text-purple-800 dark:text-amber-300">Semakan Awam</span>
                                <h2 class="text-base sm:text-lg font-extrabold mt-1.5">Semak Status Aduan Pantas</h2>
                            </div>
                            <div class="w-11 h-11 rounded-2xl bg-purple-800 text-amber-300 flex items-center justify-center text-lg">
                                <i class="fa-solid fa-magnifying-glass-location"></i>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            Masukkan nombor rujukan aduan anda (contoh: <button type="button" onclick="document.getElementById('quick-track-input').value='ADU-2026-101'" class="font-mono font-bold text-purple-700 dark:text-amber-400 underline">ADU-2026-101</button>) untuk semakan segera.
                        </p>
                        <form method="POST" action="{{ route('track') }}" class="space-y-3">
                            @csrf
                            <div class="relative">
                                <i class="fa-solid fa-hashtag absolute left-3.5 top-3.5 text-slate-400 text-xs"></i>
                                <input id="quick-track-input" name="quick_track_input" type="text" required value="{{ $quickTrackCode }}" placeholder="Contoh: ADU-2026-101" class="w-full pl-9 pr-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-mono font-bold uppercase focus:border-purple-600 outline-none">
                            </div>
                            <button type="submit" class="w-full py-3 rounded-2xl bg-purple-800 hover:bg-purple-700 text-white font-extrabold text-xs shadow-lg transition-all">
                                Semak Rekod Aduan
                            </button>
                        </form>

                        @if ($quickTrackResult === 'NOT_FOUND')
                            <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-xs text-rose-500 font-bold">
                                <i class="fa-solid fa-circle-exclamation mr-1"></i> No. Rujukan <strong>{{ $quickTrackCode }}</strong> tidak dijumpai dalam rekod sistem.
                            </div>
                        @elseif ($quickTrackResult instanceof \App\Models\Complaint)
                            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono font-extrabold text-purple-700 dark:text-amber-400">{{ $quickTrackResult->reference_no }}</span>
                                    <x-status-badge :status="$quickTrackResult->status" />
                                </div>
                                <p class="font-bold">{{ $quickTrackResult->title }}</p>
                                <p class="text-[11px] text-slate-500">{{ $quickTrackResult->scope }} &bull; {{ $quickTrackResult->location_name }} ({{ $quickTrackResult->room }})</p>
                                <div class="pt-1.5 border-t border-slate-200 dark:border-slate-800 text-[11px]">
                                    <span class="font-bold text-purple-700 dark:text-amber-300">Tindakan:</span> {{ $quickTrackResult->admin_note }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section id="kategori-aduan" class="max-w-7xl mx-auto w-full px-4 sm:px-6 py-10">
            <div class="text-center max-w-2xl mx-auto mb-7">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-purple-700 dark:text-amber-400">Skop Perkhidmatan Kampus</span>
                <h2 class="text-xl sm:text-2xl font-extrabold mt-1">Liputan Aduan Fasiliti &amp; Penginapan UiTM</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-purple-600/10 text-purple-700 flex items-center justify-center"><i class="fa-solid fa-graduation-cap"></i></div>
                    <h3 class="font-extrabold text-sm">Bangunan Fakulti</h3>
                    <p class="text-xs text-slate-500">Dewan kuliah, makmal komputer, bilik tutorial, projektor AV, dan ruang pejabat akademik.</p>
                </div>
                <div class="bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/15 text-amber-600 flex items-center justify-center"><i class="fa-solid fa-bed"></i></div>
                    <h3 class="font-extrabold text-sm">Kolej Kediaman</h3>
                    <p class="text-xs text-slate-500">Bilik penginapan pelajar, lampu, kipas siling, soket elektrik, katil, almari, dan tandas blok.</p>
                </div>
                <div class="bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-sky-500/15 text-sky-600 flex items-center justify-center"><i class="fa-solid fa-snowflake"></i></div>
                    <h3 class="font-extrabold text-sm">Mekanikal &amp; HVAC</h3>
                    <p class="text-xs text-slate-500">Kerosakan penyaman udara berpusat, unit split aircond, sistem pengudaraan, dan lif kampus.</p>
                </div>
                <div class="bg-white dark:bg-[#161229] p-5 rounded-2xl border border-slate-200/80 dark:border-slate-800 space-y-2.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/15 text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-wifi"></i></div>
                    <h3 class="font-extrabold text-sm">ICT &amp; Rangkaian</h3>
                    <p class="text-xs text-slate-500">Capaian Wi-Fi UiTM, port rangkaian makmal, sistem siar raya, dan kelengkapan pengajaran pintar.</p>
                </div>
            </div>
        </section>

        <!-- FAQ & AI Assistant -->
        <section id="soalan-lazim-ai" class="max-w-7xl mx-auto w-full px-4 sm:px-6 pb-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-5 bg-white dark:bg-[#161229] rounded-3xl border border-slate-200 dark:border-slate-800 p-6 space-y-4">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full bg-amber-400/20 text-amber-700">Soalan Lazim (FAQ)</span>
                        <h2 class="text-lg font-extrabold mt-1.5">Panduan Pantas Pengguna</h2>
                    </div>
                    <div class="space-y-2.5 text-xs">
                        <details class="rounded-2xl border border-slate-200 dark:border-slate-800 p-3.5" open>
                            <summary class="font-extrabold cursor-pointer">1. Bagaimanakah cara log masuk dan menghantar aduan?</summary>
                            <p class="mt-2 text-slate-600 dark:text-slate-300">Klik butang <strong>Log Masuk</strong> di bahagian atas kanan, pilih kategori pengguna anda (<strong>Student</strong>, <strong>Staff</strong>, atau <strong>Admin</strong>), dan masukkan No. Matrik/No. Staf.</p>
                        </details>
                        <details class="rounded-2xl border border-slate-200 dark:border-slate-800 p-3.5">
                            <summary class="font-extrabold cursor-pointer">2. Berapa lama tempoh tindakan pembaikan fasiliti?</summary>
                            <p class="mt-2 text-slate-600 dark:text-slate-300">Kes <strong>Kritikal</strong> (&le; 4 jam), kes <strong>Segera</strong> (&le; 24 jam), dan penyelenggaraan <strong>Biasa</strong> (1&ndash;3 hari bekerja).</p>
                        </details>
                        <details class="rounded-2xl border border-slate-200 dark:border-slate-800 p-3.5">
                            <summary class="font-extrabold cursor-pointer">3. Bolehkah membuat aduan untuk Fakulti dan Kolej?</summary>
                            <p class="mt-2 text-slate-600 dark:text-slate-300">Ya! Anda boleh memilih skop kawasan sama ada <strong>Fakulti</strong> atau <strong>Kolej Kediaman</strong> di dalam borang aduan.</p>
                        </details>
                    </div>
                </div>

                <!-- PHP AI Chatbot -->
                <div class="lg:col-span-7 bg-white dark:bg-[#161229] rounded-3xl border border-purple-200 dark:border-purple-900/60 flex flex-col overflow-hidden shadow-lg">
                    <div class="px-5 py-4 bg-gradient-to-r from-purple-950 via-purple-800 to-indigo-900 text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-amber-400 text-purple-950 flex items-center justify-center text-lg"><i class="fa-solid fa-robot"></i></div>
                            <div>
                                <h3 class="font-extrabold text-sm">Pembantu Maya AI e-Aduan UiTM</h3>
                                <p class="text-[11px] text-purple-200">Tanya apa sahaja tentang prosedur aduan, SLA &amp; akaun kampus</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('ai.reset') }}">
                            @csrf
                            <button type="submit" class="px-2.5 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-[11px] font-bold">Reset</button>
                        </form>
                    </div>

                    <div class="p-5 flex-grow space-y-3 overflow-y-auto max-h-[290px] bg-slate-50/70 dark:bg-[#110d22] text-xs">
                        <div class="flex items-start gap-2.5">
                            <div class="w-7 h-7 rounded-lg bg-purple-800 text-amber-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-robot text-[11px]"></i></div>
                            <div class="bg-white dark:bg-[#221b42] border border-slate-200/80 dark:border-slate-700/80 rounded-2xl rounded-tl-none p-3.5 max-w-[85%]">
                                <p class="font-bold text-purple-800 dark:text-amber-300">Salam Sejahtera Warga UiTM!</p>
                                <p class="text-slate-600 dark:text-slate-300 mt-1">Sila taip soalan anda mengenai aduan kerosakan fakulti, kolej kediaman, atau ID demo log masuk.</p>
                            </div>
                        </div>

                        @foreach ($aiHistory as $chat)
                            <div class="flex justify-end">
                                <div class="bg-purple-800 text-white rounded-2xl rounded-tr-none px-4 py-2.5 max-w-[82%]">{{ $chat['q'] }}</div>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <div class="w-7 h-7 rounded-lg bg-purple-800 text-amber-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-robot text-[11px]"></i></div>
                                <div class="bg-white dark:bg-[#221b42] border border-slate-200/80 dark:border-slate-700/80 rounded-2xl rounded-tl-none p-3.5 max-w-[85%] text-slate-700 dark:text-slate-200">{!! $chat['a'] !!}</div>
                            </div>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('ai.ask') }}" class="p-3.5 border-t border-slate-200 dark:border-slate-800 flex items-center gap-2">
                        @csrf
                        <input name="ai_question" type="text" required placeholder="Taip soalan anda kepada AI e-Aduan UiTM..." class="flex-grow px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs outline-none">
                        <button type="submit" class="px-4 py-2.5 rounded-xl bg-purple-800 hover:bg-purple-700 text-white text-xs font-extrabold">Hantar</button>
                    </form>
                </div>
            </div>
        </section>

        <footer class="mt-auto border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-[#130f26] py-6 px-4 text-center text-xs text-slate-500">
            <p class="font-bold text-slate-700 dark:text-slate-300">e-Aduan UiTM &bull; Bahagian Pengurusan Fasiliti &amp; Kolej Kediaman</p>
        </footer>
    </div>

@include('partials.auth-modal')
@endsection
