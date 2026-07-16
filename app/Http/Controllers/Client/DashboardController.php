<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Support\PortalNotificationService;
use App\Support\PortalDemoData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, PortalNotificationService $notifications): View
    {
        $notifications->syncExpiryNotificationsFor($request->user());

        return view('client.dashboard.index', [
            'statistics' => PortalDemoData::statistics(),
            'websites' => PortalDemoData::websites(),
            'servers' => PortalDemoData::servers(),
            'reports' => PortalDemoData::reports(),
            'notifications' => $notifications->unreadFor($request->user()),
        ]);
    }
}
