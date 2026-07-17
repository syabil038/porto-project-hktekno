<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Support\MonitoringSnapshotService;
use App\Support\PortalDemoData;
use App\Support\PortalNotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, PortalNotificationService $notifications, MonitoringSnapshotService $monitoring): View
    {
        $notifications->syncExpiryNotificationsFor($request->user());
        $monitoring->syncToday();

        return view('admin.dashboard.index', [
            'statistics' => PortalDemoData::statistics(),
            'websites' => PortalDemoData::websites(),
            'servers' => PortalDemoData::servers(),
            'reports' => Report::query()
                ->with('user')
                ->whereIn('status', ['pending', 'in_progress'])
                ->latest()
                ->limit(6)
                ->get(),
            'guides' => PortalDemoData::guides(),
            'notifications' => $notifications->unreadFor($request->user()),
            'serviceTrend' => $monitoring->sevenDayTrend(),
            'uptimeSummary' => $monitoring->uptimeSummary(),
            'lastCheckedAt' => $monitoring->lastCheckedAt(),
        ]);
    }
}
