<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuideStoreRequest;
use App\Http\Requests\Admin\GuideUpdateRequest;
use App\Models\Guide;
use App\Support\GuideContentSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GuideController extends Controller
{
    public function index(Request $request): View
    {
        $query = Guide::query()->with('creator')->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return view('admin.modules.guides.index', [
            'guides' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['search', 'status']),
            'statuses' => $this->statuses(),
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.guides.create', [
            'guide' => null,
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(GuideStoreRequest $request, GuideContentSanitizer $sanitizer): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['content'] = $sanitizer->clean($data['content']);
        $data['thumbnail'] = $this->storeThumbnail($request);

        $guide = Guide::create($data);

        return redirect()->route('admin.guides.show', $guide)->with('success', 'Guide berhasil ditambahkan.');
    }

    public function show(Guide $guide): View
    {
        $guide->load('creator');

        return view('admin.modules.guides.show', ['guide' => $guide]);
    }

    public function edit(Guide $guide): View
    {
        return view('admin.modules.guides.edit', [
            'guide' => $guide,
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(GuideUpdateRequest $request, Guide $guide, GuideContentSanitizer $sanitizer): RedirectResponse
    {
        $data = $request->validated();
        $data['content'] = $sanitizer->clean($data['content']);

        if ($guide->title !== $data['title']) {
            $data['slug'] = $this->uniqueSlug($data['title'], $guide->id);
        }

        if ($request->boolean('remove_thumbnail')) {
            $this->deleteThumbnail($guide->thumbnail);
            $data['thumbnail'] = null;
        } elseif ($thumbnail = $this->storeThumbnail($request)) {
            $this->deleteThumbnail($guide->thumbnail);
            $data['thumbnail'] = $thumbnail;
        } else {
            unset($data['thumbnail']);
        }

        $guide->update($data);

        return redirect()->route('admin.guides.show', $guide)->with('success', 'Guide berhasil diperbarui.');
    }

    public function destroy(Guide $guide): RedirectResponse
    {
        $guide->delete();

        return redirect()->route('admin.guides.index')->with('success', 'Guide berhasil dihapus.');
    }

    private function statuses(): array
    {
        return [
            'draft' => 'Draft',
            'published' => 'Published',
        ];
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (Guide::query()->where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function storeThumbnail(Request $request): ?string
    {
        if (! $request->hasFile('thumbnail')) {
            return null;
        }

        $file = $request->file('thumbnail');
        $filename = str('guide-'.$request->string('title').'-'.now()->timestamp)
            ->slug()
            ->append('.'.$file->getClientOriginalExtension())
            ->toString();

        $file->move(public_path('uploads/guides'), $filename);

        return 'uploads/guides/'.$filename;
    }

    private function deleteThumbnail(?string $thumbnail): void
    {
        if ($thumbnail && File::exists(public_path($thumbnail))) {
            File::delete(public_path($thumbnail));
        }
    }
}
