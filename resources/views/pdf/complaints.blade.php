<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Aduan</title>
    {{-- DomPDF does not understand Tailwind, so plain CSS is used here --}}
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        .bar { height: 6px; background: #4c1d95; margin-bottom: 10px; }
        h1 { font-size: 17px; margin: 0 0 3px; color: #3b0764; }
        .meta { color: #666; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #3b0764; color: #fff; text-align: left; padding: 5px; }
        td { border-bottom: 1px solid #ddd; padding: 5px; vertical-align: top; }
        tr:nth-child(even) td { background: #f8f7fc; }
        .footer { margin-top: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="bar"></div>
    <h1>e-Aduan UiTM: Laporan Aduan Fasiliti &amp; Kolej Kediaman</h1>
    <div class="meta">
        Dijana oleh {{ $generatedBy }} pada {{ now()->format('d M Y, h:i A') }}
        @if (request('q')) | Carian: "{{ request('q') }}" @endif
        @if (request('scope') && request('scope') !== 'All') | Kawasan: {{ request('scope') }} @endif
        @if (request('status') && request('status') !== 'All') | Status: {{ request('status') }} @endif
        @if (request('priority') && request('priority') !== 'All') | Keutamaan: {{ request('priority') }} @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>No. Rujukan</th>
                <th>Tajuk</th>
                <th>Pengadu</th>
                <th>Lokasi</th>
                <th>Kategori</th>
                <th>Keutamaan</th>
                <th>Juruteknik</th>
                <th>Status</th>
                <th>Tarikh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($complaints as $c)
                <tr>
                    <td>{{ $c->reference_no }}</td>
                    <td>{{ $c->title }}</td>
                    <td>{{ $c->reporter_name }}<br>{{ $c->reporter_matric }}</td>
                    <td>{{ $c->scope }}<br>{{ $c->location_name }}<br>{{ $c->room }}</td>
                    <td>{{ $c->category_name }}</td>
                    <td>{{ $c->priority }}</td>
                    <td>{{ $c->technician_label }}</td>
                    <td>{{ $c->status }}</td>
                    <td>{{ $c->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center">Tiada aduan dijumpai.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Jumlah: {{ $complaints->count() }} aduan</div>
</body>
</html>
