@extends('layouts.app', ['title' => 'Dashboard Admin'])

@section('content')
    @php
        $onlineWebsites = collect($websites)->where('status', 'Online')->count();
        $onlineServers = collect($servers)->where('status', 'Online')->count();
        $totalServices = max(count($websites) + count($servers), 1);
        $healthyServices = $onlineWebsites + $onlineServers;
        $healthScore = (int) round(($healthyServices / $totalServices) * 100);
        $expiryItems = collect($websites)->map(fn ($item) => ['type' => 'Website'] + $item)
            ->merge(collect($servers)->map(fn ($item) => ['type' => 'Server'] + $item))
            ->filter(fn ($item) => filled($item['expiry'] ?? null) && ($item['expiry'] ?? '-') !== '-')
            ->take(5);
        $statusClass = fn ($status) => match (strtolower($status ?? '')) {
            'online' => 'status-online',
            'maintenance' => 'status-maintenance',
            'down' => 'status-down',
            default => 'status-warning',
        };
        $icons = ['Website' => 'globe', 'Server' => 'server', 'Database' => 'database', 'Report' => 'file-text'];
        $trendItems = collect($serviceTrend ?? []);
    @endphp

    <section class="control-panel mb-8 p-6 text-white">
        <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-cyan-200">Infrastructure Control Center</p>
                <h1 class="mt-3 text-3xl font-bold tracking-tight text-white">Selamat datang, {{ auth()->user()->name }}</h1>
                    <p class="mt-2 max-w-3xl text-slate-300">{{ $healthyServices }} dari {{ $totalServices }} layanan website dan server berada dalam kondisi normal hari ini. Snapshot terakhir {{ $lastCheckedAt?->format('d M Y H:i') ?? 'belum tersedia' }}.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.websites.index') }}" class="inline-flex items-center gap-2 rounded-md bg-white px-4 py-2.5 text-sm font-bold text-slate-950 shadow-sm hover:bg-slate-100">
                    <x-lucide name="globe" class="h-4 w-4" />
                    Website
                </a>
                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-2 rounded-md border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-bold text-white hover:bg-white/15">
                    <x-lucide name="file-text" class="h-4 w-4" />
                    Review Report
                </a>
            </div>
        </div>
    </section>

    <section class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($statistics as $item)
            @php
                $tone = match ($item['tone'] ?? 'sky') {
                    'emerald' => 'bg-emerald-500',
                    'violet' => 'bg-violet-500',
                    'rose' => 'bg-rose-500',
                    default => 'bg-blue-600',
                };
            @endphp
            <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="h-1.5 {{ $tone }}"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between gap-4">
                        <span class="grid h-11 w-11 place-items-center rounded-md bg-slate-50 text-slate-600">
                            <x-lucide :name="$icons[$item['label']] ?? 'activity'" class="h-5 w-5" />
                        </span>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600">
                            <x-lucide name="arrow-up-right" class="h-3.5 w-3.5" />
                            Stable
                        </span>
                    </div>
                    <p class="mt-5 text-sm font-semibold text-slate-500">{{ $item['label'] }}</p>
                    <div class="mt-2 flex items-end justify-between gap-3">
                        <strong class="text-4xl font-bold text-slate-950">{{ $item['value'] }}</strong>
                        <span class="badge-status status-online">{{ $item['status'] }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1fr_.9fr]">
        <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Overall Service Health</p>
                    <h2 class="mt-2 text-2xl font-bold">Kondisi layanan saat ini</h2>
                    <p class="mt-2 max-w-xl text-sm text-slate-600">Skor dihitung dari status website dan server yang sedang online.</p>
                </div>
                <div class="health-ring">
                    <span>{{ $healthScore }}%</span>
                </div>
            </div>
            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-md bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Website online</p>
                    <p class="mt-2 text-2xl font-bold text-slate-950">{{ $onlineWebsites }}/{{ count($websites) }}</p>
                </div>
                <div class="rounded-md bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Server online</p>
                    <p class="mt-2 text-2xl font-bold text-slate-950">{{ $onlineServers }}/{{ count($servers) }}</p>
                </div>
                <div class="rounded-md bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Report aktif</p>
                    <p class="mt-2 text-2xl font-bold text-slate-950">{{ $reports->count() }}</p>
                </div>
            </div>
        </article>

        <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wide text-blue-700">7-Day Status Trend</p>
                    <h2 class="mt-2 text-2xl font-bold">Stabilitas layanan</h2>
                </div>
                <span class="badge-status status-online">Monitoring</span>
            </div>
            <div class="service-trend mt-6" aria-label="Trend status layanan 7 hari">
                @foreach ($trendItems as $trend)
                    <span title="{{ $trend['date'] }} - {{ $trend['score'] }}%" style="height: {{ max(8, $trend['score']) }}%"></span>
                @endforeach
            </div>
            <div class="mt-4 flex justify-between text-xs font-semibold text-slate-500">
                @forelse ($trendItems as $trend)
                    <span>{{ $trend['label'] }}</span>
                @empty
                    <span>Belum ada snapshot monitoring.</span>
                @endforelse
            </div>
        </article>
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[.95fr_1.05fr]">
        <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold">Expiration Monitoring</h2>
                    <p class="mt-1 text-sm text-slate-600">Aset yang perlu dipantau dari sisi masa aktif.</p>
                </div>
                <span class="badge-status status-warning">{{ $notifications->count() }} warning</span>
            </div>
            <div class="mt-5 space-y-4">
                @forelse ($expiryItems as $item)
                    @php
                        $daysLeft = max(now()->diffInDays(\Illuminate\Support\Carbon::parse($item['expiry']), false), 0);
                        $progress = max(8, min(100, (int) round(($daysLeft / 90) * 100)));
                        $barColor = $daysLeft <= 30 ? 'background: var(--warning)' : 'background: var(--online)';
                    @endphp
                    <div>
                        <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                            <span class="font-bold text-slate-950">{{ $item['name'] }}</span>
                            <span class="text-slate-500">{{ $item['type'] }} - {{ $daysLeft }} hari</span>
                        </div>
                        <div class="status-bar">
                            <span style="width: {{ $progress }}%; {{ $barColor }}"></span>
                        </div>
                    </div>
                @empty
                    <div class="rounded-md bg-slate-50 p-4 text-sm text-slate-500">Belum ada data expired yang perlu ditampilkan.</div>
                @endforelse
            </div>
        </article>

        <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold">Latest Tickets</h2>
                    <p class="mt-1 text-sm text-slate-600">Report aktif yang menunggu keputusan atau tindak lanjut.</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="text-sm font-bold text-blue-700">Lihat semua</a>
            </div>
            <div class="mt-5 space-y-3">
                @forelse ($reports as $report)
                    <a class="flex items-start justify-between gap-4 rounded-md border border-slate-200 bg-slate-50 p-4 hover:border-blue-200 hover:bg-blue-50" href="{{ route('admin.reports.show', $report) }}">
                        <span>
                            <span class="block font-semibold text-slate-950">{{ $report->title }}</span>
                            <span class="mt-1 block text-sm text-slate-600">{{ str($report->type)->title() }} - urgency {{ str($report->urgency)->title() }} - {{ $report->user?->name ?? '-' }}</span>
                        </span>
                        @include('admin.reports._status-badge', ['status' => $report->status])
                    </a>
                @empty
                    <div class="rounded-md border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500">
                        Tidak ada report aktif yang perlu ditindaklanjuti.
                    </div>
                @endforelse
            </div>
        </article>
    </section>

    <section class="mt-8 grid gap-6 xl:grid-cols-[1.4fr_.8fr]">
        <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold">Service Inventory</h2>
                    <p class="mt-1 text-sm text-slate-600">Ringkasan website terbaru beserta koneksi aset terkait.</p>
                </div>
                <a href="{{ route('admin.websites.index') }}" class="text-sm font-bold text-blue-700">Master modul</a>
            </div>
            <div class="mt-5 overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">Alamat</th>
                            <th class="px-5 py-3">Database</th>
                            <th class="px-5 py-3">Expired</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($websites as $website)
                            <tr>
                                <td class="px-5 py-4 font-medium text-slate-950">{{ $website['name'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $website['address'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $website['database'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $website['expiry'] }}</td>
                                <td class="px-5 py-4">
                                    <span class="badge-status {{ $statusClass($website['status']) }}">{{ $website['status'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </article>

        <article class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold">System Activity</h2>
            <div class="mt-5 space-y-5">
                @forelse ($notifications as $notification)
                    <form class="timeline-item" method="POST" action="{{ route('notifications.read', $notification) }}">
                        @csrf
                        <button class="text-left" type="submit">
                            <span class="block font-bold text-slate-950">{{ $notification->title }}</span>
                            <span class="mt-1 block text-sm text-slate-600">{{ $notification->message }}</span>
                        </button>
                    </form>
                @empty
                    <div class="timeline-item">
                        <p class="font-bold text-slate-950">Monitoring normal</p>
                        <p class="mt-1 text-sm text-slate-600">Belum ada notifikasi baru yang perlu dibaca.</p>
                    </div>
                @endforelse
            </div>
        </article>
    </section>
@endsection
