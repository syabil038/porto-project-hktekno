@extends('layouts.app', ['title' => 'Detail Guide'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Guide Management</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $guide->title }}</h1>
            <p class="mt-2 text-sm text-slate-500">Slug: {{ $guide->slug }}</p>
        </div>
        <div class="flex gap-2">
            <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.guides.index') }}">Kembali</a>
            @can('guide.update')
                <a class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-800" href="{{ route('admin.guides.edit', $guide) }}">Edit</a>
            @endcan
        </div>
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <article class="rounded-lg border border-slate-200 bg-white shadow-sm">
        @if ($guide->thumbnail)
            <img class="max-h-80 w-full rounded-t-lg object-cover" src="{{ asset($guide->thumbnail) }}" alt="Thumbnail {{ $guide->title }}">
        @endif
        <div class="p-6">
            <div class="mb-5 flex items-center gap-3">
                @include('admin.modules.guides._status-badge', ['status' => $guide->status])
                <span class="text-sm text-slate-500">Dibuat oleh {{ $guide->creator?->name ?? '-' }}</span>
            </div>
            <div class="prose max-w-none">{!! $guide->content !!}</div>
        </div>
    </article>
@endsection
