@extends('layouts.app', ['title' => 'Roles & Permissions'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div><p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Super Admin</p><h1 class="mt-2 text-3xl font-bold text-slate-950">Roles & Permissions</h1></div>
        <a class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white" href="{{ route('admin.roles.create') }}">Tambah Role</a>
    </section>
    @if (session('success'))<div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>@endif
    <section class="rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-slate-100 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Role</th><th class="px-5 py-3">Permission</th><th class="px-5 py-3 text-right">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($roles as $role)
                        <tr>
                            <td class="px-5 py-4"><p class="font-semibold text-slate-950">{{ $role->label ?: str($role->name)->title() }}</p><p class="text-xs text-slate-500">{{ $role->name }}</p></td>
                            <td class="px-5 py-4 text-slate-600">{{ $role->permissions_count }}</td>
                            <td class="px-5 py-4 text-right">
                                <a class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700" href="{{ route('admin.roles.show', $role) }}">Detail</a>
                                <a class="rounded-md border border-sky-200 px-3 py-1.5 text-xs font-semibold text-sky-700" href="{{ route('admin.roles.edit', $role) }}">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-5 py-4">{{ $roles->links() }}</div>
    </section>
@endsection
