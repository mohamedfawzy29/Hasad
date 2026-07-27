<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Assuming status is inferred or added later. For now fetch all.
        $reports = Report::with(['sender', 'inventoryReport', 'inspectionReport', 'marketplaceReport'])
                         ->get();

        return view('admin.reports.index', compact('reports'));
    }

    public function show(Report $report)
    {
        $report->load(['sender', 'inventoryReport', 'inspectionReport', 'marketplaceReport']);
        return view('admin.reports.show', compact('report'));
    }

    public function manage(Request $request, Report $report)
    {
        $request->validate([
            'action' => 'required|in:Mark as Reviewed,Request Changes,Reject',
            'feedback' => 'nullable|string'
        ]);

        $action = $request->action;
        $feedback = $request->feedback;
        $reportType = $report->type ?? 'DailyReport'; 
        
        if ($action === 'Mark as Reviewed') {
            Log::info("Report reviewed");

            if ($reportType === 'DailyReport') {
                if ($report->sender && $report->sender->member && $report->sender->member->volunteer) {
                    $report->sender->member->volunteer->increment('hoursWorked', 5); // Mock
                }
                Log::info("Your report has been reviewed and accepted");
            } elseif ($reportType === 'InspectionReport') {
                Log::info("Plot health updated based on inspection");
                Log::info("Your report has been reviewed and accepted");
            }
            return back()->with('success', 'Report marked as reviewed');
        }

        if ($action === 'Request Changes') {
            Log::info("Changes requested for report {$report->id}: {$feedback}");
            return back()->with('success', 'Changes requested');
        }

        if ($action === 'Reject') {
            Log::info("Report rejected {$report->id}: {$feedback}");
            return back()->with('success', 'Report rejected');
        }

        return back()->with('error', 'Invalid action');
    }
}
