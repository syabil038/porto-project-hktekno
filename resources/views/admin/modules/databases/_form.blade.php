@php
    $selectedServer = old('server_id', $database?->server_id);
    $selectedWebsite = old('website_id', $database?->website_id);
    $selectedStatus = old('status', $database?->status ?? 'online');
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <p class="font-semibold">Periksa kembali form database.</p>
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
            <span class="text-sm font-medium text-slate-700">Nama Database</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="name" value="{{ old('name', $database?->name) }}" required>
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
            <span class="text-sm font-medium text-slate-700">Server</span>
            <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="server_id">
                <option value="">Tanpa server</option>
                @foreach ($servers as $server)
                    <option value="{{ $server->id }}" @selected((string) $selectedServer === (string) $server->id)>{{ $server->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Website</span>
            <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="website_id">
                <option value="">Tanpa website</option>
                @foreach ($websites as $website)
                    <option value="{{ $website->id }}" @selected((string) $selectedWebsite === (string) $website->id)>{{ $website->name }}</option>
                @endforeach
            </select>
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Username</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="username" value="{{ old('username', $database?->username) }}">
        </label>

        <label class="block">
            <span class="text-sm font-medium text-slate-700">Password</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="password" value="{{ old('password', $database?->password) }}">
        </label>

        <label class="block sm:col-span-2">
            <span class="text-sm font-medium text-slate-700">Deskripsi</span>
            <textarea class="mt-1 min-h-32 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="description">{{ old('description', $database?->description) }}</textarea>
        </label>
    </div>

    <div class="mt-6 flex gap-2">
        <button class="inline-flex items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800" type="submit">Simpan</button>
        <a class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.databases.index') }}">Batal</a>
    </div>
</div>
