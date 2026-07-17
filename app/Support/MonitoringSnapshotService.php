<?php

namespace App\Support;

use App\Models\ProjectDatabase;
use App\Models\Server;
use App\Models\ServiceStatusSnapshot;
use App\Models\Website;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class MonitoringSnapshotService
{
    public function syncToday(): void
    {
        if (! $this->tableReady()) {
            return;
        }

        Website::query()->get()->each(fn (Website $website) => $this->record('website', $website));
        Server::query()->get()->each(fn (Server $server) => $this->record('server', $server));
        ProjectDatabase::query()->get()->each(fn (ProjectDatabase $database) => $this->record('database', $database));
    }

    public function record(string $category, Model $asset): void
    {
        if (! $this->tableReady()) {
            return;
        }

        ServiceStatusSnapshot::query()->updateOrCreate(
            [
                'snapshot_date' => now()->toDateString(),
                'asset_type' => $asset::class,
                'asset_id' => $asset->getKey(),
            ],
            [
                'asset_name' => $asset->getAttribute('name'),
                'category' => $category,
                'status' => $asset->getAttribute('status') ?: 'unknown',
                'checked_at' => now(),
            ],
        );
    }

    public function sevenDayTrend(): array
    {
        if (! $this->tableReady()) {
            return [];
        }

        $start = now()->subDays(6)->startOfDay();
        $snapshots = ServiceStatusSnapshot::query()
            ->whereDate('snapshot_date', '>=', $start->toDateString())
            ->get()
            ->groupBy(fn (ServiceStatusSnapshot $snapshot) => $snapshot->snapshot_date->toDateString());

        return collect(range(0, 6))
            ->map(function (int $offset) use ($start, $snapshots) {
                $date = $start->copy()->addDays($offset);
                $daily = $snapshots->get($date->toDateString(), collect());
                $total = $daily->count();
                $online = $daily->where('status', 'online')->count();

                return [
                    'label' => $date->translatedFormat('D'),
                    'date' => $date->toDateString(),
                    'score' => $total > 0 ? (int) round(($online / $total) * 100) : 0,
                    'total' => $total,
                    'online' => $online,
                ];
            })
            ->all();
    }

    public function uptimeSummary(int $days = 30): array
    {
        if (! $this->tableReady()) {
            return [];
        }

        $start = now()->subDays($days - 1)->toDateString();
        $snapshots = ServiceStatusSnapshot::query()
            ->whereDate('snapshot_date', '>=', $start)
            ->get()
            ->groupBy('category');

        return collect(['website' => 'Website', 'server' => 'Server', 'database' => 'Database'])
            ->map(function (string $label, string $category) use ($snapshots) {
                /** @var Collection<int, ServiceStatusSnapshot> $items */
                $items = $snapshots->get($category, collect());
                $total = $items->count();
                $online = $items->where('status', 'online')->count();

                return [
                    'category' => $category,
                    'label' => $label,
                    'uptime' => $total > 0 ? (int) round(($online / $total) * 100) : 0,
                    'total' => $total,
                    'online' => $online,
                ];
            })
            ->values()
            ->all();
    }

    public function lastCheckedAt(): ?Carbon
    {
        if (! $this->tableReady()) {
            return null;
        }

        return ServiceStatusSnapshot::query()->latest('checked_at')->value('checked_at');
    }

    private function tableReady(): bool
    {
        try {
            return Schema::hasTable('service_status_snapshots');
        } catch (\Throwable) {
            return false;
        }
    }
}
