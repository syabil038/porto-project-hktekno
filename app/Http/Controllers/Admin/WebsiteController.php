<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WebsiteStoreRequest;
use App\Http\Requests\Admin\WebsiteUpdateRequest;
use App\Models\ProjectDatabase;
use App\Models\Server;
use App\Models\Website;
use App\Support\MonitoringSnapshotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class WebsiteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Website::query()
            ->with(['server', 'projectDatabase'])
            ->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        if ($serverId = $request->integer('server_id')) {
            $query->where('server_id', $serverId);
        }

        match ($request->string('expiry')->trim()->toString()) {
            'expired' => $query->whereDate('expires_at', '<', now()),
            'expiring_30' => $query->whereBetween('expires_at', [now()->toDateString(), now()->addDays(30)->toDateString()]),
            'no_expiry' => $query->whereNull('expires_at'),
            default => null,
        };

        return view('admin.modules.websites.index', [
            'websites' => $query->paginate(10)->withQueryString(),
            'servers' => Server::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $request->only(['search', 'status', 'server_id', 'expiry']),
            'statuses' => $this->statuses(),
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.websites.create', $this->formData());
    }

    public function store(WebsiteStoreRequest $request, MonitoringSnapshotService $monitoring): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['thumbnail'] = $this->storeThumbnail($request);

        $website = Website::create($data);
        $monitoring->record('website', $website);

        return redirect()
            ->route('admin.websites.show', $website)
            ->with('success', 'Website berhasil ditambahkan.');
    }

    public function show(Website $website): View
    {
        $website->load(['server', 'projectDatabase', 'creator']);

        return view('admin.modules.websites.show', [
            'website' => $website,
        ]);
    }

    public function edit(Website $website): View
    {
        return view('admin.modules.websites.edit', $this->formData($website));
    }

    public function update(WebsiteUpdateRequest $request, Website $website, MonitoringSnapshotService $monitoring): RedirectResponse
    {
        $data = $request->validated();

        if ($thumbnail = $this->storeThumbnail($request)) {
            $this->deleteThumbnail($website->thumbnail);
            $data['thumbnail'] = $thumbnail;
        } else {
            unset($data['thumbnail']);
        }

        $website->update($data);
        $monitoring->record('website', $website->refresh());

        return redirect()
            ->route('admin.websites.show', $website)
            ->with('success', 'Website berhasil diperbarui.');
    }

    public function destroy(Website $website): RedirectResponse
    {
        $website->delete();

        return redirect()
            ->route('admin.websites.index')
            ->with('success', 'Website berhasil dihapus.');
    }

    private function formData(?Website $website = null): array
    {
        $databaseQuery = ProjectDatabase::query()
            ->whereDoesntHave('website');

        if ($website?->database_connection_id) {
            $databaseQuery->orWhere('id', $website->database_connection_id);
        }

        return [
            'website' => $website,
            'servers' => Server::query()->orderBy('name')->get(['id', 'name']),
            'databases' => $databaseQuery->orderBy('name')->get(['id', 'name']),
            'statuses' => $this->statuses(),
        ];
    }

    private function statuses(): array
    {
        return [
            'online' => 'Online',
            'down' => 'Down',
            'maintenance' => 'Maintenance',
            'discontinued' => 'Discontinued',
        ];
    }

    private function storeThumbnail(Request $request): ?string
    {
        if (! $request->hasFile('thumbnail')) {
            return null;
        }

        $file = $request->file('thumbnail');
        $filename = str('website-'.$request->string('name').'-'.now()->timestamp)
            ->slug()
            ->append('.'.$file->getClientOriginalExtension())
            ->toString();

        $file->move(public_path('uploads/websites'), $filename);

        return 'uploads/websites/'.$filename;
    }

    private function deleteThumbnail(?string $thumbnail): void
    {
        if (! $thumbnail) {
            return;
        }

        $path = public_path($thumbnail);

        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
