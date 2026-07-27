<?php

namespace App\Http\Controllers;

use App\Models\Plot;
use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;

class AgriculturalController extends Controller
{
    public function index()
    {
        $plots = Plot::with(['plotLeases.member.user'])->get();
        $plantingRequests = Request::where('type', 'Planting Request')
            ->where('status', 'pending')
            ->with('user')
            ->latest()
            ->get();
        $inspectionRequests = Request::where('type', 'Plot Inspection Request')
            ->where('status', 'pending')
            ->with('user')
            ->latest()
            ->get();

        return view('agricultural.index', compact('plots', 'plantingRequests', 'inspectionRequests'));
    }

    public function checkHealth(Plot $plot)
    {
        return view('agricultural.check-health', compact('plot'));
    }

    public function storeHealth(HttpRequest $request, Plot $plot)
    {
        $request->validate([
            'soilCondition' => 'required|string|max:255',
            'weatherAndPest' => 'required|string|max:255',
            'findings' => 'required|string|min:10|max:2000',
            'recommendations' => 'nullable|string|max:2000',
            'status' => 'nullable|string|in:Available,Occupied,Maintenance,Reserved',
        ]);

        if ($request->filled('status')) {
            $plot->update(['status' => $request->status]);
        }

        $report = \App\Models\Report::create([
            'sender_id' => auth()->id(),
            'type' => 'Inspection Report',
            'description' => 'Proactive Plot Health Check for Plot #' . $plot->id,
            'date' => now(),
        ]);

        \App\Models\InspectionReport::create([
            'report_id' => $report->id,
            'request_id' => null, 
            'engineer_id' => auth()->id(),
            'soilCondition' => $request->soilCondition,
            'weatherAndPest' => $request->weatherAndPest,
            'findings' => $request->findings,
            'recommendations' => $request->recommendations,
            'status' => 'completed',
        ]);

        return redirect()->route('manager.agricultural.index')->with('success', 'Plot health check completed and report submitted.');
    }

    public function show(\App\Models\Request $request)
    {
        if ($request->type !== 'Planting Request') {
            abort(404);
        }

        preg_match('/Plot #(\d+)/', $request->description, $matches);
        $plotId = $matches[1] ?? null;
        $plot = $plotId ? Plot::find($plotId) : null;

        return view('agricultural.show', compact('request', 'plot'));
    }

    public function approve(\App\Models\Request $request)
    {
        if ($request->type !== 'Planting Request' || $request->status !== 'pending') {
            return back()->with('error', 'Invalid request.');
        }

        $request->update(['status' => 'approved']);

        return redirect()->route('manager.agricultural.index')->with('success', 'Planting request approved successfully.');
    }

    public function reject(\App\Models\Request $request)
    {
        if ($request->type !== 'Planting Request' || $request->status !== 'pending') {
            return back()->with('error', 'Invalid request.');
        }

        $request->update(['status' => 'rejected']);

        return redirect()->route('manager.agricultural.index')->with('success', 'Planting request rejected.');
    }

    public function showInspection(\App\Models\Request $request)
    {
        if ($request->type !== 'Plot Inspection Request') {
            abort(404);
        }

        preg_match('/\(Plot ID: (\d+)\)/', $request->description, $matches);
        $plotId = $matches[1] ?? null;
        $plot = $plotId ? Plot::find($plotId) : null;

        return view('agricultural.inspections.show', compact('request', 'plot'));
    }

    public function acceptInspection(\App\Models\Request $request)
    {
        if ($request->type !== 'Plot Inspection Request' || $request->status !== 'pending') {
            return back()->with('error', 'Invalid request.');
        }

        $request->update(['status' => 'accepted']);

        return back()->with('success', 'Inspection request accepted. Please visit the plot to conduct inspection.');
    }

    public function rejectInspection(\App\Models\Request $request)
    {
        if ($request->type !== 'Plot Inspection Request' || $request->status !== 'pending') {
            return back()->with('error', 'Invalid request.');
        }

        $request->update(['status' => 'rejected']);

        return redirect()->route('manager.agricultural.index')->with('success', 'Inspection request rejected.');
    }

    public function completeInspection(\App\Models\Request $request)
    {
        if ($request->type !== 'Plot Inspection Request' || $request->status !== 'accepted') {
            return back()->with('error', 'Invalid request.');
        }

        \Illuminate\Support\Facades\Validator::make(request()->all(), [
            'findings' => 'required|string|min:10|max:2000',
        ])->validate();

        // First create the parent report
        $report = \App\Models\Report::create([
            'sender_id' => auth()->id(),
            'type' => 'Inspection Report',
            'description' => 'Plot Inspection Report for Request #' . $request->id,
            'date' => now(),
        ]);

        // Create inspection report
        \App\Models\InspectionReport::create([
            'report_id' => $report->id,
            'request_id' => $request->id,
            'engineer_id' => auth()->id(),
            'findings' => request('findings'),
            'recommendations' => request('recommendations', ''),
            'status' => 'pending',
        ]);

        $request->update(['status' => 'completed']);

        return redirect()->route('manager.agricultural.index')->with('success', 'Inspection completed and report submitted to admin.');
    }
}
