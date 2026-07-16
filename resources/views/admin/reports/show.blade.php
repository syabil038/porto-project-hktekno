@extends('layouts.app', ['title' => 'Detail Report'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Report Management</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">{{ $report->title }}</h1>
            <p class="mt-2 text-sm text-slate-500">Dikirim oleh {{ $report->user?->name ?? '-' }} - {{ $report->created_at?->format('d M Y H:i') }}</p>
        </div>
        <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.reports.index') }}">Kembali</a>
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">{{ $errors->first() }}</div>
    @endif

    <section class="grid gap-6 lg:grid-cols-[1fr_340px]">
        <div class="space-y-6">
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-center gap-3">
                    @include('admin.reports._status-badge', ['status' => $report->status])
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ str($report->urgency)->title() }}</span>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ str($report->type)->title() }}</span>
                </div>
                <p class="mt-5 whitespace-pre-line text-sm text-slate-700">{{ $report->description }}</p>
                @if ($report->admin_response)
                    <div class="mt-5 rounded-md bg-slate-100 p-4 text-sm text-slate-700">
                        <p class="font-semibold text-slate-950">Admin Response</p>
                        <p class="mt-1">{{ $report->admin_response }}</p>
                    </div>
                @endif
            </article>

            <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold">Reply</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($report->replies as $reply)
                        <div class="rounded-md bg-slate-50 p-3">
                            <p class="text-sm font-semibold text-slate-950">{{ $reply->user?->name ?? '-' }}</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $reply->message }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada reply.</p>
                    @endforelse
                </div>
                @if (in_array($report->status, ['rejected', 'resolved'], true))
                    <div class="mt-4 rounded-md bg-slate-100 p-3 text-sm text-slate-600">Report sudah closed, reply dikunci.</div>
                @else
                    @can('report.reply')
                    <form class="mt-4" method="POST" action="{{ route('admin.reports.reply', $report) }}">
                        @csrf
                        <textarea class="min-h-28 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="message" placeholder="Tulis reply..." required></textarea>
                        <button class="mt-2 rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800" type="submit">Kirim Reply</button>
                    </form>
                    @endcan
                @endif
            </section>
        </div>

        <aside class="space-y-4">
            @can('report.approve')
                @if ($report->status === 'pending')
                <form method="POST" action="{{ route('admin.reports.approve', $report) }}">
                    @csrf
                    <button class="w-full rounded-md bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800" type="submit">Approve</button>
                </form>
                @endif
            @endcan
            @can('report.reject')
                @if (in_array($report->status, ['pending', 'in_progress'], true))
                <form class="rounded-lg border border-rose-200 bg-white p-4 shadow-sm" method="POST" action="{{ route('admin.reports.reject', $report) }}">
                    @csrf
                    <label class="text-sm font-medium text-slate-700">Alasan Reject</label>
                    <textarea class="mt-1 min-h-20 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" name="admin_response">Report ditolak oleh admin.</textarea>
                    <button class="mt-2 w-full rounded-md border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-50" type="submit">Reject</button>
                </form>
                @endif
            @endcan
            @can('report.update')
                @if ($transitionStatuses)
                <form class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm" method="POST" action="{{ route('admin.reports.status', $report) }}">
                    @csrf
                    @method('PUT')
                    <label class="text-sm font-medium text-slate-700">Ubah Status</label>
                    <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" name="status">
                        @foreach ($transitionStatuses as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="mt-2 w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800" type="submit">Update Status</button>
                </form>
                @endif
            @endcan
            @can('report.resolve')
                @if ($report->status === 'in_progress')
                <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                    @csrf
                    <button class="w-full rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800" type="submit">Resolve Report</button>
                </form>
                @endif
            @endcan
            @if (! $transitionStatuses && in_array($report->status, ['rejected', 'resolved'], true))
                <div class="rounded-lg border border-slate-200 bg-white p-4 text-sm text-slate-600 shadow-sm">Report sudah closed, aksi status dikunci.</div>
            @endif
        </aside>
    </section>
@endsection
