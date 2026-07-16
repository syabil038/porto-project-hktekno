@extends('layouts.app', ['title' => 'Detail Database'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Database Management</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $database->name }}</h1>
            <p class="mt-2 max-w-2xl text-slate-600">{{ $database->server?->name ?? 'Tanpa server' }}</p>
        </div>
        <div class="flex gap-2">
            <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.databases.index') }}">Kembali</a>
            @can('database.update')
                <a class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-800" href="{{ route('admin.databases.edit', $database) }}">Edit</a>
            @endcan
        </div>
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <section class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Informasi Database</h2>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $database->name }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Server</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $database->server?->name ?? '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Username</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $database->username ?? '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Password</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $database->password ?? '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</dt><dd class="mt-1">@include('admin.modules.databases._status-badge', ['status' => $database->status])</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Dibuat Oleh</dt><dd class="mt-1 text-sm font-medium text-slate-950">{{ $database->creator?->name ?? '-' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deskripsi</dt><dd class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $database->description ?: '-' }}</dd></div>
            </dl>
        </div>
        <aside class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold">Website Terkait</h2>
                <div class="mt-4 space-y-2">
                    @if ($database->website)
                        <a class="block rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" href="{{ route('admin.websites.show', $database->website) }}">{{ $database->website->name }}</a>
                    @endif
                    @foreach ($database->websites as $website)
                        @if (! $database->website || $database->website->id !== $website->id)
                            <a class="block rounded-md border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50" href="{{ route('admin.websites.show', $website) }}">{{ $website->name }}</a>
                        @endif
                    @endforeach
                    @if (! $database->website && $database->websites->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada website terkait.</p>
                    @endif
                </div>
            </div>
            @can('database.delete')
                <form method="POST" action="{{ route('admin.databases.destroy', $database) }}" onsubmit="return confirm('Hapus database {{ $database->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="w-full rounded-md border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50" type="submit">Delete Database</button>
                </form>
            @endcan
        </aside>
    </section>
@endsection
