@php($selectedStatus = old('status', $guide?->status ?? 'draft'))

@if ($errors->any())
    <div class="mb-5 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <p class="font-semibold">Periksa kembali form guide.</p>
        <ul class="mt-2 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-5 lg:grid-cols-[1fr_320px]">
    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <label class="block">
            <span class="text-sm font-medium text-slate-700">Judul Guide</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" type="text" name="title" value="{{ old('title', $guide?->title) }}" required>
        </label>

        <div class="mt-4">
            <span class="text-sm font-medium text-slate-700">Content</span>
            <div class="mt-1 rounded-lg border border-slate-300 bg-white">
                <div class="flex flex-wrap gap-2 border-b border-slate-200 p-2">
                    <button class="rounded-md border border-slate-300 px-2 py-1 text-xs font-semibold hover:bg-slate-100" type="button" onclick="document.execCommand('bold')">Bold</button>
                    <button class="rounded-md border border-slate-300 px-2 py-1 text-xs font-semibold hover:bg-slate-100" type="button" onclick="document.execCommand('italic')">Italic</button>
                    <button class="rounded-md border border-slate-300 px-2 py-1 text-xs font-semibold hover:bg-slate-100" type="button" onclick="document.execCommand('insertUnorderedList')">List</button>
                    <button class="rounded-md border border-slate-300 px-2 py-1 text-xs font-semibold hover:bg-slate-100" type="button" onclick="document.execCommand('formatBlock', false, 'h2')">Heading</button>
                </div>
                <div id="guide-editor" class="prose min-h-72 max-w-none p-4 text-sm outline-none" contenteditable="true">{!! old('content', $guide?->content) !!}</div>
            </div>
            <input id="guide-content" type="hidden" name="content" value="{{ old('content', $guide?->content) }}">
        </div>
    </div>

    <aside class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="text-base font-semibold text-slate-950">Publikasi</h2>
        <label class="mt-4 block">
            <span class="text-sm font-medium text-slate-700">Status</span>
            <select class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm outline-none focus:border-sky-600 focus:ring-2 focus:ring-sky-100" name="status" required>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>

        <div class="mt-5 overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
            @if ($guide?->thumbnail)
                <img class="aspect-video w-full object-cover" src="{{ asset($guide->thumbnail) }}" alt="Thumbnail {{ $guide->title }}">
            @else
                <div class="grid aspect-video place-items-center text-sm text-slate-500">Belum ada thumbnail</div>
            @endif
        </div>

        <label class="mt-4 block">
            <span class="text-sm font-medium text-slate-700">Upload Thumbnail</span>
            <input class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-1.5 file:text-sm file:font-medium file:text-white" type="file" name="thumbnail" accept="image/*">
        </label>

        @if ($guide?->thumbnail)
            <label class="mt-3 flex items-center gap-2 text-sm text-slate-700">
                <input class="rounded border-slate-300" type="checkbox" name="remove_thumbnail" value="1">
                Hapus thumbnail saat disimpan
            </label>
        @endif

        <div class="mt-6 flex gap-2">
            <button class="inline-flex flex-1 items-center justify-center rounded-md bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800" type="submit">Simpan</button>
            <a class="inline-flex items-center justify-center rounded-md border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" href="{{ route('admin.guides.index') }}">Batal</a>
        </div>
    </aside>
</div>

<script>
    document.currentScript.closest('form').addEventListener('submit', function () {
        document.getElementById('guide-content').value = document.getElementById('guide-editor').innerHTML;
    });
</script>
