@php($classes = $status === 'published' ? 'status-online' : 'status-warning')
<span class="badge-status {{ $classes }}">{{ str($status)->title() }}</span>
