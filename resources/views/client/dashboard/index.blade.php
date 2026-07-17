@extends('layouts.app', ['title' => 'Dashboard Client'])

@section('content')
    @php
        $services = collect($websites)->map(fn ($item) => ['kind' => 'Website', 'icon' => 'globe'] + $item)
            ->merge(collect($servers)->map(fn ($item) => ['kind' => 'Server', 'icon' => 'server', 'address' => 'Managed infrastructure', 'server' => '-'] + $item));
        $normalServices = $services->where('status', 'Online')->count();
        $totalServices = max($services->count(), 1);
        $statusClass = fn ($status) => match (strtolower($status ?? '')) {
            'online' => 'status-online',
            'maintenance' => 'status-maintenance',
            'down' => 'status-down',
            default => 'status-warning',
        };
        $reportGroups = collect($reports)->groupBy(fn ($report) => strtolower($report['status'] ?? '-'));
    @endphp

    <section class="mb-8 grid gap-6 lg:grid-cols-[1.35fr_.65fr]">
        <div class="control-panel p-6 text-white">
            <div class="relative z-10">
                <p class="text-sm font-semibold uppercase tracking-wide text-cyan-200">Client Service Center</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-white">Halo, {{ auth()->user()->name }}</h1>
                <p class="mt-2 max-w-2xl text-slate-300">{{ $normalServices }} dari {{ $totalServices }} layanan kamu berjalan normal. Pantau status dan update report dari satu tempat.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('client.reports.create') }}" class="inline-flex items-center gap-2 rounded-md bg-white px-4 py-2.5 text-sm font-bold text-slate-950 shadow-sm hover:bg-slate-100">
                        <x-lucide name="plus" class="h-4 w-4" />
                        Buat Pengaduan
                    </a>
                    <a href="{{ route('client.reports.index') }}" class="inline-flex items-center gap-2 rounded-md border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-bold text-white hover:bg-white/15">
                        <x-lucide name="file-text" class="h-4 w-4" />
                        My Reports
                    </a>
                </div>
            </div>
        </div>

        <aside class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Important Alerts</p>
                    <h2 class="mt-2 text-xl font-bold">{{ $notifications->count() }} notifikasi</h2>
                </div>
                <span class="grid h-12 w-12 place-items-center rounded-md bg-amber-50 text-amber-600">
                    <x-lucide name="bell" class="h-5 w-5" />
                </span>
            </div>
            <div class="mt-5 space-y-3">
                @forelse ($notifications->take(3) as $notification)
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                        @csrf
                        <button class="w-full rounded-md border border-slate-200 bg-slate-50 p-3 text-left hover:border-amber-200 hover:bg-amber-50" type="submit">
                            <span class="block font-bold text-slate-950">{{ $notification->title }}</span>
                            <span class="mt-1 block text-sm text-slate-600">{{ $notification->message }}</span>
                        </button>
                    </form>
                @empty
                    <div class="rounded-md bg-slate-50 p-3 text-sm text-slate-500">Belum ada alert baru.</div>
                @endforelse
            </div>
        </aside>
    </section>

    <section class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($statistics as $item)
            <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-semibold text-slate-500">{{ $item['label'] }}</p>
                <div class="mt-3 flex items-end justify-between gap-3">
                    <strong class="text-4xl font-bold text-slate-950">{{ $item['value'] }}</strong>
                    <span class="badge-status status-online">{{ $item['status'] }}</span>
                </div>
            </article>
        @endforeach
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.35fr_.65fr]">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wide text-blue-700">My Services</p>
                    <h2 class="mt-2 text-2xl font-bold">Status layanan</h2>
                    <p class="mt-1 text-sm text-slate-600">Ringkasan aset yang terhubung dengan layanan kamu.</p>
                </div>
                <span class="badge-status status-online">{{ $normalServices }}/{{ $totalServices }} normal</span>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @foreach ($services->take(6) as $service)
                    <article class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                        <div class="flex items-start justify-between gap-4">
                            <span class="grid h-11 w-11 place-items-center rounded-md bg-white text-slate-600 shadow-sm">
                                <x-lucide :name="$service['icon']" class="h-5 w-5" />
                            </span>
                            <span class="badge-status {{ $statusClass($service['status']) }}">{{ $service['status'] }}</span>
                        </div>
                        <h3 class="mt-4 font-bold text-slate-950">{{ $service['name'] }}</h3>
                        <p class="mt-1 text-sm text-slate-600">{{ $service['kind'] }} - {{ $service['address'] ?? 'Managed infrastructure' }}</p>
                        <p class="mt-4 flex items-center gap-2 text-xs font-semibold text-slate-500">
                            <x-lucide name="clock" class="h-4 w-4" />
                            Last checked {{ now()->format('H:i') }}
                        </p>
                    </article>
                @endforeach
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Report Progress</p>
                <h2 class="mt-2 text-xl font-bold">Perkembangan pengaduan</h2>
                <div class="mt-5 space-y-4">
                    @foreach ([
                        'Pending' => ['pending', 'menunggu'],
                        'In Progress' => ['in progress', 'diproses'],
                        'Resolved' => ['resolved', 'selesai'],
                    ] as $label => $keys)
                        @php $count = collect($keys)->sum(fn ($key) => ($reportGroups[$key] ?? collect())->count()); @endphp
                        <div>
                            <div class="mb-2 flex justify-between text-sm">
                                <span class="font-semibold text-slate-700">{{ $label }}</span>
                                <span class="font-bold text-slate-950">{{ $count }}</span>
                            </div>
                            <div class="status-bar">
                                <span style="width: {{ max(8, min(100, $count * 28)) }}%; background: var(--accent)"></span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Recent Reports</p>
                        <h2 class="mt-2 text-xl font-bold">Pengaduan terbaru</h2>
                    </div>
                    <a href="{{ route('client.reports.index') }}" class="text-sm font-bold text-blue-700">Lihat</a>
                </div>
                <div class="mt-5 space-y-4">
                    @foreach ($reports as $report)
                        <div class="timeline-item">
                            <p class="font-bold text-slate-950">{{ $report['title'] }}</p>
                            <p class="text-sm text-slate-500">{{ $report['type'] }} - {{ $report['urgency'] }} - {{ $report['status'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </section>
@endsection
