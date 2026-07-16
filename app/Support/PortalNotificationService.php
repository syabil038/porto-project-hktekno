<?php

namespace App\Support;

use App\Models\PortalNotification;
use App\Models\Report;
use App\Models\Server;
use App\Models\User;
use App\Models\Website;
use Illuminate\Database\Eloquent\Collection;

class PortalNotificationService
{
    public function syncExpiryNotificationsFor(User $user): void
    {
        if (! $user->can('notification.view')) {
            return;
        }

        $this->syncWebsiteExpiryNotifications($user);
        $this->syncServerExpiryNotifications($user);
    }

    public function unreadFor(User $user): Collection
    {
        return $user->notifications()
            ->whereNull('read_at')
            ->latest()
            ->limit(8)
            ->get();
    }

    public function notifyReportReply(Report $report, User $sender): void
    {
        if ($sender->id !== $report->user_id) {
            $this->createForUser($report->user, [
                'title' => 'Reply baru untuk report',
                'message' => "{$sender->name} membalas report: {$report->title}",
                'type' => 'report_reply',
                'source_type' => Report::class,
                'source_id' => $report->id,
            ]);

            return;
        }

        User::role(['admin', 'super admin'])
            ->where('id', '!=', $sender->id)
            ->get()
            ->each(fn (User $admin) => $this->createForUser($admin, [
                'title' => 'Reply baru dari client',
                'message' => "{$sender->name} membalas report: {$report->title}",
                'type' => 'report_reply',
                'source_type' => Report::class,
                'source_id' => $report->id,
            ]));
    }

    public function notifyReportUpdate(Report $report, User $actor, string $message): void
    {
        if ($actor->id === $report->user_id) {
            return;
        }

        $this->createForUser($report->user, [
            'title' => 'Update report',
            'message' => $message,
            'type' => 'report_update',
            'source_type' => Report::class,
            'source_id' => $report->id,
        ]);
    }

    public function markReportNotificationsAsRead(User $user, Report $report): void
    {
        $user->notifications()
            ->where('source_type', Report::class)
            ->where('source_id', $report->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    private function syncWebsiteExpiryNotifications(User $user): void
    {
        Website::query()
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', now()->addDays(30)->toDateString())
            ->get()
            ->each(function (Website $website) use ($user) {
                $this->createOnceForUser($user, [
                    'title' => 'Website akan expired',
                    'message' => "{$website->name} expired pada {$website->expires_at?->format('Y-m-d')}",
                    'type' => 'expired_warning',
                    'source_type' => Website::class,
                    'source_id' => $website->id,
                ]);
            });
    }

    private function syncServerExpiryNotifications(User $user): void
    {
        Server::query()
            ->whereNotNull('expires_at')
            ->whereDate('expires_at', '<=', now()->addDays(30)->toDateString())
            ->get()
            ->each(function (Server $server) use ($user) {
                $this->createOnceForUser($user, [
                    'title' => 'Server akan expired',
                    'message' => "{$server->name} expired pada {$server->expires_at?->format('Y-m-d')}",
                    'type' => 'expired_warning',
                    'source_type' => Server::class,
                    'source_id' => $server->id,
                ]);
            });
    }

    private function createForUser(?User $user, array $data): void
    {
        if (! $user || ! $user->can('notification.view')) {
            return;
        }

        PortalNotification::create([
            'user_id' => $user->id,
            ...$data,
        ]);
    }

    private function createOnceForUser(User $user, array $data): void
    {
        PortalNotification::firstOrCreate([
            'user_id' => $user->id,
            'source_type' => $data['source_type'],
            'source_id' => $data['source_id'],
            'type' => $data['type'],
        ], [
            'title' => $data['title'],
            'message' => $data['message'],
        ]);
    }
}
