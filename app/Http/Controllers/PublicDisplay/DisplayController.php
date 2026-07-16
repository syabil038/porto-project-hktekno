<?php

namespace App\Http\Controllers\PublicDisplay;

use App\Http\Controllers\Controller;
use App\Support\PortalDemoData;
use Illuminate\View\View;

class DisplayController extends Controller
{
    public function __invoke(): View
    {
        return view('display.index', [
            'statistics' => PortalDemoData::statistics(),
            'websites' => PortalDemoData::websites(),
            'servers' => PortalDemoData::servers(),
        ]);
    }
}
