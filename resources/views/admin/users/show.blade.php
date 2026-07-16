@extends('layouts.app', ['title' => 'Detail User'])

@section('content')
    <section class="mb-6 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div><p class="text-sm font-semibold uppercase tracking-wide text-sky-700">User Management</p><h1 class="mt-2 text-3xl font-bold text-slate-950">{{ $user->name }}</h1><p class="mt-1 text-slate-500">{{ $user->email }}</p></div>
        <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700" href="{{ route('admin.users.index') }}">Kembali</a>
    </section>
    @if (session('success'))<div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('success') }}</div>@endif
    <section class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="text-lg font-semibold">Informasi User</h2>
            <p class="mt-4 text-sm text-slate-600">Role: {{ $user->getRoleNames()->map(fn ($role) => str($role)->title())->join(', ') }}</p>
            <p class="mt-2 text-sm text-slate-600">Status: {{ $user->is_active ? 'Active' : 'Inactive' }}</p>
            <p class="mt-2 text-sm text-slate-600">Last login: {{ $user->last_login_at?->format('d M Y H:i') ?? '-' }}</p>
        </div>
        <aside class="space-y-4">
            <a class="block rounded-md bg-sky-700 px-4 py-2 text-center text-sm font-semibold text-white" href="{{ route('admin.users.edit', $user) }}">Edit User</a>
            <form class="rounded-lg border border-slate-200 bg-white p-4 shadow-sm" method="POST" action="{{ route('admin.users.reset-password', $user) }}">
                @csrf
                @method('PUT')
                <label class="text-sm font-medium text-slate-700">Password Baru</label>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" type="password" name="password" required>
                <button class="mt-2 w-full rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white" type="submit">Reset Password</button>
            </form>
            @if (! auth()->user()->is($user))
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button class="w-full rounded-md border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-700" type="submit">Delete User</button>
                </form>
            @endif
        </aside>
    </section>
@endsection
