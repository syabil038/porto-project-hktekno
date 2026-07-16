@php
    $selectedServer = old('server_id', $website?->server_id);
    $selectedDatabase = old('database_connection_id', $website?->database_connection_id);
    $selectedStatus = old('status', $website?->status ?? 'online');
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <p class="font-semibold">Periksa kembali form website.</p>
        <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-5 lg:grid-cols-[1fr_320px]">
    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="block sm:col-span-2">
                <span class="text-sm font-medium text-slate-700">Nama Website</span>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="name" value="{{ old('name', $website?->name) }}" required>
            </label>

            <label class="block sm:col-span-2">
                <span class="text-sm font-medium text-slate-700">Alamat Website</span>
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="address" value="{{ old('address', $website?->address) }}" placeholder="contoh: portal.hktekno.id" required>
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
                <span class="text-sm font-medium text-slate-700">Database</span>
                <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="database_connection_id">
                    <option value="">Tanpa database</option>
                    @foreach ($databases as $database)
                        <option value="{{ $database->id }}" @selected((string) $selectedDatabase === (string) $database->id)>{{ $database->name }}</option>
                    @endforeach
                </select>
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
                <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="date" name="expires_at" value="{{ old('expires_at', $website?->expires_at?->toDateString()) }}">
            </label>

            <label class="block sm:col-span-2">
                <span class="text-sm font-medium text-slate-700">Deskripsi</span>
                <textarea class="mt-1 min-h-32 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="description">{{ old('description', $website?->description) }}</textarea>
            </label>
        </div>
    </div>

    <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-base font-semibold text-slate-950">Thumbnail</h2>

        <div class="mt-4 overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
            @if ($website?->thumbnail)
                <img class="aspect-video w-full object-cover" src="{{ asset($website->thumbnail) }}" alt="Thumbnail {{ $website->name }}">
            @else
                <div class="grid aspect-video place-items-center text-sm text-slate-500">Belum ada thumbnail</div>
            @endif
        </div>

        <label class="mt-4 block">
            <span class="text-sm font-medium text-slate-700">Upload Thumbnail</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-white" type="file" name="thumbnail" accept="image/*">
        </label>

        <p class="mt-2 text-xs text-slate-500">Format gambar, maksimal 2 MB.</p>

        <div class="mt-6 flex gap-2">
            <button class="inline-flex flex-1 items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800" type="submit">Simpan</button>
            <a class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.websites.index') }}">Batal</a>
        </div>
    </aside>
</div>
