@extends('layouts.app', ['title' => 'Display Public'])

@section('content')
    <section class="mb-8 rounded-lg bg-slate-950 p-6 text-white shadow-sm">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-300">Display Public</p>
        <div class="mt-3 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Status layanan HKTekno</h1>
                <p class="mt-2 max-w-2xl text-slate-300">Tampilan ringkas untuk memantau kondisi website, server, database, dan guide yang boleh ditampilkan publik.</p>
            </div>
            <div class="rounded-md bg-white/10 px-4 py-3 text-sm text-slate-200">Update terakhir: {{ now()->format('d M Y H:i') }}</div>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($statistics as $item)
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">{{ $item['label'] }}</p>
                <strong class="mt-3 block text-3xl font-bold text-slate-950">{{ $item['value'] }}</strong>
                <p class="mt-1 text-sm text-slate-500">{{ $item['status'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Website</h2>
            <div class="mt-4 space-y-3">
                @foreach ($websites as $website)
                    <div class="flex items-center justify-between gap-4 rounded-md bg-slate-50 p-4">
                        <div>
                            <p class="font-medium text-slate-950">{{ $website['name'] }}</p>
                            <p class="text-sm text-slate-500">{{ $website['address'] }}</p>
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $website['status'] === 'Online' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $website['status'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Server</h2>
            <div class="mt-4 space-y-3">
                @foreach ($servers as $server)
                    <div class="flex items-center justify-between gap-4 rounded-md bg-slate-50 p-4">
                        <div>
                            <p class="font-medium text-slate-950">{{ $server['name'] }}</p>
                            <p class="text-sm text-slate-500">Status layanan server</p>
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $server['status'] === 'Online' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $server['status'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mt-8 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="text-lg font-semibold">Guide / Docs</h2>
                <p class="mt-1 text-sm text-slate-500">Dokumentasi yang sudah published dan boleh dilihat publik.</p>
            </div>
            <span class="text-sm text-slate-500">{{ $guides->count() }} published</span>
        </div>

        <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($guides as $guide)
                <article class="rounded-lg border border-slate-200 bg-slate-50">
                    <div class="overflow-hidden rounded-t-lg bg-slate-100">
                        @if ($guide->thumbnail)
                            <img class="aspect-video w-full object-cover" src="{{ asset($guide->thumbnail) }}" alt="Thumbnail {{ $guide->title }}">
                        @else
                            <div class="grid aspect-video place-items-center text-sm text-slate-500">No thumbnail</div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-slate-950">{{ $guide->title }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ str(strip_tags($guide->content))->limit(150) }}</p>
                    </div>
                </article>
            @empty
                <div class="rounded-md bg-slate-50 p-6 text-center text-sm text-slate-500 md:col-span-2 xl:col-span-3">
                    Belum ada guide published.
                </div>
            @endforelse
        </div>
    </section>
@endsection
