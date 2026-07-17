<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HKTekno Public Status</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    @php
        $services = collect($websites)->map(fn ($item) => ['kind' => 'Website', 'icon' => 'globe'] + $item)
            ->merge(collect($servers)->map(fn ($item) => ['kind' => 'Server', 'icon' => 'server', 'address' => 'Operational service'] + $item));
        $onlineCount = $services->where('status', 'Online')->count();
        $incidentCount = $services->where('status', '!=', 'Online')->count();
        $overallNormal = $incidentCount === 0;
        $statusClass = fn ($status) => match (strtolower($status ?? '')) {
            'online' => 'status-online',
            'maintenance' => 'status-maintenance',
            'down' => 'status-down',
            default => 'status-warning',
        };
        $uptimeItems = collect($uptimeSummary ?? [])->filter(fn ($item) => in_array($item['category'], ['website', 'server'], true));
    @endphp

    <div class="public-status-shell">
        <header class="mx-auto flex max-w-7xl flex-col gap-5 px-5 py-8 text-white sm:px-8 lg:flex-row lg:items-center lg:justify-between">
            <a href="{{ route('display.index') }}" class="flex items-center gap-3">
                <span class="hk-logo-mark"><span>HK</span></span>
                <span>
                    <span class="block text-lg font-bold text-white">HKTekno Status</span>
                    <span class="block text-xs font-semibold uppercase tracking-wide text-cyan-200">Public Monitoring Screen</span>
                </span>
            </a>
            <div class="flex flex-wrap items-center gap-3">
                <span class="badge-status {{ $overallNormal ? 'status-online' : 'status-warning' }}">{{ $overallNormal ? 'All Systems Operational' : $incidentCount.' Incident Active' }}</span>
                <span class="rounded-md border border-white/15 bg-white/10 px-4 py-2 text-sm font-semibold text-slate-200">Last update {{ $lastCheckedAt?->format('d M Y H:i') ?? now()->format('d M Y H:i') }}</span>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 pb-8 sm:px-8">
            <section class="control-panel p-7 text-white">
                <div class="relative z-10 grid gap-8 lg:grid-cols-[1.2fr_.8fr] lg:items-center">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-cyan-200">Infrastructure Health</p>
                        <h1 class="mt-4 text-4xl font-bold tracking-tight text-white">{{ $overallNormal ? 'Semua layanan utama berjalan normal' : 'Ada layanan yang membutuhkan perhatian' }}</h1>
                        <p class="mt-3 max-w-2xl text-slate-300">Status publik ini menampilkan kondisi operasional layanan HKTekno tanpa data internal sensitif.</p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3 lg:grid-cols-1">
                        <div class="rounded-md border border-white/10 bg-white/10 p-4">
                            <p class="text-sm text-slate-300">Operational services</p>
                            <p class="mt-2 text-3xl font-bold text-white">{{ $onlineCount }}</p>
                        </div>
                        <div class="rounded-md border border-white/10 bg-white/10 p-4">
                            <p class="text-sm text-slate-300">Incidents</p>
                            <p class="mt-2 text-3xl font-bold text-white">{{ $incidentCount }}</p>
                        </div>
                        <div class="rounded-md border border-white/10 bg-white/10 p-4">
                            <p class="text-sm text-slate-300">Categories</p>
                            <p class="mt-2 text-3xl font-bold text-white">2</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mt-8 grid gap-6 lg:grid-cols-[.75fr_1.25fr]">
                <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Service Categories</p>
                    <h2 class="mt-2 text-2xl font-bold">Uptime summary</h2>
                    <div class="mt-6 space-y-5">
                        @forelse ($uptimeItems as $item)
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span class="font-bold text-slate-950">{{ $item['label'] }}</span>
                                    <span class="font-semibold text-slate-500">{{ $item['uptime'] }}% uptime</span>
                                </div>
                                <div class="status-bar">
                                    <span style="width: {{ $item['uptime'] }}%; background: {{ $item['uptime'] >= 90 ? 'var(--online)' : 'var(--warning)' }}"></span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada snapshot uptime.</p>
                        @endforelse
                    </div>
                </article>

                <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Live Services</p>
                            <h2 class="mt-2 text-2xl font-bold">Operational status</h2>
                        </div>
                        <span class="text-sm font-semibold text-slate-500">{{ $services->count() }} public services</span>
                    </div>
                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        @foreach ($services as $service)
                            <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                                <div class="flex items-start justify-between gap-4">
                                    <span class="grid h-10 w-10 place-items-center rounded-md bg-white text-slate-600 shadow-sm">
                                        <x-lucide :name="$service['icon']" class="h-5 w-5" />
                                    </span>
                                    <span class="badge-status {{ $statusClass($service['status']) }}">{{ $service['status'] }}</span>
                                </div>
                                <p class="mt-4 font-bold text-slate-950">{{ $service['name'] }}</p>
                                <p class="mt-1 text-sm text-slate-600">{{ $service['kind'] }} service</p>
                            </div>
                        @endforeach
                    </div>
                </article>
            </section>

            <section class="mt-8 rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Incident History</p>
                        <h2 class="mt-2 text-2xl font-bold">Update terbaru</h2>
                    </div>
                    <span class="text-sm font-semibold text-slate-500">Auto refresh ready</span>
                </div>
                <div class="mt-6 space-y-5">
                    @forelse ($services->where('status', '!=', 'Online') as $service)
                        <div class="timeline-item">
                            <p class="font-bold text-slate-950">{{ $service['name'] }} sedang {{ strtolower($service['status']) }}</p>
                            <p class="mt-1 text-sm text-slate-600">{{ now()->format('d M Y H:i') }} - Tim operasional sedang memantau layanan {{ strtolower($service['kind']) }}.</p>
                        </div>
                    @empty
                        <div class="timeline-item">
                            <p class="font-bold text-slate-950">Tidak ada incident aktif</p>
                            <p class="mt-1 text-sm text-slate-600">{{ now()->format('d M Y H:i') }} - Semua kategori layanan berada dalam kondisi operasional.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </main>

        <footer class="mx-auto flex max-w-7xl justify-end px-5 pb-8 text-sm sm:px-8">
            <a class="font-semibold text-slate-500 hover:text-blue-700" href="{{ route('login') }}">Staff login</a>
        </footer>
    </div>
</body>
</html>
