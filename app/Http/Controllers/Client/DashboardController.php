<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Support\PortalDemoData;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('client.dashboard.index', [
            'statistics' => PortalDemoData::statistics(),
            'websites' => PortalDemoData::websites(),
            'servers' => PortalDemoData::servers(),
            'reports' => PortalDemoData::reports(),
        ]);
    }
}
