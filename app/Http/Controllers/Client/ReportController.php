<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ReportReplyRequest;
use App\Http\Requests\Client\ReportStoreRequest;
use App\Models\Report;
use App\Support\PortalNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->user()->reports()->latest();

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        return view('client.reports.index', [
            'reports' => $query->paginate(10)->withQueryString(),
            'statuses' => $this->statuses(),
            'filters' => $request->only(['status']),
        ]);
    }

    public function create(Request $request): View
    {
        $contextType = $request->string('type')->toString();
        $contextType = array_key_exists($contextType, $this->types()) ? $contextType : null;

        return view('client.reports.create', [
            'types' => $this->types(),
            'urgencies' => $this->urgencies(),
            'contextType' => $contextType,
        ]);
    }

    public function store(ReportStoreRequest $request): RedirectResponse
    {
        $report = $request->user()->reports()->create([
            ...$request->validated(),
            'status' => 'pending',
            'related_type' => $request->validated('type'),
        ]);

        return redirect()->route('client.reports.show', $report)->with('success', 'Report berhasil dikirim.');
    }

    public function show(Request $request, Report $report, PortalNotificationService $notifications): View
    {
        abort_unless($report->user_id === $request->user()->id || $request->user()->hasAnyRole(['super admin', 'admin']), 403);

        $notifications->markReportNotificationsAsRead($request->user(), $report);

        $report->load(['user', 'assignee', 'replies.user']);

        return view('client.reports.show', [
            'report' => $report,
        ]);
    }

    public function reply(ReportReplyRequest $request, Report $report, PortalNotificationService $notifications): RedirectResponse
    {
        abort_unless($report->user_id === $request->user()->id, 403);
        abort_if(in_array($report->status, ['rejected', 'resolved'], true), 422, 'Report sudah closed dan tidak bisa direply.');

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

    private function types(): array
    {
        return [
            'website' => 'Website',
            'server' => 'Server',
            'database' => 'Database',
            'guide' => 'Guide',
            'other' => 'Other',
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
