<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResolveReportRequest;
use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Report::class);
        $reports = Report::with(['user', 'reportable'])->latest()->paginate(30);
        return view('admin.reports.index', compact('reports'));
    }

    public function resolve(ResolveReportRequest $request, Report $report)
    {
        $report->update([
            'status' => $request->validated('status'),
            'resolution_note' => $request->validated('resolution_note'),
            'resolved_by' => $request->user()->id,
            'resolved_at' => now(),
        ]);

        return back()->with('status', 'Denuncia resuelta.');
    }
}