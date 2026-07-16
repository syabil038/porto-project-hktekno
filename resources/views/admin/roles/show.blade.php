@extends('layouts.app', ['title' => 'Detail Role'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div><p class="text-sm font-semibold uppercase tracking-wide text-sky-700">Roles & Permissions</p><h1 class="mt-2 text-3xl font-bold text-slate-950">{{ $role->label ?: str($role->name)->title() }}</h1><p class="mt-1 text-slate-500">{{ $role->description }}</p></div>
        <div class="flex gap-2">
            <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700" href="{{ route('admin.roles.index') }}">Kembali</a>
            <a class="rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white" href="{{ route('admin.roles.edit', $role) }}">Edit</a>
        </div>
    </section>
    @if (session('success'))<div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>@endif
    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-lg font-semibold">Permissions</h2>
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach ($role->permissions as $permission)
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $permission->name }}</span>
            @endforeach
        </div>
    </section>
    @if (! in_array($role->name, ['super admin', 'admin', 'client'], true))
        <form class="mt-5" method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Hapus role {{ $role->name }}?')">
            @csrf
            @method('DELETE')
            <button class="rounded-md border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700" type="submit">Delete Role</button>
        </form>
    @endif
@endsection
