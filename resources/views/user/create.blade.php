@extends('layouts.portal')
@section('title', 'Buat Aduan')
@section('content')
<div class="flex-grow">
<main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            <!-- PAGE B: CREATE COMPLAINT -->
            <section class="max-w-3xl mx-auto">
                <div class="bg-white dark:bg-[#161229] rounded-3xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 shadow-sm space-y-5">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-full bg-purple-500/10 text-purple-700">Borang Digital e-Aduan</span>
                        <h2 class="text-xl font-extrabold mt-1.5">Hantar Laporan Kerosakan Baharu</h2>
                    </div>

                    <form method="POST" action="{{ route('complaints.store') }}" class="space-y-4" enctype="multipart/form-data">
                        @csrf
                        @if ($errors->any())
                            <div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-500 text-xs font-bold space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-2">1. Pilih Kawasan Aduan *</label>
                            <input type="hidden" id="comp-scope" name="comp_scope" value="{{ $initialScope }}">
                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" id="scope-btn-fakulti" onclick="setComplaintScope('Fakulti')" class="p-3.5 rounded-2xl border-2 {!! $initialScope === 'Fakulti' ? 'border-purple-600 bg-purple-600/10 text-purple-700 font-extrabold' : 'border-slate-200 text-slate-500 font-bold' !!} text-xs flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-building-columns"></i><span>Fakulti / Akademik</span>
                                </button>
                                <button type="button" id="scope-btn-kolej" onclick="setComplaintScope('Kolej Kediaman')" class="p-3.5 rounded-2xl border-2 {!! $initialScope === 'Kolej Kediaman' ? 'border-amber-500 bg-amber-500/10 text-amber-600 font-extrabold' : 'border-slate-200 text-slate-500 font-bold' !!} text-xs flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-bed"></i><span>Kolej Kediaman</span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label id="comp-location-label" class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">2. Pilih Nama Lokasi *</label>
                                <select id="comp-location-name" name="location_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-bold">
                                    @php $locList = $locations[$initialScope === 'Kolej Kediaman' ? 'Kolej Kediaman' : 'Fakulti'] ?? collect(); @endphp
                                    @foreach ($locList as $loc)
                                        <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>{{ $loc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">3. Blok / Aras / No. Bilik *</label>
                                <input name="room" type="text" required value="{{ old('room') }}" placeholder="Contoh: Blok A, Makmal 3 / Bilik 204" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">4. Kategori Kerosakan *</label>
                                <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-bold">
<option value="">-- Pilih kategori --</option>
@foreach ($categories as $cat)
<option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
@endforeach
</select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">5. Tahap Keutamaan *</label>
                                <select name="priority" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-bold">
                                    <option value="Biasa">Biasa (Tindakan 1-3 Hari)</option>
                                    <option value="Segera">Segera (Mengganggu Kuliah/Penginapan)</option>
                                    <option value="Kritikal">Kritikal / Kecemasan (Bahaya Keselamatan)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">6. Tajuk Ringkas Kerosakan *</label>
                            <input name="title" type="text" required value="{{ old('title') }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">7. Keterangan Terperinci Kerosakan *</label>
                            <textarea name="description" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">{{ old('description') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">8. No. Telefon *</label>
                                <input name="phone" type="tel" required value="{{ old('phone', auth()->user()->phone) }}" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-xs font-semibold">
                            </div>
                            <div>
                                <label class="block text-[11px] font-extrabold uppercase text-slate-500 mb-1">9. Lampiran Foto / PDF (Pilihan, maks 2MB)</label>
                                <input name="attachment" type="file" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-purple-100 file:text-purple-800 file:font-bold">
                            </div>
                        </div>

                        <div class="pt-3 flex items-center justify-end gap-2.5">
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-xs font-bold">Batal</a>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-purple-800 hover:bg-purple-700 text-white text-xs font-extrabold">Hantar Aduan Rasmi</button>
                        </div>
                    </form>
                </div>
            </section>

@push('scripts')
<script>
    const LOCATIONS_JS = @json($locationsJs);
    function setComplaintScope(scopeName) {
        document.getElementById('comp-scope').value = scopeName;
        const sel = document.getElementById('comp-location-name');
        sel.innerHTML = '';
        (LOCATIONS_JS[scopeName] || []).forEach(l => sel.add(new Option(l.name, l.id)));
        const on = {Fakulti: 'p-3.5 rounded-2xl border-2 border-purple-600 bg-purple-600/10 text-purple-700 font-extrabold text-xs flex items-center justify-center gap-2', 'Kolej Kediaman': 'p-3.5 rounded-2xl border-2 border-amber-500 bg-amber-500/10 text-amber-600 font-extrabold text-xs flex items-center justify-center gap-2'};
        const off = 'p-3.5 rounded-2xl border-2 border-slate-200 text-slate-500 font-bold text-xs flex items-center justify-center gap-2';
        document.getElementById('scope-btn-fakulti').className = scopeName === 'Fakulti' ? on.Fakulti : off;
        document.getElementById('scope-btn-kolej').className = scopeName === 'Kolej Kediaman' ? on['Kolej Kediaman'] : off;
    }
</script>
@endpush

</main>
</div>
@include('partials.modals')
@endsection
