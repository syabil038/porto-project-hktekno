@extends('layouts.app', ['title' => 'Report Management'])

@section('content')
    <section class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Report Management</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">Report Masuk</h1>
        <p class="mt-2 max-w-2xl text-slate-600">Approve, reject, reply, ubah status, dan resolve report dari user.</p>
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <section class="mb-5 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <form class="grid gap-3 lg:grid-cols-[1fr_180px_180px_auto]" method="GET" action="{{ route('admin.reports.index') }}">
            <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari judul atau deskripsi...">
            <select class="rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="status">
                <option value="">Semua status</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select class="rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="urgency">
                <option value="">Semua urgency</option>
                @foreach ($urgencies as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['urgency'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800" type="submit">Filter</button>
                <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.reports.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Report</th>
                        <th class="px-5 py-3">User</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Urgency</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($reports as $report)
                        <tr>
                            <td class="px-5 py-4">
                                <a class="font-semibold text-slate-950 hover:text-sky-700" href="{{ route('admin.reports.show', $report) }}">{{ $report->title }}</a>
                                <p class="text-xs text-slate-500">{{ $report->created_at?->format('d M Y H:i') }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $report->user?->name ?? '-' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ str($report->type)->title() }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ str($report->urgency)->title() }}</td>
                            <td class="px-5 py-4">@include('admin.reports._status-badge', ['status' => $report->status])</td>
                            <td class="px-5 py-4 text-right">
                                <a class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.reports.show', $report) }}">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-12 text-center text-slate-500" colspan="6">Belum ada report yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-5 py-4">{{ $reports->links() }}</div>
    </section>
@endsection
