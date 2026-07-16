<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PortalDemoData;
use App\Support\PortalNotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, PortalNotificationService $notifications): View
    {
        $notifications->syncExpiryNotificationsFor($request->user());

        return view('admin.dashboard.index', [
            'statistics' => PortalDemoData::statistics(),
            'websites' => PortalDemoData::websites(),
            'servers' => PortalDemoData::servers(),
            'reports' => PortalDemoData::reports(),
            'guides' => PortalDemoData::guides(),
            'notifications' => $notifications->unreadFor($request->user()),
        ]);
    }
}
