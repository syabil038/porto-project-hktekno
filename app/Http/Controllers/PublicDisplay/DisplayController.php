<?php

namespace App\Http\Controllers\PublicDisplay;

use App\Http\Controllers\Controller;
use App\Models\Guide;
use App\Support\PortalDemoData;
use Illuminate\View\View;

class DisplayController extends Controller
{
    public function __invoke(): View
    {
        return view('display.index', [
            'statistics' => collect(PortalDemoData::statistics())
                ->reject(fn (array $item) => $item['label'] === 'Report')
                ->values()
                ->all(),
            'websites' => PortalDemoData::websites(),
            'servers' => PortalDemoData::servers(),
            'guides' => Guide::query()
                ->where('status', 'published')
                ->latest()
                ->limit(6)
                ->get(),
        ]);
    }
}
