@extends('layouts.app', ['title' => 'Display Public'])

@section('content')
    <section class="mb-8 rounded-lg bg-slate-950 p-6 text-white shadow-sm">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-300">Display Public</p>
        <div class="mt-3 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Status layanan HKTekno</h1>
                <p class="mt-2 max-w-2xl text-slate-300">Tampilan ringkas untuk memantau kondisi website dan server yang boleh ditampilkan publik.</p>
            </div>
            <div class="rounded-md bg-white/10 px-4 py-3 text-sm text-slate-200">Update terakhir: {{ now()->format('d M Y H:i') }}</div>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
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
                            <p class="text-sm text-slate-500">{{ $server['ip'] }}</p>
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $server['status'] === 'Online' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $server['status'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
