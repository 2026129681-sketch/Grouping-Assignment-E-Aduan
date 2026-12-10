@if ($detItem ?? null)
    <div class="fixed inset-0 z-50 bg-slate-950/75 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 max-w-lg w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                <div>
                    <span class="font-mono text-xs font-extrabold text-purple-600">{{ $detItem->reference_no }}</span>
                    <h3 class="font-extrabold text-base mt-0.5">{{ $detItem->title }}</h3>
                </div>
                <a href="{{ $closeUrl }}" class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></a>
            </div>
            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><span class="text-[10px] text-slate-400 font-bold uppercase">Kawasan</span><p class="font-extrabold">{{ $detItem->scope }}</p></div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><span class="text-[10px] text-slate-400 font-bold uppercase">Status</span><p class="font-extrabold">{{ $detItem->status }}</p></div>
                <div class="col-span-2 p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><span class="text-[10px] text-slate-400 font-bold uppercase">Lokasi</span><p class="font-extrabold">{{ $detItem->location_name }} — {{ $detItem->room }}</p></div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><span class="text-[10px] text-slate-400 font-bold uppercase">Pengadu</span><p class="font-bold">{{ $detItem->reporter_name }}</p></div>
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950"><span class="text-[10px] text-slate-400 font-bold uppercase">Juruteknik</span><p class="font-bold">{{ $detItem->technician_label }}</p></div>
            </div>
            <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 text-xs">
                <p>{{ $detItem->description }}</p>
                <p class="text-[11px] text-purple-600 font-bold pt-1">Lampiran: {{ $detItem->attachment_name }}</p>
            </div>
            <div class="p-3.5 rounded-xl bg-purple-500/10 border border-purple-500/20 text-xs">
                <span class="text-[10px] text-purple-600 font-extrabold uppercase">Catatan Admin:</span>
                <p class="font-semibold mt-0.5">{{ $detItem->admin_note }}</p>
            </div>
            <div class="flex justify-end gap-2">
                <a href="{{ route('complaints.pdf', $detItem) }}" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-extrabold">Muat Turun PDF</a>
                <a href="{{ $closeUrl }}" class="px-4 py-2 rounded-xl bg-slate-200 dark:bg-slate-800 text-xs font-bold">Tutup</a>
            </div>
        </div>
    </div>
@endif

@if ($editItem ?? null)
    <div class="fixed inset-0 z-50 bg-slate-950/75 flex items-center justify-center p-4">
        <form method="POST" action="{{ route('complaints.update', $editItem) }}" class="bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 max-w-md w-full p-6 space-y-4 shadow-2xl">
            @csrf
            @method('PUT')
            <h3 class="font-extrabold text-base">Kemas Kini Aduan <span class="text-purple-500 font-mono">{{ $editItem->reference_no }}</span></h3>
            <div>
                <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Tajuk Aduan</label>
                <input name="title" type="text" required value="{{ $editItem->title }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 text-xs font-semibold">
            </div>
            <div>
                <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Blok / No. Bilik</label>
                <input name="room" type="text" required value="{{ $editItem->room }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 text-xs font-semibold">
            </div>
            <div>
                <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Keterangan</label>
                <textarea name="description" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 text-xs font-semibold">{{ $editItem->description }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('complaints.index') }}" class="py-2.5 rounded-xl bg-slate-200 dark:bg-slate-800 text-xs font-bold text-center">Batal</a>
                <button type="submit" class="py-2.5 rounded-xl bg-purple-800 text-white text-xs font-extrabold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endif

@if ($admItem ?? null)
    <div class="fixed inset-0 z-50 bg-slate-950/75 flex items-center justify-center p-4">
        <form method="POST" action="{{ route('admin.complaints.update', $admItem) }}" class="bg-white dark:bg-[#161229] rounded-2xl border border-slate-200 dark:border-slate-800 max-w-md w-full p-6 space-y-4 shadow-2xl">
            @csrf
            @method('PATCH')
            <h3 class="font-extrabold text-base">Tindakan Admin: <span class="font-mono text-amber-500">{{ $admItem->reference_no }}</span></h3>
            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 text-xs">
                <p class="font-extrabold">{{ $admItem->title }}</p>
                <p class="text-slate-400">{{ $admItem->scope }} — {{ $admItem->location_name }}</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Status Aduan</label>
                    <select name="status" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 text-xs font-bold">
                        @foreach (\App\Models\Complaint::STATUSES as $st)
                            <option value="{!! $st !!}" {!! $admItem->status === $st ? 'selected' : '' !!}>{!! $st !!}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Tugaskan Juruteknik</label>
                    <select name="unit_id" class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 text-xs font-bold">
                        <option value="">Belum Ditugaskan</option>
@foreach ($units as $u)
<option value="{{ $u->id }}" @selected($admItem->unit_id == $u->id)>{{ $u->technician_label }}</option>
@endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-extrabold uppercase text-slate-400 mb-1">Catatan Tindakan Rasmi</label>
                <textarea name="remarks" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 text-xs font-semibold">{{ $admItem->admin_note }}</textarea>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('admin.dashboard') }}" class="py-2.5 rounded-xl bg-slate-200 dark:bg-slate-800 text-xs font-bold text-center">Batal</a>
                <button type="submit" class="py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold">Simpan &amp; Kemas Kini</button>
            </div>
        </form>
    </div>
@endif
