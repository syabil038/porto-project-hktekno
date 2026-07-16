@extends('layouts.app', ['title' => 'Dashboard Client'])

@section('content')
    <section class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Dashboard Client</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Ringkasan layanan kamu</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Pantau statistik, status server dan website, notifikasi expired, serta pengajuan pengaduan dari satu halaman.</p>
        </div>
        <a href="{{ route('client.reports.create') }}" class="inline-flex items-center justify-center rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-800">Buat Pengaduan</a>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($statistics as $item)
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">{{ $item['label'] }}</p>
                <div class="mt-3 flex items-end justify-between gap-3">
                    <strong class="text-3xl font-bold text-slate-950">{{ $item['value'] }}</strong>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $item['status'] }}</span>
                </div>
            </article>
        @endforeach
    </section>

    <section class="mt-8 grid gap-6 lg:grid-cols-[1.5fr_1fr]">
        <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-lg font-semibold">Website dan status layanan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Website</th>
                            <th class="px-5 py-3">Alamat</th>
                            <th class="px-5 py-3">Server</th>
                            <th class="px-5 py-3">Expired</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($websites as $website)
                            <tr>
                                <td class="px-5 py-4 font-medium text-slate-950">{{ $website['name'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $website['address'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $website['server'] }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ $website['expiry'] }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $website['status'] === 'Online' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $website['status'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold text-amber-950">Notifikasi</h2>
                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-800">{{ $notifications->count() }} baru</span>
                </div>
                <div class="mt-4 space-y-3">
                    @forelse ($notifications as $notification)
                        <form method="POST" action="{{ route('notifications.read', $notification) }}">
                            @csrf
                            <button class="w-full rounded-md bg-white p-3 text-left shadow-sm transition hover:bg-amber-100" type="submit">
                                <span class="block font-medium text-slate-950">{{ $notification->title }}</span>
                                <span class="mt-1 block text-sm text-slate-600">{{ $notification->message }}</span>
                            </button>
                        </form>
                    @empty
                        <div class="rounded-md bg-white p-3 text-sm text-slate-500 shadow-sm">
                            Belum ada notifikasi baru.
                        </div>
                    @endforelse
                </div>
            </div>

            <div id="buat-report" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold">Pengaduan terbaru</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($reports as $report)
                        <div class="border-l-4 border-sky-600 pl-3">
                            <p class="font-medium text-slate-950">{{ $report['title'] }}</p>
                            <p class="text-sm text-slate-500">{{ $report['type'] }} - {{ $report['urgency'] }} - {{ $report['status'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </section>
@endsection
