@php
    $statusMap = [
        'online' => 'status-online',
        'down' => 'status-down',
        'maintenance' => 'status-maintenance',
        'discontinued' => 'status-expired',
    ];
@endphp

<span class="badge-status {{ $statusMap[$status] ?? 'status-warning' }}">
    {{ str($status)->replace('_', ' ')->title() }}
</span>
