<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServerStoreRequest;
use App\Http\Requests\Admin\ServerUpdateRequest;
use App\Models\Server;
use App\Support\MonitoringSnapshotService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Server::query()
            ->withCount(['websites', 'projectDatabases'])
            ->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        match ($request->string('expiry')->trim()->toString()) {
            'expired' => $query->whereDate('expires_at', '<', now()),
            'expiring_30' => $query->whereBetween('expires_at', [now()->toDateString(), now()->addDays(30)->toDateString()]),
            'no_expiry' => $query->whereNull('expires_at'),
            default => null,
        };

        return view('admin.modules.servers.index', [
            'servers' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['search', 'status', 'expiry']),
            'statuses' => $this->statuses(),
        ]);
    }

    public function create(): View
    {
        return view('admin.modules.servers.create', $this->formData());
    }

    public function store(ServerStoreRequest $request, MonitoringSnapshotService $monitoring): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        foreach (['password', 'root_password'] as $credential) {
            if (blank($data[$credential] ?? null)) {
                $data[$credential] = null;
            }
        }

        $server = Server::create($data);
        $monitoring->record('server', $server);

        return redirect()
            ->route('admin.servers.show', $server)
            ->with('success', 'Server berhasil ditambahkan.');
    }

    public function show(Server $server): View
    {
        $server->load(['creator', 'websites', 'projectDatabases']);

        return view('admin.modules.servers.show', [
            'server' => $server,
        ]);
    }

    public function edit(Server $server): View
    {
        return view('admin.modules.servers.edit', $this->formData($server));
    }

    public function update(ServerUpdateRequest $request, Server $server, MonitoringSnapshotService $monitoring): RedirectResponse
    {
        $data = $request->validated();

        foreach (['password', 'root_password'] as $credential) {
            if (blank($data[$credential] ?? null)) {
                unset($data[$credential]);
            }
        }

        $server->update($data);
        $monitoring->record('server', $server->refresh());

        return redirect()
            ->route('admin.servers.show', $server)
            ->with('success', 'Server berhasil diperbarui.');
    }

    public function destroy(Server $server): RedirectResponse
    {
        $server->delete();

        return redirect()
            ->route('admin.servers.index')
            ->with('success', 'Server berhasil dihapus.');
    }

    private function formData(?Server $server = null): array
    {
        return [
            'server' => $server,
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
