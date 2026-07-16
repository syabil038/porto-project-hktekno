@extends('layouts.app', ['title' => 'Dashboard Admin'])

@section('content')
    <section class="mb-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-violet-700">Dashboard Admin</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Manajemen portal project</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Kelola master website, server, database, guide, role user, serta tindak lanjut pengaduan.</p>
        </div>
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

    <section class="mt-8 grid gap-6 lg:grid-cols-[1fr_1fr]">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-semibold">Master modul</h2>
                <span class="text-sm text-slate-500">Website, server, database, guide</span>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <a class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-left font-medium hover:border-violet-300 hover:bg-violet-50" href="{{ route('admin.websites.index') }}">
                    <span>Website</span>
                    <span class="text-slate-400">+</span>
                </a>
                <a class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-left font-medium hover:border-violet-300 hover:bg-violet-50" href="{{ route('admin.servers.index') }}">
                    <span>Server</span>
                    <span class="text-slate-400">+</span>
                </a>
                <a class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-left font-medium hover:border-violet-300 hover:bg-violet-50" href="{{ route('admin.databases.index') }}">
                    <span>Database</span>
                    <span class="text-slate-400">+</span>
                </a>
                <a class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-left font-medium hover:border-violet-300 hover:bg-violet-50" href="{{ route('admin.guides.index') }}">
                    <span>Guide / Docs</span>
                    <span class="text-slate-400">+</span>
                </a>
                <a class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-left font-medium hover:border-violet-300 hover:bg-violet-50" href="{{ route('admin.reports.index') }}">
                    <span>Report</span>
                    <span class="text-slate-400">+</span>
                </a>
                @role('super admin')
                    <a class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-left font-medium hover:border-violet-300 hover:bg-violet-50" href="{{ route('admin.users.index') }}">
                        <span>Users</span>
                        <span class="text-xs font-normal text-slate-400">Super Admin</span>
                    </a>
                    <a class="flex items-center justify-between rounded-md border border-slate-200 bg-slate-50 px-4 py-3 text-left font-medium hover:border-violet-300 hover:bg-violet-50" href="{{ route('admin.roles.index') }}">
                        <span>Roles & Permissions</span>
                        <span class="text-xs font-normal text-slate-400">Super Admin</span>
                    </a>
                @endrole
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-5 shadow-sm">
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

            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold">Report management</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($reports as $report)
                        <div class="flex items-start justify-between gap-4 rounded-md border border-slate-100 p-3">
                            <div>
                                <p class="font-medium text-slate-950">{{ $report['title'] }}</p>
                                <p class="text-sm text-slate-500">{{ $report['type'] }} - urgency {{ $report['urgency'] }}</p>
                            </div>
                            <div class="flex gap-2">
                                <button class="rounded-md border border-emerald-200 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-50" type="button">Acc</button>
                                <button class="rounded-md border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-700 hover:bg-rose-50" type="button">Deny</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_.8fr]">
        <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h2 class="text-lg font-semibold">Data website</h2>
            </div>
            <div class="overflow-x-auto">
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
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $website['status'] === 'Online' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $website['status'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Guide / Docs</h2>
            <div class="mt-4 space-y-3">
                @foreach ($guides as $guide)
                    <article class="rounded-md bg-slate-50 p-3">
                        <p class="font-medium text-slate-950">{{ $guide['title'] }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $guide['summary'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
