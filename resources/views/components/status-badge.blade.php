@props(['status'])
@php
    $map = [
        'Resolved'    => ['bg-emerald-500/15 text-emerald-600 dark:text-emerald-400', 'fa-circle-check'],
        'In Progress' => ['bg-sky-500/15 text-sky-600 dark:text-sky-400', 'fa-spinner'],
        'Rejected'    => ['bg-rose-500/15 text-rose-600 dark:text-rose-400', 'fa-ban'],
    ];
    [$cls, $icon] = $map[$status] ?? ['bg-amber-500/15 text-amber-600 dark:text-amber-400', 'fa-clock'];
@endphp
<span class="inline-flex items-center gap-1 text-[10px] font-extrabold px-2.5 py-1 rounded-full {{ $cls }}"><i class="fa-solid {{ $icon }}"></i> {{ $status }}</span>
