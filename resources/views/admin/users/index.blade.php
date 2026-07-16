@extends('layouts.app', ['title' => 'User Management'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Super Admin</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-950">User Management</h1>
        </div>
        <a class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white" href="{{ route('admin.users.create') }}">Tambah User</a>
    </section>

    @if (session('success'))
        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>
    @endif

    <section class="mb-5 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <form class="grid gap-3 lg:grid-cols-[1fr_220px_auto]" method="GET" action="{{ route('admin.users.index') }}">
            <input class="rounded-md border border-slate-300 px-3 py-2 text-sm" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama/email...">
            <select class="rounded-md border border-slate-300 px-3 py-2 text-sm" name="role">
                <option value="">Semua role</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" @selected(($filters['role'] ?? '') === $role->name)>{{ $role->label ?: str($role->name)->title() }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white" type="submit">Filter</button>
                <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700" href="{{ route('admin.users.index') }}">Reset</a>
            </div>
        </form>
    </section>

    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-3">User</th><th class="px-5 py-3">Role</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-5 py-4"><p class="font-semibold text-slate-950">{{ $user->name }}</p><p class="text-xs text-slate-500">{{ $user->email }}</p></td>
                            <td class="px-5 py-4 text-slate-600">{{ $user->getRoleNames()->map(fn ($role) => str($role)->title())->join(', ') }}</td>
                            <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td class="px-5 py-4 text-right">
                                <a class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700" href="{{ route('admin.users.show', $user) }}">Detail</a>
                                <a class="rounded-md border border-sky-200 px-3 py-1.5 text-xs font-semibold text-sky-700" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-5 py-4">{{ $users->links() }}</div>
    </section>
@endsection
