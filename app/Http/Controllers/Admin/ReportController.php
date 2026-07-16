<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportReplyRequest;
use App\Http\Requests\Admin\ReportStatusRequest;
use App\Models\Report;
use App\Support\PortalNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = Report::query()->with(['user', 'assignee'])->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        if ($urgency = $request->string('urgency')->trim()->toString()) {
            $query->where('urgency', $urgency);
        }

        return view('admin.reports.index', [
            'reports' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only(['search', 'status', 'urgency']),
            'statuses' => $this->statuses(),
            'urgencies' => $this->urgencies(),
        ]);
    }

    public function show(Request $request, Report $report, PortalNotificationService $notifications): View
    {
        $notifications->markReportNotificationsAsRead($request->user(), $report);

        $report->load(['user', 'assignee', 'replies.user']);

        return view('admin.reports.show', [
            'report' => $report,
            'statuses' => $this->statuses(),
        ]);
    }

    public function approve(Request $request, Report $report, PortalNotificationService $notifications): RedirectResponse
    {
        abort_unless($request->user()->can('report.approve'), 403);

        $report->update([
            'status' => 'in_progress',
            'assigned_to' => $request->user()->id,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'admin_response' => 'Report disetujui dan masuk proses tindak lanjut.',
        ]);

        $notifications->notifyReportUpdate($report->load('user'), $request->user(), "Report {$report->title} disetujui dan masuk proses tindak lanjut.");

        return back()->with('success', 'Report berhasil di-approve.');
    }

    public function reject(Request $request, Report $report, PortalNotificationService $notifications): RedirectResponse
    {
        abort_unless($request->user()->can('report.reject'), 403);

        $report->update([
            'status' => 'rejected',
            'assigned_to' => $request->user()->id,
            'admin_response' => $request->input('admin_response', 'Report ditolak oleh admin.'),
        ]);

        $notifications->notifyReportUpdate($report->load('user'), $request->user(), "Report {$report->title} ditolak oleh admin.");

        return back()->with('success', 'Report berhasil di-reject.');
    }

    public function updateStatus(ReportStatusRequest $request, Report $report, PortalNotificationService $notifications): RedirectResponse
    {
        $data = $request->validated();
        $data['resolved_at'] = $data['status'] === 'resolved' ? now() : null;

        $report->update($data);

        $notifications->notifyReportUpdate($report->load('user'), $request->user(), "Status report {$report->title} berubah menjadi {$report->status}.");

        return back()->with('success', 'Status report berhasil diperbarui.');
    }

    public function resolve(Request $request, Report $report, PortalNotificationService $notifications): RedirectResponse
    {
        abort_unless($request->user()->can('report.resolve'), 403);

        $report->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'assigned_to' => $report->assigned_to ?: $request->user()->id,
        ]);

        $notifications->notifyReportUpdate($report->load('user'), $request->user(), "Report {$report->title} sudah diselesaikan.");

        return back()->with('success', 'Report berhasil diselesaikan.');
    }

    public function reply(ReportReplyRequest $request, Report $report, PortalNotificationService $notifications): RedirectResponse
    {
        $report->replies()->create([
            'user_id' => $request->user()->id,
            'message' => $request->validated('message'),
        ]);

        $notifications->notifyReportReply($report->load('user'), $request->user());

        return back()->with('success', 'Reply berhasil dikirim.');
    }

    private function statuses(): array
    {
        return [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'rejected' => 'Rejected',
            'resolved' => 'Resolved',
        ];
    }

    private function urgencies(): array
    {
        return [
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'critical' => 'Critical',
        ];
    }
}
