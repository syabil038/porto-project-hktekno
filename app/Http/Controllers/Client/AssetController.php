<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Guide;
use App\Models\ProjectDatabase;
use App\Models\Server;
use App\Models\Website;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function websites(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $items = Website::query()
            ->with(['server', 'projectDatabase'])
            ->when($search, fn (Builder $query) => $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('client.assets.index', [
            'title' => 'Website',
            'eyebrow' => 'Client Website',
            'description' => 'Pantau status website, server terkait, database relasi, dan masa aktif layanan.',
            'type' => 'websites',
            'items' => $items,
            'filters' => ['search' => $search, 'status' => $status],
            'statuses' => $this->statuses(),
        ]);
    }

    public function servers(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $items = Server::query()
            ->withCount(['websites', 'projectDatabases'])
            ->when($search, fn (Builder $query) => $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('client.assets.index', [
            'title' => 'Server',
            'eyebrow' => 'Client Server',
            'description' => 'Pantau status server dan jumlah aset yang berjalan di atasnya tanpa menampilkan credential internal.',
            'type' => 'servers',
            'items' => $items,
            'filters' => ['search' => $search, 'status' => $status],
            'statuses' => $this->statuses(),
        ]);
    }

    public function databases(Request $request): View
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $items = ProjectDatabase::query()
            ->with(['server', 'website'])
            ->when($search, fn (Builder $query) => $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->when($status, fn (Builder $query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('client.assets.index', [
            'title' => 'Database',
            'eyebrow' => 'Client Database',
            'description' => 'Pantau status database, relasi website, dan server terkait tanpa menampilkan username atau password.',
            'type' => 'databases',
            'items' => $items,
            'filters' => ['search' => $search, 'status' => $status],
            'statuses' => $this->statuses(),
        ]);
    }

    public function guides(Request $request): View
    {
        $search = $request->string('search')->toString();

        $items = Guide::query()
            ->where('status', 'published')
            ->when($search, fn (Builder $query) => $query->where(function (Builder $query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            }))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('client.assets.index', [
            'title' => 'Guide',
            'eyebrow' => 'Client Guide',
            'description' => 'Dokumentasi published yang bisa dibaca client untuk operasional layanan.',
            'type' => 'guides',
            'items' => $items,
            'filters' => ['search' => $search, 'status' => ''],
            'statuses' => [],
        ]);
    }

    private function statuses(): array
    {
        return [
            'online' => 'Online',
            'maintenance' => 'Maintenance',
            'down' => 'Down',
            'expired' => 'Expired',
        ];
    }
}
