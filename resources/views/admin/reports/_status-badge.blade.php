@php
    $statusMap = [
        'pending' => 'bg-amber-100 text-amber-700',
        'in_progress' => 'bg-sky-100 text-sky-700',
        'rejected' => 'bg-rose-100 text-rose-700',
        'resolved' => 'bg-emerald-100 text-emerald-700',
    ];
@endphp
<span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusMap[$status] ?? 'bg-slate-100 text-slate-700' }}">{{ str($status)->replace('_', ' ')->title() }}</span>
