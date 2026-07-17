<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DatabaseStoreRequest;
use App\Http\Requests\Admin\DatabaseUpdateRequest;
use App\Models\ProjectDatabase;
use App\Models\Server;
use App\Support\MonitoringSnapshotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DatabaseController extends Controller
{
    public function index(Request $request): View
    {
        $query = ProjectDatabase::query()
            ->with(['server', 'website'])
            ->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        if ($serverId = $request->integer('server_id')) {
            $query->where('server_id', $serverId);
        }

        return view('admin.modules.databases.index', [
            'databases' => $query->paginate(10)->withQueryString(),
            'servers' => Server::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $request->only(['search', 'status', 'server_id']),
            'statuses' => $this->statuses(),
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.databases.create', $this->formData());
    }

    public function store(DatabaseStoreRequest $request, MonitoringSnapshotService $monitoring): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        if (blank($data['password'] ?? null)) {
            $data['password'] = null;
        }

        $database = ProjectDatabase::create($data);
        $monitoring->record('database', $database);

        return redirect()
            ->route('admin.databases.show', $database)
            ->with('success', 'Database berhasil ditambahkan.');
    }

    public function show(ProjectDatabase $database): View
    {
        $database->load(['server', 'website', 'creator']);

        return view('admin.modules.databases.show', [
            'database' => $database,
        ]);
    }

    public function edit(ProjectDatabase $database): View
    {
        return view('admin.modules.databases.edit', $this->formData($database));
    }

    public function update(DatabaseUpdateRequest $request, ProjectDatabase $database, MonitoringSnapshotService $monitoring): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $database->update($data);
        $monitoring->record('database', $database->refresh());

        return redirect()
            ->route('admin.databases.show', $database)
            ->with('success', 'Database berhasil diperbarui.');
    }

    public function destroy(ProjectDatabase $database): RedirectResponse
    {
        $database->delete();

        return redirect()
            ->route('admin.databases.index')
            ->with('success', 'Database berhasil dihapus.');
    }

    private function formData(?ProjectDatabase $database = null): array
    {
        return [
            'database' => $database,
            'servers' => Server::query()->orderBy('name')->get(['id', 'name']),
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
}
