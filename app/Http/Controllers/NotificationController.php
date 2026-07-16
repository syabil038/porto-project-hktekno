<?php

namespace App\Http\Controllers;

use App\Models\PortalNotification;
use App\Models\Report;
use App\Models\Server;
use App\Models\Website;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function read(Request $request, PortalNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        $notification->update(['read_at' => now()]);

        return redirect($this->redirectPath($request, $notification));
    }

    private function redirectPath(Request $request, PortalNotification $notification): string
    {
        if ($notification->source_type === Report::class && $notification->source_id) {
            return $request->user()->hasAnyRole(['admin', 'super admin'])
                ? route('admin.reports.show', $notification->source_id)
                : route('client.reports.show', $notification->source_id);
        }

        if ($request->user()->hasAnyRole(['admin', 'super admin'])) {
            if ($notification->source_type === Website::class && $notification->source_id) {
                return route('admin.websites.show', $notification->source_id);
            }

            if ($notification->source_type === Server::class && $notification->source_id) {
                return route('admin.servers.show', $notification->source_id);
            }

            return route('admin.dashboard');
        }

        return route('client.dashboard');
    }
}
