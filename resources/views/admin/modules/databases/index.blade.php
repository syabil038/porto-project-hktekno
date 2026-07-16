@extends('layouts.app', ['title' => 'Database Management'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Database Management</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Data Database</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Kelola database, server, website terkait, credential, dan status.</p>
        </div>
        @can('database.create')
            <a class="inline-flex items-center justify-center rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-800" href="{{ route('admin.databases.create') }}">Tambah Database</a>
        @endcan
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <section class="mb-5 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <form class="grid gap-3 lg:grid-cols-[1fr_180px_220px_auto]" method="GET" action="{{ route('admin.databases.index') }}">
            <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama, username, deskripsi...">
            <select class="rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="status">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select class="rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="server_id">
                <option value="">Semua server</option>
                @foreach ($servers as $server)
                    <option value="{{ $server->id }}" @selected((string) ($filters['server_id'] ?? '') === (string) $server->id)>{{ $server->name }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800" type="submit">Filter</button>
                <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.databases.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[860px] text-left text-sm">
                <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Database</th>
                        <th class="px-5 py-3">Server</th>
                        <th class="px-5 py-3">Website</th>
                        <th class="px-5 py-3">Username</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($databases as $database)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-slate-950">{{ $database->name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $database->server?->name ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $database->website?->name ?? ($database->websites->pluck('name')->join(', ') ?: '-') }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $database->username ?? '-' }}</td>
                            <td class="px-5 py-4">@include('admin.modules.databases._status-badge', ['status' => $database->status])</td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.databases.show', $database) }}">Detail</a>
                                    @can('database.update')
                                        <a class="rounded-md border border-sky-200 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-50" href="{{ route('admin.databases.edit', $database) }}">Edit</a>
                                    @endcan
                                    @can('database.delete')
                                        <form method="POST" action="{{ route('admin.databases.destroy', $database) }}" onsubmit="return confirm('Hapus database {{ $database->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-md border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50" type="submit">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-12 text-center text-slate-500" colspan="6">Belum ada data database yang cocok dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-5 py-4">{{ $databases->links() }}</div>
    </section>
@endsection
