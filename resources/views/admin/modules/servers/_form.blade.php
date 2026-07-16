@php
    $selectedStatus = old('status', $server?->status ?? 'online');
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <p class="font-semibold">Periksa kembali form server.</p>
        <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
    <div class="grid gap-4 sm:grid-cols-2">
        <label class="block">
            <span class="text-sm font-medium text-slate-700">Nama Server</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="name" value="{{ old('name', $server?->name) }}" required>
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">IP Address</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="ip_address" value="{{ old('ip_address', $server?->ip_address) }}" placeholder="46.168.121.100">
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Username</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="username" value="{{ old('username', $server?->username) }}">
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Password</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="password" name="password" value="{{ old('password') }}" placeholder="{{ $server?->exists ? 'Kosongkan jika tidak diganti' : '' }}">
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Root Password</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="password" name="root_password" value="{{ old('root_password') }}" placeholder="{{ $server?->exists ? 'Kosongkan jika tidak diganti' : '' }}">
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Status</span>
            <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="status" required>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Tanggal Expired</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="date" name="expires_at" value="{{ old('expires_at', $server?->expires_at?->toDateString()) }}">
        </label>

        <label class="block sm:col-span-2">
            <span class="text-sm font-medium text-slate-700">Deskripsi</span>
            <textarea class="mt-1 min-h-32 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="description">{{ old('description', $server?->description) }}</textarea>
        </label>
    </div>

    <div class="mt-6 flex gap-2">
        <button class="inline-flex items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800" type="submit">Simpan</button>
        <a class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.servers.index') }}">Batal</a>
    </div>
</div>
