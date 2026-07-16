<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ReportReplyRequest;
use App\Http\Requests\Client\ReportStoreRequest;
use App\Models\Report;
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

    public function create(): View
    {
        return view('client.reports.create', [
            'types' => $this->types(),
            'urgencies' => $this->urgencies(),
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

    public function show(Request $request, Report $report): View
    {
        abort_unless($report->user_id === $request->user()->id || $request->user()->hasAnyRole(['super admin', 'admin']), 403);

        $report->load(['user', 'assignee', 'replies.user']);

        return view('client.reports.show', [
            'report' => $report,
        ]);
    }

    public function reply(ReportReplyRequest $request, Report $report): RedirectResponse
    {
        abort_unless($report->user_id === $request->user()->id, 403);

        $report->replies()->create([
            'user_id' => $request->user()->id,
            'message' => $request->validated('message'),
        ]);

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
