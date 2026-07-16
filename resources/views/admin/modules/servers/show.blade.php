@extends('layouts.app', ['title' => 'Detail Server'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Server Management</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $server->name }}</h1>
            <p class="mt-2 max-w-2xl text-slate-600">{{ $server->ip_address ?? 'Tanpa IP address' }}</p>
        </div>
        <div class="flex gap-2">
            <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.servers.index') }}">Kembali</a>
            @can('server.update')
                <a class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-800" href="{{ route('admin.servers.edit', $server) }}">Edit</a>
            @endcan
        </div>
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <section class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Informasi Server</h2>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $server->name }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">IP</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $server->ip_address ?? '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Username</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $server->username ?? '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Password</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $server->password ? 'Tersimpan terenkripsi' : '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Root Password</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $server->root_password ? 'Tersimpan terenkripsi' : '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Expired</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $server->expires_at?->format('d M Y') ?? '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</dt><dd class="mt-1">@include('admin.modules.servers._status-badge', ['status' => $server->status])</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Dibuat Oleh</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $server->creator?->name ?? '-' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deskripsi</dt><dd class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $server->description ?: '-' }}</dd></div>
            </dl>
        </div>
        <aside class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold">Relasi</h2>
                <p class="mt-3 text-sm text-slate-600">{{ $server->websites->count() }} website</p>
                <p class="text-sm text-slate-600">{{ $server->projectDatabases->count() }} database</p>
            </div>
            @can('server.delete')
                <form method="POST" action="{{ route('admin.servers.destroy', $server) }}" onsubmit="return confirm('Hapus server {{ $server->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="w-full rounded-md border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50" type="submit">Delete Server</button>
                </form>
            @endcan
        </aside>
    </section>
@endsection
