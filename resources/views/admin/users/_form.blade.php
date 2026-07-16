@php
    $selectedRole = old('role', $user?->getRoleNames()->first());
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
@endif

<div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block">
            <span class="text-sm font-medium text-slate-700">Nama</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" type="text" name="name" value="{{ old('name', $user?->name) }}" required>
        </label>
        <label class="block">
            <span class="text-sm font-medium text-slate-700">Email</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" type="email" name="email" value="{{ old('email', $user?->email) }}" required>
        </label>
        @if (! $user)
            <label class="block">
                <span class="text-sm font-medium text-slate-700">Password</span>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" type="password" name="password" required>
            </label>
        @endif
        <label class="block">
            <span class="text-sm font-medium text-slate-700">Role</span>
            <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" name="role" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" @selected($selectedRole === $role->name)>{{ $role->label ?: str($role->name)->title() }}</option>
                @endforeach
            </select>
        </label>
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user?->is_active ?? true))>
            Active
        </label>
    </div>
    <div class="mt-6 flex gap-2">
        <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white" type="submit">Simpan</button>
        <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700" href="{{ route('admin.users.index') }}">Batal</a>
    </div>
</div>
