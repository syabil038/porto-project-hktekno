<?php

namespace App\Support;

use App\Models\ProjectDatabase;
use App\Models\Report;
use App\Models\Server;
use App\Models\Website;
use Illuminate\Support\Facades\Schema;

class PortalDemoData
{
    public static function statistics(): array
    {
        if (self::tablesReady()) {
            return [
                ['label' => 'Website', 'value' => Website::count(), 'status' => Website::where('status', 'online')->count().' online', 'tone' => 'emerald'],
                ['label' => 'Server', 'value' => Server::count(), 'status' => Server::where('status', 'online')->count().' online', 'tone' => 'sky'],
                ['label' => 'Database', 'value' => ProjectDatabase::count(), 'status' => ProjectDatabase::where('status', 'online')->count().' online', 'tone' => 'violet'],
                ['label' => 'Report', 'value' => Report::count(), 'status' => Report::where('urgency', 'high')->count().' urgent', 'tone' => 'rose'],
            ];
        }

        return [
            ['label' => 'Website', 'value' => 18, 'status' => '14 online', 'tone' => 'emerald'],
            ['label' => 'Server', 'value' => 7, 'status' => '6 online', 'tone' => 'sky'],
            ['label' => 'Database', 'value' => 22, 'status' => '20 active', 'tone' => 'violet'],
            ['label' => 'Report', 'value' => 5, 'status' => '2 urgent', 'tone' => 'rose'],
        ];
    }

    public static function websites(): array
    {
        if (self::tablesReady()) {
            return Website::query()
                ->with(['server', 'projectDatabase'])
                ->latest()
                ->limit(10)
                ->get()
                ->map(fn (Website $website) => [
                    'name' => $website->name,
                    'address' => $website->address,
                    'server' => $website->server?->name ?? '-',
                    'database' => $website->projectDatabase?->name ?? '-',
                    'status' => self::statusLabel($website->status),
                    'expiry' => $website->expires_at?->toDateString() ?? '-',
                ])
                ->all();
        }

        return [
            [
                'name' => 'Portal Akademik',
                'address' => 'akademik.hktekno.id',
                'server' => 'SG-Web-01',
                'database' => 'akademik_prod',
                'status' => 'Online',
                'expiry' => '2026-08-15',
            ],
            [
                'name' => 'Company Profile',
                'address' => 'hktekno.id',
                'server' => 'ID-Web-02',
                'database' => 'company_main',
                'status' => 'Online',
                'expiry' => '2026-09-02',
            ],
            [
                'name' => 'Inventory Lab',
                'address' => 'lab.hktekno.id',
                'server' => 'ID-App-01',
                'database' => 'inventory_lab',
                'status' => 'Down',
                'expiry' => '2026-07-20',
            ],
        ];
    }

    public static function servers(): array
    {
        if (self::tablesReady()) {
            return Server::query()
                ->latest()
                ->limit(10)
                ->get()
                ->map(fn (Server $server) => [
                    'name' => $server->name,
                    'ip' => $server->ip_address ?? '-',
                    'status' => self::statusLabel($server->status),
                    'expiry' => $server->expires_at?->toDateString() ?? '-',
                ])
                ->all();
        }

        return [
            ['name' => 'SG-Web-01', 'ip' => '46.168.121.100', 'status' => 'Online', 'expiry' => '2026-08-10'],
            ['name' => 'ID-Web-02', 'ip' => '103.55.88.21', 'status' => 'Online', 'expiry' => '2026-10-01'],
            ['name' => 'ID-App-01', 'ip' => '103.55.88.34', 'status' => 'Down', 'expiry' => '2026-07-18'],
        ];
    }

    public static function reports(): array
    {
        if (self::tablesReady()) {
            return Report::query()
                ->latest()
                ->limit(10)
                ->get()
                ->map(fn (Report $report) => [
                    'title' => $report->title,
                    'type' => self::statusLabel($report->type),
                    'urgency' => self::statusLabel($report->urgency),
                    'status' => self::statusLabel($report->status),
                ])
                ->all();
        }

        return [
            ['title' => 'Website Inventory Lab down', 'type' => 'Website', 'urgency' => 'Tinggi', 'status' => 'Menunggu'],
            ['title' => 'Reset akses database', 'type' => 'Database', 'urgency' => 'Sedang', 'status' => 'Diproses'],
            ['title' => 'Update guide deployment', 'type' => 'Guide', 'urgency' => 'Rendah', 'status' => 'Selesai'],
        ];
    }

    public static function guides(): array
    {
        return [
            ['title' => 'Deploy website Laravel', 'summary' => 'Panduan upload, env, migration, dan permission storage.'],
            ['title' => 'Cek status server', 'summary' => 'Langkah pengecekan service, disk, CPU, dan koneksi.'],
            ['title' => 'Backup database', 'summary' => 'Checklist backup rutin dan restore database produksi.'],
        ];
    }

    private static function tablesReady(): bool
    {
        try {
            return Schema::hasTable('websites')
                && Schema::hasTable('servers')
                && Schema::hasTable('database_connections')
                && Schema::hasTable('reports');
        } catch (\Throwable) {
            return false;
        }
    }

    private static function statusLabel(?string $status): string
    {
        return str($status ?: '-')->replace('_', ' ')->title()->toString();
    }
}
