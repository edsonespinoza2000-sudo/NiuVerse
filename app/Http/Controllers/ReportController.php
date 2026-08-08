<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Report;

class ReportController extends Controller
{
    public function store(StoreReportRequest $request)
    {
        $data = $request->validated();

        $reportable = $data['reportable_type'] === 'post'
            ? Post::findOrFail($data['reportable_id'])
            : Comment::findOrFail($data['reportable_id']);

        $reportable->reports()->create([
            'user_id' => $request->user()->id,
            'reason' => $data['reason'],
            'details' => $data['details'] ?? null,
        ]);

        return back()->with('status', 'Denuncia enviada. El equipo la revisará.');
    }

    // "Apelación": el propio usuario ve el estado de sus denuncias/reportes recibidos
    public function myReports(\Illuminate\Http\Request $request)
    {
        $reports = Report::where('user_id', $request->user()->id)->latest()->paginate(20);
        return view('reports.mine', compact('reports'));
    }
}