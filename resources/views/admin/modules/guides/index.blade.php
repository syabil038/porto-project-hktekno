@extends('layouts.app', ['title' => 'Guide Management'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Guide Management</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Guide / Docs</h1>
            <p class="mt-2 max-w-2xl text-slate-600">Kelola dokumentasi, thumbnail, rich text content, dan status publish/draft.</p>
        </div>
        @can('guide.create')
            <a class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-800" href="{{ route('admin.guides.create') }}">Tambah Guide</a>
        @endcan
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <section class="mb-5 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <form class="grid gap-3 lg:grid-cols-[1fr_180px_auto]" method="GET" action="{{ route('admin.guides.index') }}">
            <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari judul atau content...">
            <select class="rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="status">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800" type="submit">Filter</button>
                <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.guides.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($guides as $guide)
            <article class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <div class="overflow-hidden rounded-t-lg bg-slate-100">
                    @if ($guide->thumbnail)
                        <img class="aspect-video w-full object-cover" src="{{ asset($guide->thumbnail) }}" alt="Thumbnail {{ $guide->title }}">
                    @else
                        <div class="grid aspect-video place-items-center text-sm text-slate-500">No thumbnail</div>
                    @endif
                </div>
                <div class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="font-semibold text-slate-950">{{ $guide->title }}</h2>
                        @include('admin.modules.guides._status-badge', ['status' => $guide->status])
                    </div>
                    <p class="mt-2 line-clamp-2 text-sm text-slate-600">{{ str(strip_tags($guide->content))->limit(120) }}</p>
                    <div class="mt-4 flex gap-2">
                        <a class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.guides.show', $guide) }}">Detail</a>
                        @can('guide.update')
                            <a class="rounded-md border border-sky-200 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-50" href="{{ route('admin.guides.edit', $guide) }}">Edit</a>
                        @endcan
                        @can('guide.delete')
                            <form method="POST" action="{{ route('admin.guides.destroy', $guide) }}" onsubmit="return confirm('Hapus guide {{ $guide->title }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-md border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50" type="submit">Delete</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-lg border border-slate-200 bg-white p-10 text-center text-slate-500 md:col-span-2 xl:col-span-3">Belum ada guide yang cocok.</div>
        @endforelse
    </section>

    <div class="mt-5">{{ $guides->links() }}</div>
@endsection
