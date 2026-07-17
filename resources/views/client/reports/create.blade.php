@extends('layouts.app', ['title' => 'Buat Report'])

@section('content')
    @php
        $lockedType = $contextType ?? null;
    @endphp

    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">My Reports</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Buat Report</h1>
        @if ($lockedType)
            <p class="mt-2 max-w-2xl text-slate-600">Pengaduan ini dibuat dari halaman {{ $types[$lockedType] }}, jadi type report otomatis dikunci ke {{ $types[$lockedType] }}.</p>
        @else
            <p class="mt-2 max-w-2xl text-slate-600">Pilih type report secara manual jika membuat pengaduan dari halaman My Reports.</p>
        @endif
    </section>

    @if ($errors->any())
        <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
    @endif

    <form class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm" method="POST" action="{{ route('client.reports.store') }}">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block sm:col-span-2">
                <span class="text-sm font-medium text-slate-700">Judul</span>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" type="text" name="title" value="{{ old('title') }}" required>
            </label>
            @if ($lockedType)
                <div class="block">
                    <span class="text-sm font-medium text-slate-700">Type</span>
                    <div class="mt-1 flex min-h-10 items-center rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm font-bold text-slate-950">
                        {{ $types[$lockedType] }}
                    </div>
                    <input type="hidden" name="type" value="{{ $lockedType }}">
                </div>
            @else
                <label class="block">
                    <span class="text-sm font-medium text-slate-700">Type</span>
                    <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" name="type" required>
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Urgency</span>
                <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" name="urgency" required>
                    @foreach ($urgencies as $value => $label)
                        <option value="{{ $value }}" @selected(old('urgency', 'medium') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block sm:col-span-2">
                <span class="text-sm font-medium text-slate-700">Deskripsi</span>
                <textarea class="mt-1 min-h-36 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" name="description" required>{{ old('description') }}</textarea>
            </label>
        </div>
        <div class="mt-6 flex gap-2">
            <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white" type="submit">Kirim Report</button>
            <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700" href="{{ $lockedType ? url()->previous() : route('client.reports.index') }}">Batal</a>
        </div>
    </form>
@endsection
