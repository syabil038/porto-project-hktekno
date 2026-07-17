@extends('layouts.app', ['title' => $title])

@section('content')
    @php
        $statusClass = fn ($status) => match ($status) {
            'online' => 'status-online',
            'maintenance' => 'status-maintenance',
            'down' => 'status-down',
            'expired' => 'status-expired',
            default => 'status-warning',
        };
    @endphp

    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">{{ $eyebrow }}</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $title }}</h1>
            <p class="mt-2 max-w-2xl text-slate-600">{{ $description }}</p>
        </div>
        <a href="{{ route('client.reports.create', ['type' => match ($type) {
            'websites' => 'website',
            'servers' => 'server',
            'databases' => 'database',
            'guides' => 'guide',
            default => 'other',
        }]) }}" class="inline-flex items-center gap-2 rounded-md bg-slate-900 px-4 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-slate-800">
            <x-lucide name="plus" class="h-4 w-4" />
            Buat Pengaduan
        </a>
    </section>

    <section class="mb-5 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <form class="grid gap-3 md:grid-cols-[1fr_200px_auto]" method="GET">
            <label>
                <span class="sr-only">Search</span>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari {{ strtolower($title) }}...">
            </label>

            @if ($type !== 'guides')
                <select class="rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="status">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            @endif

            <div class="flex gap-2">
                <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800" type="submit">Filter</button>
                <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ url()->current() }}">Reset</a>
            </div>
        </form>
    </section>

    @if ($type === 'guides')
        <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($items as $guide)
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="aspect-video bg-slate-50">
                        @if ($guide->thumbnail)
                            <img class="h-full w-full object-cover" src="{{ asset($guide->thumbnail) }}" alt="Thumbnail {{ $guide->title }}">
                        @else
                            <div class="grid h-full place-items-center text-sm font-semibold text-slate-500">No thumbnail</div>
                        @endif
                    </div>
                    <div class="p-5">
                        <span class="badge-status status-online">Published</span>
                        <h2 class="mt-4 text-lg font-bold text-slate-950">{{ $guide->title }}</h2>
                        <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ str(strip_tags($guide->content))->limit(150) }}</p>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-slate-200 bg-white p-8 text-center text-sm text-slate-500 shadow-sm md:col-span-2 xl:col-span-3">
                    Belum ada guide published yang cocok.
                </div>
            @endforelse
        </section>
    @else
        <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[840px] text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">{{ $title }}</th>
                            <th class="px-5 py-3">Relasi</th>
                            <th class="px-5 py-3">Expired / Detail</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($items as $item)
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="grid h-11 w-11 place-items-center rounded-md border border-slate-200 bg-slate-50 text-slate-600">
                                            <x-lucide :name="$type === 'websites' ? 'globe' : ($type === 'servers' ? 'server' : 'database')" class="h-5 w-5" />
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-950">{{ $item->name }}</p>
                                            <p class="text-xs text-slate-500">
                                                @if ($type === 'websites')
                                                    {{ $item->address }}
                                                @else
                                                    {{ str($item->description ?: 'Managed infrastructure')->limit(80) }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-slate-600">
                                    @if ($type === 'websites')
                                        Server: {{ $item->server?->name ?? '-' }}<br>
                                        Database: {{ $item->projectDatabase?->name ?? '-' }}
                                    @elseif ($type === 'servers')
                                        {{ $item->websites_count }} website<br>
                                        {{ $item->project_databases_count }} database
                                    @else
                                        Website: {{ $item->website?->name ?? '-' }}<br>
                                        Server: {{ $item->server?->name ?? '-' }}
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-slate-600">
                                    @if ($type === 'databases')
                                        Koneksi database aktif
                                    @else
                                        {{ $item->expires_at?->format('d M Y') ?? '-' }}
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="badge-status {{ $statusClass($item->status) }}">{{ str($item->status)->replace('_', ' ')->title() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-5 py-12 text-center text-slate-500" colspan="4">
                                    Belum ada data {{ strtolower($title) }} yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif

    <div class="mt-5">
        {{ $items->links() }}
    </div>
@endsection
