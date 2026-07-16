@php($selectedPermissions = collect(old('permissions', $role?->permissions->pluck('name')->all() ?? [])))

@if ($errors->any())
    <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $errors->first() }}</div>
@endif

<div class="grid gap-5 lg:grid-cols-[360px_1fr]">
    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <label class="block">
            <span class="text-sm font-medium text-slate-700">Nama Role</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" type="text" name="name" value="{{ old('name', $role?->name) }}" required>
        </label>
        <label class="mt-4 block">
            <span class="text-sm font-medium text-slate-700">Label</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" type="text" name="label" value="{{ old('label', $role?->label) }}">
        </label>
        <label class="mt-4 block">
            <span class="text-sm font-medium text-slate-700">Deskripsi</span>
            <textarea class="mt-1 min-h-28 w-full rounded-md border border-slate-300 px-3 py-2 text-sm" name="description">{{ old('description', $role?->description) }}</textarea>
        </label>
        <div class="mt-6 flex gap-2">
            <button class="rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white" type="submit">Simpan</button>
            <a class="rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700" href="{{ route('admin.roles.index') }}">Batal</a>
        </div>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-lg font-semibold">Permissions</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            @foreach ($permissions as $group => $items)
                <div class="rounded-md border border-slate-200 p-4">
                    <p class="font-semibold text-slate-950">{{ $group ?: 'Other' }}</p>
                    <div class="mt-3 space-y-2">
                        @foreach ($items as $permission)
                            <label class="flex items-center gap-2 text-sm text-slate-700">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" @checked($selectedPermissions->contains($permission->name))>
                                {{ $permission->label ?: $permission->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
