<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $complaint->reference_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        .bar { height: 8px; background: #4c1d95; margin-bottom: 14px; }
        h1 { font-size: 20px; margin: 0; color: #3b0764; }
        h2 { font-size: 14px; border-bottom: 2px solid #4c1d95; padding-bottom: 4px; margin-top: 20px; color: #3b0764; }
        .meta { color: #666; margin: 4px 0 12px; }
        table.info { width: 100%; border-collapse: collapse; }
        table.info td { padding: 6px; border-bottom: 1px solid #eee; vertical-align: top; }
        table.info td.label { width: 28%; color: #666; }
        .desc { line-height: 1.5; white-space: pre-line; }
        .note { border-left: 3px solid #7c3aed; padding-left: 8px; margin-bottom: 10px; }
        .small { color: #777; font-size: 10px; }
    </style>
</head>
<body>
    <div class="bar"></div>
    <h1>Aduan {{ $complaint->reference_no }}</h1>
    <div class="meta">Dijana oleh {{ $generatedBy }} pada {{ now()->format('d M Y, h:i A') }}</div>

    <h2>Maklumat Aduan</h2>
    <table class="info">
        <tr><td class="label">Tajuk</td><td>{{ $complaint->title }}</td></tr>
        <tr><td class="label">Status</td><td><strong>{{ $complaint->status }}</strong></td></tr>
        <tr><td class="label">Keutamaan</td><td>{{ $complaint->priority }}</td></tr>
        <tr><td class="label">Kategori</td><td>{{ $complaint->category_name }}</td></tr>
        <tr><td class="label">Kawasan</td><td>{{ $complaint->scope }}</td></tr>
        <tr><td class="label">Lokasi</td><td>{{ $complaint->location_name }}, {{ $complaint->room }}</td></tr>
        <tr><td class="label">Pengadu</td><td>{{ $complaint->reporter_name }} ({{ $complaint->reporter_matric }}), {{ $complaint->phone }}</td></tr>
        <tr><td class="label">Juruteknik</td><td>{{ $complaint->technician_label }}</td></tr>
        <tr><td class="label">Tarikh dihantar</td><td>{{ $complaint->submitted_at_label }}</td></tr>
        <tr><td class="label">Lampiran</td><td>{{ $complaint->attachment_name }}</td></tr>
    </table>

    <h2>Keterangan Kerosakan</h2>
    <p class="desc">{{ $complaint->description }}</p>

    <h2>Catatan Tindakan</h2>
    @forelse ($complaint->responses as $response)
        <div class="note">
            <div>{{ $response->remarks }}</div>
            <div class="small">{{ $response->admin->name }}, {{ $response->created_at->format('d M Y, h:i A') }}</div>
        </div>
    @empty
        <p class="small">Belum ada catatan tindakan.</p>
    @endforelse
</body>
</html>
