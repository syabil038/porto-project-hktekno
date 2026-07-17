<?php

namespace App\Http\Controllers\PublicDisplay;

use App\Http\Controllers\Controller;
use App\Support\MonitoringSnapshotService;
use App\Support\PortalDemoData;
use Illuminate\View\View;

class DisplayController extends Controller
{
    public function __invoke(MonitoringSnapshotService $monitoring): View
    {
        $monitoring->syncToday();

        return view('display.index', [
            'statistics' => collect(PortalDemoData::statistics())
                ->reject(fn (array $item) => $item['label'] === 'Report')
                ->values()
                ->all(),
            'websites' => PortalDemoData::websites(),
            'servers' => PortalDemoData::servers(),
            'uptimeSummary' => $monitoring->uptimeSummary(),
            'lastCheckedAt' => $monitoring->lastCheckedAt(),
        ]);
    }
}
