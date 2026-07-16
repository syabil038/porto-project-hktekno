@extends('layouts.app', ['title' => 'Detail Website'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Website Management</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $website->name }}</h1>
            <p class="mt-2 max-w-2xl text-slate-600">{{ $website->address }}</p>
        </div>
        <div class="flex gap-2">
            <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.websites.index') }}">Kembali</a>
            @can('website.update')
                <a class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-800" href="{{ route('admin.websites.edit', $website) }}">Edit</a>
            @endcan
        </div>
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <section class="grid gap-6 lg:grid-cols-[1fr_360px]">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Informasi Website</h2>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-950">{{ $website->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-950">{{ $website->address }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Server</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-950">{{ $website->server?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Database</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-950">{{ $website->projectDatabase?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Expired</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-950">{{ $website->expires_at?->format('d M Y') ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status</dt>
                    <dd class="mt-1">@include('admin.modules.websites._status-badge', ['status' => $website->status])</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Dibuat Oleh</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-950">{{ $website->creator?->name ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Update Terakhir</dt>
                    <dd class="mt-1 text-sm font-medium text-slate-950">{{ $website->updated_at?->format('d M Y H:i') }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deskripsi</dt>
                    <dd class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $website->description ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Thumbnail</h2>
            <div class="mt-4 overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
                @if ($website->thumbnail)
                    <img class="aspect-video w-full object-cover" src="{{ asset($website->thumbnail) }}" alt="Thumbnail {{ $website->name }}">
                @else
                    <div class="grid aspect-video place-items-center text-sm text-slate-500">Belum ada thumbnail</div>
                @endif
            </div>

            @can('website.delete')
                <form class="mt-5" method="POST" action="{{ route('admin.websites.destroy', $website) }}" onsubmit="return confirm('Hapus website {{ $website->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="w-full rounded-md border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50" type="submit">Delete Website</button>
                </form>
            @endcan
        </aside>
    </section>
@endsection
