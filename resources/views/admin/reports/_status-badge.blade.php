@php
    $statusMap = [
        'pending' => 'status-warning',
        'in_progress' => 'status-maintenance',
        'rejected' => 'status-down',
        'resolved' => 'status-online',
    ];
@endphp
<span class="badge-status {{ $statusMap[$status] ?? 'status-warning' }}">{{ str($status)->replace('_', ' ')->title() }}</span>
